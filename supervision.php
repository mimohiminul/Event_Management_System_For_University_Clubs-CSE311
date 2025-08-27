<?php require 'auth_check.php'; ?>
<?php require 'db.php'; include 'header.php'; ?>
<h2>Supervision (Faculty ↔ Club)</h2>

<div class="card"><h3>Add / Update Supervision</h3>
<form method='post' class='grid'>
<input type='hidden' name='action' value='save'>
<div>
<label>Advisor (select or type ID)</label>
<?php $res=$mysqli->query("SELECT AdvisorID, Name FROM FacultyAdvisor ORDER BY Name"); ?>
<select name='AdvisorID' id="sup_advisor_id"><option value=''>-- Select --</option><?php if($res){while($r=$res->fetch_assoc()){ echo '<option value="'.htmlspecialchars($r['AdvisorID']).'">'.htmlspecialchars($r['Name']).'</option>'; } } ?>
</select>
<input type='number' name='AdvisorID_manual' id="sup_advisor_id_manual" placeholder='Or type ID'>
</div>
<div>
<label>Club (select or type ID)</label>
<?php $res=$mysqli->query("SELECT ClubID, ClubName FROM Club ORDER BY ClubName"); ?>
<select name='ClubID' id="sup_club_id"><option value=''>-- Select --</option><?php if($res){while($r=$res->fetch_assoc()){ echo '<option value="'.htmlspecialchars($r['ClubID']).'">'.htmlspecialchars($r['ClubName']).'</option>'; } } ?>
</select>
<input type='number' name='ClubID_manual' id="sup_club_id_manual" placeholder='Or type ID'>
</div>
<div><label>Start Date</label><input type='date' name='StartDate' id="sup_startdate"></div>
<div><label>End Date</label><input type='date' name='EndDate' id="sup_enddate"></div>
<div class='btn-row'>
    <button type='submit'>Save</button>
    <button type="button" id="clearBtn" class="btn-secondary" style="display:none;" onclick="clearSupervisionForm()">Clear / New</button>
</div>
</form></div>
<?php 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $AdvisorID_sel = trim($_POST['AdvisorID'] ?? ''); $AdvisorID_man = trim($_POST['AdvisorID_manual'] ?? '');
        if($AdvisorID_man!=='') $AdvisorID = intval($AdvisorID_man); else $AdvisorID = ($AdvisorID_sel==='') ? NULL : intval($AdvisorID_sel);
        $ClubID_sel = trim($_POST['ClubID'] ?? ''); $ClubID_man = trim($_POST['ClubID_manual'] ?? '');
        if($ClubID_man!=='') $ClubID = intval($ClubID_man); else $ClubID = ($ClubID_sel==='') ? NULL : intval($ClubID_sel);
        $StartDate = trim($_POST['StartDate'] ?? ''); if($StartDate==='') $StartDate=NULL;
        $EndDate = trim($_POST['EndDate'] ?? ''); if($EndDate==='') $EndDate=NULL;
        $stmt=$mysqli->prepare('INSERT INTO Supervision (AdvisorID, ClubID, StartDate, EndDate) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE StartDate=VALUES(StartDate), EndDate=VALUES(EndDate)');
        if(!$stmt){ echo '<div class="card" style="border-left:4px solid var(--danger)">Prepare failed: '.htmlspecialchars($mysqli->error).'</div>'; }
        else{ $stmt->bind_param('iiss', $AdvisorID, $ClubID, $StartDate, $EndDate); if(!$stmt->execute()){ echo '<div class="card" style="border-left:4px solid var(--danger)"><b>Error:</b> '.htmlspecialchars($stmt->error).'</div>'; } else { echo '<div class="card" style="border-left:4px solid var(--green)">Saved successfully.</div>'; } $stmt->close(); }
    }
    if ($action === 'delete') {
        $AdvisorID = intval($_POST['AdvisorID'] ?? 0); $ClubID = intval($_POST['ClubID'] ?? 0);
        $stmt = $mysqli->prepare("DELETE FROM Supervision WHERE AdvisorID=? AND ClubID=?");
        $stmt->bind_param('ii', $AdvisorID, $ClubID);
        if(!$stmt->execute()){ echo '<div class="card" style="border-left:4px solid var(--danger)">Delete error: '.htmlspecialchars($stmt->error).'</div>'; } else { echo '<div class="card" style="border-left:4px solid var(--green)">Supervision record deleted.</div>'; } $stmt->close();
    }
}
?>

<div class="card"><h3>All Supervision Records</h3>
    <div class="search-container">
        <label for="searchInput">🔍 Search Records:</label>
        <input type="text" id="searchInput" placeholder="Type an advisor or club name...">
    </div>
<?php 
    $query = "SELECT fa.Name AS AdvisorName, c.ClubName, sp.StartDate, sp.EndDate, sp.AdvisorID, sp.ClubID FROM Supervision sp JOIN FacultyAdvisor fa ON sp.AdvisorID = fa.AdvisorID JOIN Club c ON sp.ClubID = c.ClubID ORDER BY fa.Name, c.ClubName";
    $res = $mysqli->query($query);
?>
<table class='table' id="recordsTable">
    <thead>
        <tr>
            <th>AdvisorName</th>
            <th>ClubName</th>
            <th>StartDate</th>
            <th>EndDate</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if($res){ while($row=$res->fetch_assoc()){ $edit_params = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8'); echo '<tr>'; echo '<td>'.htmlspecialchars($row['AdvisorName']).'</td>'; echo '<td>'.htmlspecialchars($row['ClubName']).'</td>'; echo '<td>'.htmlspecialchars($row['StartDate']).'</td>'; echo '<td>'.htmlspecialchars($row['EndDate']).'</td>'; echo '<td class="actions-cell"><button type="button" class="btn-small" onclick="populateSupervisionForm('.$edit_params.')">Edit</button><form method="post" onsubmit="return confirm(\'Are you sure you want to delete this supervision record?\');"><input type="hidden" name="action" value="delete"><input type="hidden" name="AdvisorID" value="' . htmlspecialchars($row['AdvisorID']) . '"><input type="hidden" name="ClubID" value="' . htmlspecialchars($row['ClubID']) . '"><button type="submit" class="btn-danger btn-small">Delete</button></form></td>'; echo '</tr>'; } } ?>
    </tbody>
</table>
</div>
<?php include 'footer.php'; ?>