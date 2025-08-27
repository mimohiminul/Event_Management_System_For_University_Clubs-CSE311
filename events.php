<?php require 'auth_check.php'; ?>
<?php require 'db.php'; include 'header.php'; ?>
<h2>Events</h2>
<div class="card"><h3>Add / Update Event</h3>
<form method='post' class='grid'>
<input type='hidden' name='action' value='save'>
<div><label>EventID</label><input type='number' name='EventID' id="event_id"></div>
<div><label>Event Name</label><input type='text' name='EventName' id="event_name"></div>
<div><label>Description</label><textarea rows='3'  name='Description' id="event_description"></textarea></div>
<div><label>Date</label><input type='date' name='Date' id="event_date"></div>
<div><label>Time</label><input type='time' name='Time' id="event_time"></div>
<div><label>Budget</label><input type='number' step='0.01'  name='Budget' id="event_budget"></div>
<div><label>Category</label><input type='text' name='Category' id="event_category"></div>
<div>
<label>Club (select or type ID)</label>
<?php $res=$mysqli->query("SELECT ClubID, ClubName FROM Club ORDER BY ClubName"); ?>
<select name='ClubID' id="event_club_id"><option value=''>-- Select --</option><?php if($res){while($r=$res->fetch_assoc()){ echo '<option value="'.htmlspecialchars($r['ClubID']).'">'.htmlspecialchars($r['ClubName']).'</option>'; } } ?>
</select>
<input type='number' name='ClubID_manual' id="event_club_id_manual" placeholder='Or type ID'>
</div>
<div>
<label>Venue (select or type ID)</label>
<?php $res=$mysqli->query("SELECT VenueID, VenueName FROM Venue ORDER BY VenueName"); ?>
<select name='VenueID' id="event_venue_id"><option value=''>-- Select --</option><?php if($res){while($r=$res->fetch_assoc()){ echo '<option value="'.htmlspecialchars($r['VenueID']).'">'.htmlspecialchars($r['VenueName']).'</option>'; } } ?>
</select>
<input type='number' name='VenueID_manual' id="event_venue_id_manual" placeholder='Or type ID'>
</div>
<div class='btn-row'><button type='submit'>Save</button></div></form></div>
<?php 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $EventID = ($_POST['EventID']??'')!=='' ? intval($_POST['EventID']) : NULL;
        $EventName = trim($_POST['EventName'] ?? ''); $Description = trim($_POST['Description'] ?? '');
        $Date = trim($_POST['Date'] ?? ''); $Time = trim($_POST['Time'] ?? '');
        $Budget = ($_POST['Budget']??'')!=='' ? floatval($_POST['Budget']) : NULL;
        $Category = trim($_POST['Category'] ?? '');
        $ClubID_sel = trim($_POST['ClubID'] ?? ''); $ClubID_man = trim($_POST['ClubID_manual'] ?? '');
        if($ClubID_man!=='') $ClubID = intval($ClubID_man); else $ClubID = ($ClubID_sel==='') ? NULL : intval($ClubID_sel);
        $VenueID_sel = trim($_POST['VenueID'] ?? ''); $VenueID_man = trim($_POST['VenueID_manual'] ?? '');
        if($VenueID_man!=='') $VenueID = intval($VenueID_man); else $VenueID = ($VenueID_sel==='') ? NULL : intval($VenueID_sel);
        $stmt=$mysqli->prepare('INSERT INTO Event (EventID, EventName, Description, Date, Time, Budget, Category, ClubID, VenueID) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE EventName=VALUES(EventName), Description=VALUES(Description), Date=VALUES(Date), Time=VALUES(Time), Budget=VALUES(Budget), Category=VALUES(Category), ClubID=VALUES(ClubID), VenueID=VALUES(VenueID)');
        if(!$stmt){ echo '<div class="card" style="border-left:4px solid var(--danger)">Prepare failed: '.htmlspecialchars($mysqli->error).'</div>'; }
        else{ $stmt->bind_param('issssdsii', $EventID, $EventName, $Description, $Date, $Time, $Budget, $Category, $ClubID, $VenueID); if(!$stmt->execute()){ echo '<div class="card" style="border-left:4px solid var(--danger)"><b>Error:</b> '.htmlspecialchars($stmt->error).'</div>'; } else { echo '<div class="card" style="border-left:4px solid var(--green)">Saved successfully.</div>'; } $stmt->close(); }
    }
    if ($action === 'delete') {
        $EventID = intval($_POST['EventID'] ?? 0);
        if ($EventID > 0) {
            $mysqli->begin_transaction();
            try {
                $member_ids_res = $mysqli->query("SELECT EventMemberID FROM EventMember WHERE EventID=$EventID");
                if ($member_ids_res->num_rows > 0) {
                    $member_ids = [];
                    while($row = $member_ids_res->fetch_assoc()) { $member_ids[] = $row['EventMemberID']; }
                    $member_ids_str = implode(',', $member_ids);
                    if (!empty($member_ids_str)) {
                        $mysqli->query("DELETE FROM VolunteerTask WHERE EventMemberID IN ($member_ids_str)");
                    }
                }
                $stmt1 = $mysqli->prepare('DELETE FROM EventMember WHERE EventID=?'); $stmt1->bind_param('i', $EventID); $stmt1->execute(); $stmt1->close();
                $stmt2 = $mysqli->prepare('DELETE FROM Feedback WHERE EventID=?'); $stmt2->bind_param('i', $EventID); $stmt2->execute(); $stmt2->close();
                $stmt3 = $mysqli->prepare('DELETE FROM ClubSponsorEvent WHERE EventID=?'); $stmt3->bind_param('i', $EventID); $stmt3->execute(); $stmt3->close();
                $stmt4 = $mysqli->prepare('DELETE FROM Event WHERE EventID=?'); $stmt4->bind_param('i', $EventID); $stmt4->execute(); $stmt4->close();
                $mysqli->commit();
                echo '<div class="card" style="border-left:4px solid var(--green)">Event and all its associated data deleted successfully.</div>';
            } catch (mysqli_sql_exception $exception) {
                $mysqli->rollback();
                echo '<div class="card" style="border-left:4px solid var(--danger)"><b>Error:</b> Could not delete event.<br><br>'.htmlspecialchars($exception->getMessage()).'</div>';
            }
        }
    }
}
?>

