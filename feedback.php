<?php require 'db.php'; include 'header.php'; ?>
<h2>Feedback</h2>

<div class="card"><h3>Add / Update Feedback</h3>
<form method='post' class='grid'>
<input type='hidden' name='action' value='save'>
<div><label>FeedbackID</label><input type='number' name='FeedbackID' id="fb_id"></div>
<div>
<label>Student (select or type ID)</label>
<?php $res=$mysqli->query("SELECT StudentID, CONCAT(FirstName,' ',LastName) AS FullName FROM Student ORDER BY FirstName"); ?>
<select name='StudentID' id="fb_student_id"><option value=''>-- Select --</option><?php if($res){while($r=$res->fetch_assoc()){ echo '<option value="'.htmlspecialchars($r['StudentID']).'">'.htmlspecialchars($r['FullName']).'</option>'; } } ?>
</select>
<input type='number' name='StudentID_manual' id="fb_student_id_manual" placeholder='Or type ID'>
</div>
<div>
<label>Event (select or type ID)</label>
<?php $res=$mysqli->query("SELECT EventID, EventName FROM Event ORDER BY EventName"); ?>
<select name='EventID' id="fb_event_id"><option value=''>-- Select --</option><?php if($res){while($r=$res->fetch_assoc()){ echo '<option value="'.htmlspecialchars($r['EventID']).'">'.htmlspecialchars($r['EventName']).'</option>'; } } ?>
</select>
<input type='number' name='EventID_manual' id="fb_event_id_manual" placeholder='Or type ID'>
</div>
<div><label>Comment</label><textarea rows='3' name='Comment' id="fb_comment"></textarea></div>
<div><label>Rating (1–5)</label><input type='number' name='Rating' id="fb_rating" min="1" max="5"></div>
<div><label>Date</label><input type='date' name='Date' id="fb_date"></div>
<div class='btn-row'><button type='submit'>Save</button></div></form></div>
<?php 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $FeedbackID = ($_POST['FeedbackID']??'')!=='' ? intval($_POST['FeedbackID']) : NULL;
        $StudentID_sel = trim($_POST['StudentID'] ?? ''); $StudentID_man = trim($_POST['StudentID_manual'] ?? '');
        if($StudentID_man!=='') $StudentID = intval($StudentID_man); else $StudentID = ($StudentID_sel==='') ? NULL : intval($StudentID_sel);
        $EventID_sel = trim($_POST['EventID'] ?? ''); $EventID_man = trim($_POST['EventID_manual'] ?? '');
        if($EventID_man!=='') $EventID = intval($EventID_man); else $EventID = ($EventID_sel==='') ? NULL : intval($EventID_sel);
        $Comment = trim($_POST['Comment'] ?? ''); $Rating = ($_POST['Rating']??'')!=='' ? intval($_POST['Rating']) : NULL; $Date = trim($_POST['Date'] ?? '');
        $stmt=$mysqli->prepare('INSERT INTO Feedback (FeedbackID, StudentID, EventID, Comment, Rating, Date) VALUES (?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE StudentID=VALUES(StudentID), EventID=VALUES(EventID), Comment=VALUES(Comment), Rating=VALUES(Rating), Date=VALUES(Date)');
        if(!$stmt){ echo '<div class="card" style="border-left:4px solid var(--danger)">Prepare failed: '.htmlspecialchars($mysqli->error).'</div>'; }
        else{ $stmt->bind_param('iiisis', $FeedbackID, $StudentID, $EventID, $Comment, $Rating, $Date); if(!$stmt->execute()){ echo '<div class="card" style="border-left:4px solid var(--danger)"><b>Error:</b> '.htmlspecialchars($stmt->error).'</div>'; } else { echo '<div class="card" style="border-left:4px solid var(--green)">Saved successfully.</div>'; } $stmt->close(); }
    }
    if ($action === 'delete') {
        $FeedbackID = intval($_POST['FeedbackID'] ?? 0);
        if ($FeedbackID > 0) {
            $stmt = $mysqli->prepare('DELETE FROM Feedback WHERE FeedbackID=?'); 
            $stmt->bind_param('i', $FeedbackID);
            if(!$stmt->execute()){ echo '<div class="card" style="border-left:4px solid var(--danger)">Delete error: '.htmlspecialchars($stmt->error).'</div>'; } else { echo '<div class="card" style="border-left:4px solid var(--green)">Feedback deleted successfully.</div>'; } $stmt->close();
        }
    }
}
?>

<div class="card"><h3>All Feedback Records</h3>
    <div class="search-container">
        <label for="searchInput">🔍 Search Feedback:</label>
        <input type="text" id="searchInput" placeholder="Type a student name, event, or comment...">
    </div>
<?php 
    $query = "SELECT f.FeedbackID, CONCAT(s.FirstName, ' ', s.LastName) AS StudentName, e.EventName, f.Comment, f.Rating, f.Date, f.StudentID, f.EventID FROM Feedback f JOIN Student s ON f.StudentID = s.StudentID JOIN Event e ON f.EventID = e.EventID ORDER BY f.FeedbackID DESC";
    $res = $mysqli->query($query);
?>
<table class='table' id="recordsTable">
    <thead>
        <tr>
            <th>FeedbackID</th>
            <th>StudentName</th>
            <th>EventName</th>
            <th>Comment</th>
            <th>Rating</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if($res){ while($row=$res->fetch_assoc()){ $edit_params = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8'); echo '<tr>'; echo '<td>'.htmlspecialchars($row['FeedbackID']).'</td>'; echo '<td>'.htmlspecialchars($row['StudentName']).'</td>'; echo '<td>'.htmlspecialchars($row['EventName']).'</td>'; echo '<td>'.htmlspecialchars($row['Comment']).'</td>'; echo '<td>'.htmlspecialchars($row['Rating']).'</td>'; echo '<td>'.htmlspecialchars($row['Date']).'</td>'; echo '<td class="actions-cell"><button type="button" class="btn-small" onclick="populateFeedbackForm('.$edit_params.')">Edit</button><form method="post" onsubmit="return confirm(\'Are you sure you want to delete this feedback?\');"><input type="hidden" name="action" value="delete"><input type="hidden" name="FeedbackID" value="' . htmlspecialchars($row['FeedbackID']) . '"><button type="submit" class="btn-danger btn-small">Delete</button></form></td>'; echo '</tr>'; } } ?>
    </tbody>
</table>
</div>
<?php include 'footer.php'; ?>