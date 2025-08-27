<?php require 'auth_check.php'; ?>
<?php require 'db.php'; include 'header.php'; ?>
<h2>Volunteer Task Management</h2>
<div class="card"><h3>Add / Update Task</h3>
<form method='post' class='grid'>
<input type='hidden' name='action' value='save'>
<div><label>TaskID</label><input type='number' name='TaskID' id="task_id"></div>
<div><label>Task Name</label><input type='text' name='TaskName' id="task_name"></div>
<div><label>Description</label><textarea rows='3'  name='Description' id="task_description"></textarea></div>
<div>
<label>Event Member (select or type ID)</label>
<?php $res=$mysqli->query("SELECT em.EventMemberID, CONCAT(s.FirstName, ' ', s.LastName, ' (Event: ', e.EventName, ')') AS MemberInfo FROM EventMember em JOIN Student s ON em.StudentID = s.StudentID JOIN Event e ON em.EventID = e.EventID ORDER BY s.FirstName"); ?>
<select name='EventMemberID' id="task_eventmember_id"><option value=''>-- Select --</option><?php if($res){while($r=$res->fetch_assoc()){ echo '<option value="'.htmlspecialchars($r['EventMemberID']).'">'.htmlspecialchars($r['MemberInfo']).'</option>'; } } ?>
</select>
<input type='number' name='EventMemberID_manual' id="task_eventmember_id_manual" placeholder='Or type ID'>
</div>
<div class='btn-row'><button type='submit'>Save</button></div></form></div>
<?php 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $TaskID = ($_POST['TaskID']??'')!=='' ? intval($_POST['TaskID']) : NULL;
        $TaskName = trim($_POST['TaskName'] ?? ''); $Description = trim($_POST['Description'] ?? '');
        $EventMemberID_sel = trim($_POST['EventMemberID'] ?? ''); $EventMemberID_man = trim($_POST['EventMemberID_manual'] ?? '');
        if($EventMemberID_man!=='') $EventMemberID = intval($EventMemberID_man); else $EventMemberID = ($EventMemberID_sel==='') ? NULL : intval($EventMemberID_sel);
        $stmt=$mysqli->prepare('INSERT INTO VolunteerTask (TaskID, TaskName, Description, EventMemberID) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE TaskName=VALUES(TaskName), Description=VALUES(Description), EventMemberID=VALUES(EventMemberID)');
        if(!$stmt){ echo '<div class="card" style="border-left:4px solid var(--danger)">Prepare failed: '.htmlspecialchars($mysqli->error).'</div>'; }
        else{ $stmt->bind_param('issi', $TaskID, $TaskName, $Description, $EventMemberID); if(!$stmt->execute()){ echo '<div class="card" style="border-left:4px solid var(--danger)"><b>Error:</b> '.htmlspecialchars($stmt->error).'</div>'; } else { echo '<div class="card" style="border-left:4px solid var(--green)">Saved successfully.</div>'; } $stmt->close(); }
    }
    if ($action === 'delete') {
        $TaskID = intval($_POST['TaskID'] ?? 0);
        if ($TaskID > 0) {
            $stmt = $mysqli->prepare('DELETE FROM VolunteerTask WHERE TaskID=?');
            $stmt->bind_param('i', $TaskID);
            if(!$stmt->execute()){ echo '<div class="card" style="border-left:4px solid var(--danger)">Delete error: '.htmlspecialchars($stmt->error).'</div>'; } else { echo '<div class="card" style="border-left:4px solid var(--green)">Task deleted successfully.</div>'; } $stmt->close();
        }
    }
}
?>

<div class="card"><h3>All Volunteer Tasks</h3>
    <div class="search-container">
        <label for="searchInput">🔍 Search Tasks:</label>
        <input type="text" id="searchInput" placeholder="Type a task name, student, or event...">
    </div>
<?php 
    $query = "SELECT vt.TaskID, vt.TaskName, vt.Description, CONCAT(s.FirstName, ' ', s.LastName, ' (', e.EventName, ')') AS AssignedTo, vt.EventMemberID FROM VolunteerTask vt JOIN EventMember em ON vt.EventMemberID = em.EventMemberID JOIN Student s ON em.StudentID = s.StudentID JOIN Event e ON em.EventID = e.EventID ORDER BY vt.TaskID DESC";
    $res = $mysqli->query($query);
?>
<table class='table' id="recordsTable">
    <thead>
        <tr>
            <th>TaskID</th>
            <th>TaskName</th>
            <th>Description</th>
            <th>AssignedTo</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if($res){ while($row=$res->fetch_assoc()){ $edit_params = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8'); echo '<tr>'; echo '<td>'.htmlspecialchars($row['TaskID']).'</td>'; echo '<td>'.htmlspecialchars($row['TaskName']).'</td>'; echo '<td>'.htmlspecialchars($row['Description']).'</td>'; echo '<td>'.htmlspecialchars($row['AssignedTo']).'</td>'; echo '<td class="actions-cell"><button type="button" class="btn-small" onclick="populateTaskForm('.$edit_params.')">Edit</button><form method="post" onsubmit="return confirm(\'Are you sure you want to delete this task?\');"><input type="hidden" name="action" value="delete"><input type="hidden" name="TaskID" value="' . htmlspecialchars($row['TaskID']) . '"><button type="submit" class="btn-danger btn-small">Delete</button></form></td>'; echo '</tr>'; } } ?>
    </tbody>
</table>
</div>
<?php include 'footer.php'; ?>