<div class="card"><h3>All Events</h3>
    <div class="search-container">
        <label for="searchInput">🔍 Search Events:</label>
        <input type="text" id="searchInput" placeholder="Type to search...">
    </div>
<?php $res=$mysqli->query('SELECT * FROM Event ORDER BY 1 DESC'); ?>
<table class='table' id="recordsTable">
    <thead>
        <tr>
            <?php if($res){$fields=$res->fetch_fields(); foreach($fields as $f){ echo '<th>'.htmlspecialchars($f->name).'</th>'; } echo '<th>Actions</th>';} ?>
        </tr>
    </thead>
    <tbody>
        <?php if($res){ while($row=$res->fetch_assoc()){ echo '<tr>'; foreach($row as $v){ echo '<td>'.htmlspecialchars((string)$v).'</td>'; } $edit_params = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8'); echo '<td class="actions-cell"><button type="button" class="btn-small" onclick="populateEventForm('.$edit_params.')">Edit</button><form method="post" onsubmit="return confirm(\'WARNING: Deleting this event will also delete ALL members, tasks, feedback, and sponsor links associated with it. Are you absolutely sure?\');"><input type="hidden" name="action" value="delete"><input type="hidden" name="EventID" value="' . htmlspecialchars($row['EventID']) . '"><button type="submit" class="btn-danger btn-small">Delete</button></form></td>'; echo '</tr>'; } } ?>
    </tbody>
</table>
</div>
<?php include 'footer.php'; ?>