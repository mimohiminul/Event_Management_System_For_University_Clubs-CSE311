<?php require 'auth_check.php'; ?>
<?php require 'db.php'; include 'header.php'; ?>
<h2>Sponsors</h2>
<div class="card"><h3>Add / Update Sponsor</h3>
<form method='post' class='grid'>
<input type='hidden' name='action' value='save'>
<div><label>SponsorID</label><input type='number' name='SponsorID' id="sponsor_id"></div>
<div><label>Sponsor Name</label><input type='text' name='SponsorName' id="sponsor_name"></div>
<div><label>Contact Name</label><input type='text' name='ContactName' id="sponsor_contactname"></div>
<div><label>Phone</label><input type='text' name='Phone' id="sponsor_phone"></div>
<div><label>Email</label><input type='text' name='Email' id="sponsor_email"></div>
<div class='btn-row'><button type='submit'>Save</button></div></form></div>
<?php 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $SponsorID = ($_POST['SponsorID']??'')!=='' ? intval($_POST['SponsorID']) : NULL;
        $SponsorName = trim($_POST['SponsorName'] ?? ''); $ContactName = trim($_POST['ContactName'] ?? '');
        $Phone = trim($_POST['Phone'] ?? ''); $Email = trim($_POST['Email'] ?? '');
        $stmt=$mysqli->prepare('INSERT INTO Sponsor (SponsorID, SponsorName, ContactName, Phone, Email) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE SponsorName=VALUES(SponsorName), ContactName=VALUES(ContactName), Phone=VALUES(Phone), Email=VALUES(Email)');
        if(!$stmt){ echo '<div class="card" style="border-left:4px solid var(--danger)">Prepare failed: '.htmlspecialchars($mysqli->error).'</div>'; }
        else{ $stmt->bind_param('issss', $SponsorID, $SponsorName, $ContactName, $Phone, $Email); if(!$stmt->execute()){ echo '<div class="card" style="border-left:4px solid var(--danger)"><b>Error:</b> '.htmlspecialchars($stmt->error).'</div>'; } else { echo '<div class="card" style="border-left:4px solid var(--green)">Saved successfully.</div>'; } $stmt->close(); }
    }
    if ($action === 'delete') {
        $SponsorID = intval($_POST['SponsorID'] ?? 0);
        if ($SponsorID > 0) {
            $mysqli->begin_transaction();
            try {
                $stmt1 = $mysqli->prepare('DELETE FROM ClubSponsorEvent WHERE SponsorID=?'); $stmt1->bind_param('i', $SponsorID); $stmt1->execute(); $stmt1->close();
                $stmt2 = $mysqli->prepare('DELETE FROM Sponsor WHERE SponsorID=?'); $stmt2->bind_param('i', $SponsorID); $stmt2->execute(); $stmt2->close();
                $mysqli->commit();
                echo '<div class="card" style="border-left:4px solid var(--green)">Sponsor deleted successfully.</div>';
            } catch (mysqli_sql_exception $exception) {
                $mysqli->rollback();
                echo '<div class="card" style="border-left:4px solid var(--danger)"><b>Error:</b> Could not delete sponsor.<br><br>'.htmlspecialchars($exception->getMessage()).'</div>';
            }
        }
    }
}
?>
<div class="card"><h3>All Sponsors</h3>
    <div class="search-container">
        <label for="searchInput">🔍 Search Sponsors:</label>
        <input type="text" id="searchInput" placeholder="Type a name or email...">
    </div>
<?php $res=$mysqli->query('SELECT * FROM Sponsor ORDER BY 1 DESC'); ?>
<table class='table' id="recordsTable">
    <thead>
        <tr>
            <?php if($res){$fields=$res->fetch_fields(); foreach($fields as $f){ echo '<th>'.htmlspecialchars($f->name).'</th>'; } echo '<th>Actions</th>';} ?>
        </tr>
    </thead>
    <tbody>
        <?php if($res){ while($row=$res->fetch_assoc()){ echo '<tr>'; foreach($row as $v){ echo '<td>'.htmlspecialchars((string)$v).'</td>'; } $edit_params = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8'); echo '<td class="actions-cell"><button type="button" class="btn-small" onclick="populateSponsorForm('.$edit_params.')">Edit</button><form method="post" onsubmit="return confirm(\'Are you sure you want to delete this sponsor?\');"><input type="hidden" name="action" value="delete"><input type="hidden" name="SponsorID" value="' . htmlspecialchars($row['SponsorID']) . '"><button type="submit" class="btn-danger btn-small">Delete</button></form></td>'; echo '</tr>'; } } ?>
    </tbody>
</table>
</div>
<?php include 'footer.php'; ?>