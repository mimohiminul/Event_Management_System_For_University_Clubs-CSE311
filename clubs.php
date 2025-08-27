<?php require 'auth_check.php'; ?>
<?php require 'db.php'; include 'header.php'; ?>
<h2>Clubs</h2>

<div class="card"><h3>Add / Update Club</h3>
<form method='post' class='grid'>
<input type='hidden' name='action' value='save'>
<div><label>ClubID</label><input type='number' name='ClubID' id="club_id"></div>
<div><label>Club Name</label><input type='text' name='ClubName' id="club_name"></div>
<div><label>Description</label><textarea rows='3'  name='Description' id="club_description"></textarea></div>
<div><label>Founded Year</label><input type='number' name='FoundedYear' id="club_foundedyear"></div>
<div class='btn-row'><button type='submit'>Save</button></div></form></div>
<?php 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $ClubID = ($_POST['ClubID']??'')!=='' ? intval($_POST['ClubID']) : NULL;
        $ClubName = trim($_POST['ClubName'] ?? ''); if($ClubName==='') $ClubName=NULL;
        $Description = trim($_POST['Description'] ?? ''); if($Description==='') $Description=NULL;
        $FoundedYear = ($_POST['FoundedYear']??'')!=='' ? intval($_POST['FoundedYear']) : NULL;
        $stmt=$mysqli->prepare('INSERT INTO Club (ClubID, ClubName, Description, FoundedYear) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE ClubName=VALUES(ClubName), Description=VALUES(Description), FoundedYear=VALUES(FoundedYear)');
        if(!$stmt){ echo '<div class="card" style="border-left:4px solid var(--danger)">Prepare failed: '.htmlspecialchars($mysqli->error).'</div>'; }
        else{ $stmt->bind_param('issi', $ClubID, $ClubName, $Description, $FoundedYear); if(!$stmt->execute()){ echo '<div class="card" style="border-left:4px solid var(--danger)"><b>Error:</b> '.htmlspecialchars($stmt->error).'</div>'; } else { echo '<div class="card" style="border-left:4px solid var(--green)">Saved successfully.</div>'; } $stmt->close(); }
    }
    if ($action === 'delete') {
        $ClubID = intval($_POST['ClubID'] ?? 0);
        if ($ClubID > 0) {
            $mysqli->begin_transaction();
            try {
                $stmt1 = $mysqli->prepare('DELETE FROM Supervision WHERE ClubID=?'); $stmt1->bind_param('i', $ClubID); $stmt1->execute(); $stmt1->close();
                $stmt2 = $mysqli->prepare('DELETE FROM ClubSponsorEvent WHERE ClubID=?'); $stmt2->bind_param('i', $ClubID); $stmt2->execute(); $stmt2->close();
                $stmt3 = $mysqli->prepare('DELETE FROM Event WHERE ClubID=?'); $stmt3->bind_param('i', $ClubID); $stmt3->execute(); $stmt3->close();
                $stmt4 = $mysqli->prepare('DELETE FROM Club WHERE ClubID=?'); $stmt4->bind_param('i', $ClubID); $stmt4->execute(); $stmt4->close();
                $mysqli->commit();
                echo '<div class="card" style="border-left:4px solid var(--green)">Club and all associated data deleted successfully.</div>';
            } catch (mysqli_sql_exception $exception) {
                $mysqli->rollback();
                echo '<div class="card" style="border-left:4px solid var(--danger)"><b>Error:</b> Could not delete club. '.htmlspecialchars($exception->getMessage()).'</div>';
            }
        }
    }
}
?>

<div class="card"><h3>All Clubs</h3>
    <div class="search-container">
        <label for="searchInput">🔍 Search Clubs:</label>
        <input type="text" id="searchInput" placeholder="Type to search...">
    </div>
<?php $res=$mysqli->query('SELECT * FROM Club ORDER BY 1 DESC'); ?>
<table class='table' id="recordsTable">
    <thead>
        <tr>
            <?php if($res){$fields=$res->fetch_fields(); foreach($fields as $f){ echo '<th>'.htmlspecialchars($f->name).'</th>'; } echo '<th>Actions</th>';} ?>
        </tr>
    </thead>
    <tbody>
        <?php if($res){ while($row=$res->fetch_assoc()){ echo '<tr>'; foreach($row as $v){ echo '<td>'.htmlspecialchars((string)$v).'</td>'; } $edit_params = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8'); echo '<td class="actions-cell"><button type="button" class="btn-small" onclick="populateClubForm('.$edit_params.')">Edit</button><form method="post" onsubmit="return confirm(\'Are you sure you want to delete this club? This will also delete its events, supervisions, and sponsor links.\');"><input type="hidden" name="action" value="delete"><input type="hidden" name="ClubID" value="' . htmlspecialchars($row['ClubID']) . '"><button type="submit" class="btn-danger btn-small">Delete</button></form></td>'; echo '</tr>'; } } ?>
    </tbody>
</table>
</div>
<?php include 'footer.php'; ?>