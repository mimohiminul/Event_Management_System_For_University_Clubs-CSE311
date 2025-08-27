<?php require 'auth_check.php'; ?>
<?php require 'db.php'; include 'header.php'; ?>
<h2>Faculty Advisors</h2>
<div class="card"><h3>Add / Update Advisor</h3>
<form method='post' class='grid'>
<input type='hidden' name='action' value='save'>
<div><label>AdvisorID</label><input type='number' name='AdvisorID' id="advisor_id"></div>
<div><label>Name</label><input type='text' name='Name' id="advisor_name"></div>
<div><label>Email</label><input type='text' name='Email' id="advisor_email"></div>
<div><label>Department</label><input type='text' name='Department' id="advisor_department"></div>
<div class='btn-row'><button type='submit'>Save</button></div></form></div>
<?php 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $AdvisorID = ($_POST['AdvisorID']??'')!=='' ? intval($_POST['AdvisorID']) : NULL;
        $Name = trim($_POST['Name'] ?? ''); $Email = trim($_POST['Email'] ?? ''); $Department = trim($_POST['Department'] ?? '');
        $stmt=$mysqli->prepare('INSERT INTO FacultyAdvisor (AdvisorID, Name, Email, Department) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE Name=VALUES(Name), Email=VALUES(Email), Department=VALUES(Department)');
        if(!$stmt){ echo '<div class="card" style="border-left:4px solid var(--danger)">Prepare failed: '.htmlspecialchars($mysqli->error).'</div>'; }
        else{ $stmt->bind_param('isss', $AdvisorID, $Name, $Email, $Department); if(!$stmt->execute()){ echo '<div class="card" style="border-left:4px solid var(--danger)"><b>Error:</b> '.htmlspecialchars($stmt->error).'</div>'; } else { echo '<div class="card" style="border-left:4px solid var(--green)">Saved successfully.</div>'; } $stmt->close(); }
    }
    if ($action === 'delete') {
        $AdvisorID = intval($_POST['AdvisorID'] ?? 0);
        if ($AdvisorID > 0) {
            $mysqli->begin_transaction();
            try {
                $stmt1 = $mysqli->prepare('DELETE FROM Supervision WHERE AdvisorID=?'); $stmt1->bind_param('i', $AdvisorID); $stmt1->execute(); $stmt1->close();
                $stmt2 = $mysqli->prepare('DELETE FROM FacultyAdvisor WHERE AdvisorID=?'); $stmt2->bind_param('i', $AdvisorID); $stmt2->execute(); $stmt2->close();
                $mysqli->commit();
                echo '<div class="card" style="border-left:4px solid var(--green)">Advisor and their supervision records deleted successfully.</div>';
            } catch (mysqli_sql_exception $exception) {
                $mysqli->rollback();
                echo '<div class="card" style="border-left:4px solid var(--danger)"><b>Error:</b> Could not delete advisor.<br><br>'.htmlspecialchars($exception->getMessage()).'</div>';
            }
        }
    }
}
?>
<div class="card"><h3>All Faculty Advisors</h3>
    <div class="search-container">
        <label for="searchInput">🔍 Search Advisors:</label>
        <input type="text" id="searchInput" placeholder="Type a name, email, or department...">
    </div>
<?php $res=$mysqli->query('SELECT * FROM FacultyAdvisor ORDER BY 1 DESC'); ?>
<table class='table' id="recordsTable">
    <thead>
        <tr>
            <?php if($res){$fields=$res->fetch_fields(); foreach($fields as $f){ echo '<th>'.htmlspecialchars($f->name).'</th>'; } echo '<th>Actions</th>';} ?>
        </tr>
    </thead>
    <tbody>
        <?php if($res){ while($row=$res->fetch_assoc()){ echo '<tr>'; foreach($row as $key => $val){ echo '<td>'.htmlspecialchars((string)$val).'</td>'; } $edit_params = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8'); echo '<td class="actions-cell"><button type="button" class="btn-small" onclick="populateAdvisorForm('.$edit_params.')">Edit</button><form method="post" onsubmit="return confirm(\'Are you sure you want to delete this advisor?\');"><input type="hidden" name="action" value="delete"><input type="hidden" name="AdvisorID" value="' . htmlspecialchars($row['AdvisorID']) . '"><button type="submit" class="btn-danger btn-small">Delete</button></form></td>'; echo '</tr>'; } } ?>
    </tbody>
</table>
</div>
<?php include 'footer.php'; ?>