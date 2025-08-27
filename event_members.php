<?php require 'auth_check.php'; ?>
<?php require 'db.php'; include 'header.php'; ?>
<h2>Event Members</h2>

<div class="card"><h3>Add / Update Event Member</h3>
<form method='post' class='grid'>
<input type='hidden' name='action' value='save'>
<div><label>EventMemberID</label><input type='number' name='EventMemberID' id="em_id"></div>
<div>
<label>Student (select or type ID)</label>
<?php $res=$mysqli->query("SELECT StudentID, CONCAT(FirstName,' ',LastName) AS FullName FROM Student ORDER BY FirstName"); ?>
<select name='StudentID' id="em_student_id"><option value=''>-- Select --</option><?php if($res){while($r=$res->fetch_assoc()){ echo '<option value="'.htmlspecialchars($r['StudentID']).'">'.htmlspecialchars($r['FullName']).'</option>'; } } ?>
</select>
<input type='number' name='StudentID_manual' id="em_student_id_manual" placeholder='Or type ID'>
</div>
<div>
<label>Event (select or type ID)</label>
<?php $res=$mysqli->query("SELECT EventID, EventName FROM Event ORDER BY EventName"); ?>
<select name='EventID' id="em_event_id"><option value=''>-- Select --</option><?php if($res){while($r=$res->fetch_assoc()){ echo '<option value="'.htmlspecialchars($r['EventID']).'">'.htmlspecialchars($r['EventName']).'</option>'; } } ?>
</select>
<input type='number' name='EventID_manual' id="em_event_id_manual" placeholder='Or type ID'>
</div>
<div><label>Role (e.g., Participant, Volunteer)</label><input type='text' name='Role' id="em_role"></div>
<div><label>Join Date</label><input type='date' name='JoinDate' id="em_joindate"></div>
<div><label>Status (e.g., Confirmed, Pending)</label><input type='text' name='Status' id="em_status"></div>
<div class='btn-row'><button type='submit'>Save</button></div></form></div>
<?php 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $EventMemberID = ($_POST['EventMemberID']??'')!=='' ? intval($_POST['EventMemberID']) : NULL;
        $StudentID_sel = trim($_POST['StudentID'] ?? ''); $StudentID_man = trim($_POST['StudentID_manual'] ?? '');
        if($StudentID_man!=='') $StudentID = intval($StudentID_man); else $StudentID = ($StudentID_sel==='') ? NULL : intval($StudentID_sel);
        $EventID_sel = trim($_POST['EventID'] ?? ''); $EventID_man = trim($_POST['EventID_manual'] ?? '');
        if($EventID_man!=='') $EventID = intval($EventID_man); else $EventID = ($EventID_sel==='') ? NULL : intval($EventID_sel);
        $Role = trim($_POST['Role'] ?? ''); $JoinDate = trim($_POST['JoinDate'] ?? ''); $Status = trim($_POST['Status'] ?? '');
        $stmt=$mysqli->prepare('INSERT INTO EventMember (EventMemberID, StudentID, EventID, Role, JoinDate, Status) VALUES (?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE StudentID=VALUES(StudentID), EventID=VALUES(EventID), Role=VALUES(Role), JoinDate=VALUES(JoinDate), Status=VALUES(Status)');
        if(!$stmt){ echo '<div class="card" style="border-left:4px solid var(--danger)">Prepare failed: '.htmlspecialchars($mysqli->error).'</div>'; }
        else{ $stmt->bind_param('iiisss', $EventMemberID, $StudentID, $EventID, $Role, $JoinDate, $Status); if(!$stmt->execute()){ echo '<div class="card" style="border-left:4px solid var(--danger)"><b>Error:</b> '.htmlspecialchars($stmt->error).'</div>'; } else { echo '<div class="card" style="border-left:4px solid var(--green)">Saved successfully.</div>'; } $stmt->close(); }
    }
    if ($action === 'delete') {
        $EventMemberID = intval($_POST['EventMemberID'] ?? 0);
        if ($EventMemberID > 0) {
            $mysqli->begin_transaction();
            try {
                $stmt1 = $mysqli->prepare('DELETE FROM VolunteerTask WHERE EventMemberID=?'); $stmt1->bind_param('i', $EventMemberID); $stmt1->execute(); $stmt1->close();
                $stmt2 = $mysqli->prepare('DELETE FROM EventMember WHERE EventMemberID=?'); $stmt2->bind_param('i', $EventMemberID); $stmt2->execute(); $stmt2->close();
                $mysqli->commit();
                echo '<div class="card" style="border-left:4px solid var(--green)">Event member and their tasks deleted successfully.</div>';
            } catch (mysqli_sql_exception $exception) {
                $mysqli->rollback();
                echo '<div class="card" style="border-left:4px solid var(--danger)"><b>Error:</b> Could not delete event member.<br><br>'.htmlspecialchars($exception->getMessage()).'</div>';
            }
        }
    }
}
?>

<div class="card"><h3>All Event Members</h3>
    <div class="search-container">
        <label for="searchInput">🔍 Search Event Members:</label>
        <input type="text" id="searchInput" placeholder="Type a student name, event, or role...">
    </div>
<?php 
    $query = "SELECT em.EventMemberID, CONCAT(s.FirstName, ' ', s.LastName) AS StudentName, e.EventName, em.Role, em.JoinDate, em.Status, em.StudentID, em.EventID FROM EventMember em JOIN Student s ON em.StudentID = s.StudentID JOIN Event e ON em.EventID = e.EventID ORDER BY em.EventMemberID DESC";
    $res = $mysqli->query($query); 
?>
<table class='table' id="recordsTable">
    <thead>
        <tr>
            <th>EventMemberID</th>
            <th>StudentName</th>
            <th>EventName</th>
            <th>Role</th>
            <th>JoinDate</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if($res){ while($row=$res->fetch_assoc()){ $edit_params = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8'); echo '<tr>'; echo '<td>'.htmlspecialchars($row['EventMemberID']).'</td>'; echo '<td>'.htmlspecialchars($row['StudentName']).'</td>'; echo '<td>'.htmlspecialchars($row['EventName']).'</td>'; echo '<td>'.htmlspecialchars($row['Role']).'</td>'; echo '<td>'.htmlspecialchars($row['JoinDate']).'</td>'; echo '<td>'.htmlspecialchars($row['Status']).'</td>'; echo '<td class="actions-cell"><button type="button" class="btn-small" onclick="populateEventMemberForm('.$edit_params.')">Edit</button><form method="post" onsubmit="return confirm(\'Are you sure you want to delete this event member? This will also delete their assigned tasks.\');"><input type="hidden" name="action" value="delete"><input type="hidden" name="EventMemberID" value="' . htmlspecialchars($row['EventMemberID']) . '"><button type="submit" class="btn-danger btn-small">Delete</button></form></td>'; echo '</tr>'; } } ?>
    </tbody>
</table>
</div>
<?php include 'footer.php'; ?>