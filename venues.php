<?php require 'auth_check.php'; ?>
<?php require 'db.php'; include 'header.php'; ?>
<h2>Venues</h2>

<div class="card"><h3>Add / Update Venue</h3>
<form method='post' class='grid'>
<input type='hidden' name='action' value='save'>
<div><label>VenueID</label><input type='number' name='VenueID' id="venue_id"></div>
<div><label>Venue Name</label><input type='text' name='VenueName' id="venue_name"></div>
<div><label>Location</label><input type='text' name='Location' id="venue_location"></div>
<div class='btn-row'><button type='submit'>Save</button></div></form></div>
<?php 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $VenueID = ($_POST['VenueID']??'')!=='' ? intval($_POST['VenueID']) : NULL;
        $VenueName = trim($_POST['VenueName'] ?? ''); if($VenueName==='') $VenueName=NULL;
        $Location = trim($_POST['Location'] ?? ''); if($Location==='') $Location=NULL;
        $stmt=$mysqli->prepare('INSERT INTO Venue (VenueID, VenueName, Location) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE VenueName=VALUES(VenueName), Location=VALUES(Location)');
        if(!$stmt){ echo '<div class="card" style="border-left:4px solid var(--danger)">Prepare failed: '.htmlspecialchars($mysqli->error).'</div>'; }
        else{ $stmt->bind_param('iss', $VenueID, $VenueName, $Location); if(!$stmt->execute()){ echo '<div class="card" style="border-left:4px solid var(--danger)"><b>Error:</b> '.htmlspecialchars($stmt->error).'</div>'; } else { echo '<div class="card" style="border-left:4px solid var(--green)">Saved successfully.</div>'; } $stmt->close(); }
    }
    if ($action === 'delete') {
        if (isset($_POST['VenueID'])) {
            $VenueID = intval($_POST['VenueID']);
            $mysqli->begin_transaction();
            try {
                $stmt1 = $mysqli->prepare('DELETE FROM Event WHERE VenueID=?'); $stmt1->bind_param('i', $VenueID); $stmt1->execute(); $stmt1->close();
                $stmt2 = $mysqli->prepare('DELETE FROM Venue WHERE VenueID=?'); $stmt2->bind_param('i', $VenueID); $stmt2->execute(); $stmt2->close();
                $mysqli->commit();
                echo '<div class="card" style="border-left:4px solid var(--green)">Venue and all associated events deleted successfully.</div>';
            } catch (mysqli_sql_exception $exception) {
                $mysqli->rollback();
                echo '<div class="card" style="border-left:4px solid var(--danger)"><b>Error:</b> Could not delete venue.<br><br>'.htmlspecialchars($exception->getMessage()).'</div>';
            }
        }
    }
}
?>

<div class="card"><h3>All Venues</h3>
    <div class="search-container">
        <label for="searchInput">🔍 Search Venues:</label>
        <input type="text" id="searchInput" placeholder="Type a name or location...">
    </div>
<?php $res=$mysqli->query('SELECT * FROM Venue ORDER BY VenueID DESC'); ?>
<table class='table' id="recordsTable">
    <thead>
        <tr>
            <?php 
            if($res){
                $fields=$res->fetch_fields(); 
                foreach($fields as $f){ echo '<th>'.htmlspecialchars($f->name).'</th>'; } 
                echo '<th>Actions</th>';
            } 
            ?>
        </tr>
    </thead>
    <tbody>
        <?php 
        if($res){
            $res->data_seek(0); 
            while($row=$res->fetch_assoc()){ 
                echo '<tr>'; 
                foreach($row as $v){ echo '<td>'.htmlspecialchars((string)$v).'</td>'; }
                
                $edit_params = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');

                echo '<td class="actions-cell">
                        <button type="button" class="btn-small" onclick="populateVenueForm('.$edit_params.')">Edit</button>
                        <form method="post" onsubmit="return confirm(\'Are you sure you want to delete this venue? This will also delete ALL events held at this venue.\');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="VenueID" value="' . htmlspecialchars($row['VenueID']) . '">
                            <button type="submit" class="btn-danger btn-small">Delete</button>
                        </form>
                      </td>';
                echo '</tr>'; 
            } 
        } 
        ?>
    </tbody>
</table>
</div>
<?php include 'footer.php'; ?>