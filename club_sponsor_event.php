<?php require 'auth_check.php'; ?>
<?php require 'db.php'; include 'header.php'; ?>
<h2>Event Sponsorship Management</h2>
<div class="card"><h3>Assign a Sponsor to an Event</h3>
<form method='post' class='grid'>
<input type='hidden' name='action' value='save'>
<div>
<label>Club (select or type ID)</label>
<?php $res=$mysqli->query("SELECT ClubID, ClubName FROM Club ORDER BY ClubName"); ?>
<select name='ClubID' id="cse_club_id"><option value=''>-- Select --</option><?php if($res){while($r=$res->fetch_assoc()){ echo '<option value="'.htmlspecialchars($r['ClubID']).'">'.htmlspecialchars($r['ClubName']).'</option>'; } } ?>
</select>
<input type='number' name='ClubID_manual' id="cse_club_id_manual" placeholder='Or type ID'>
</div>
<div>
<label>Sponsor (select or type ID)</label>
<?php $res=$mysqli->query("SELECT SponsorID, SponsorName FROM Sponsor ORDER BY SponsorName"); ?>
<select name='SponsorID' id="cse_sponsor_id"><option value=''>-- Select --</option><?php if($res){while($r=$res->fetch_assoc()){ echo '<option value="'.htmlspecialchars($r['SponsorID']).'">'.htmlspecialchars($r['SponsorName']).'</option>'; } } ?>
</select>
<input type='number' name='SponsorID_manual' id="cse_sponsor_id_manual" placeholder='Or type ID'>
</div>
<div>
<label>Event (select or type ID)</label>
<?php $res=$mysqli->query("SELECT EventID, EventName FROM Event ORDER BY EventName"); ?>
<select name='EventID' id="cse_event_id"><option value=''>-- Select --</option><?php if($res){while($r=$res->fetch_assoc()){ echo '<option value="'.htmlspecialchars($r['EventID']).'">'.htmlspecialchars($r['EventName']).'</option>'; } } ?>
</select>
<input type='number' name='EventID_manual' id="cse_event_id_manual" placeholder='Or type ID'>
</div>
<div><label>Contribution Amount</label><input type='number' step='0.01' name='ContributionAmount' id="cse_amount"></div>
<div class='btn-row'>
    <button type='submit'>Save</button>
    <button type="button" id="clearBtn" class="btn-secondary" style="display:none;" onclick="clearSponsorshipForm()">Clear / New</button>
</div>
</form></div>
<?php 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $ClubID_sel = trim($_POST['ClubID'] ?? ''); $ClubID_man = trim($_POST['ClubID_manual'] ?? '');
        if($ClubID_man!=='') $ClubID = intval($ClubID_man); else $ClubID = ($ClubID_sel==='') ? NULL : intval($ClubID_sel);
        $SponsorID_sel = trim($_POST['SponsorID'] ?? ''); $SponsorID_man = trim($_POST['SponsorID_manual'] ?? '');
        if($SponsorID_man!=='') $SponsorID = intval($SponsorID_man); else $SponsorID = ($SponsorID_sel==='') ? NULL : intval($SponsorID_sel);
        $EventID_sel = trim($_POST['EventID'] ?? ''); $EventID_man = trim($_POST['EventID_manual'] ?? '');
        if($EventID_man!=='') $EventID = intval($EventID_man); else $EventID = ($EventID_sel==='') ? NULL : intval($EventID_sel);
        $ContributionAmount = ($_POST['ContributionAmount']??'')!=='' ? floatval($_POST['ContributionAmount']) : NULL;
        $stmt=$mysqli->prepare('INSERT INTO ClubSponsorEvent (ClubID, SponsorID, EventID, ContributionAmount) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE ContributionAmount=VALUES(ContributionAmount)');
        if(!$stmt){ echo '<div class="card" style="border-left:4px solid var(--danger)">Prepare failed: '.htmlspecialchars($mysqli->error).'</div>'; }
        else{ $stmt->bind_param('iiid', $ClubID, $SponsorID, $EventID, $ContributionAmount); if(!$stmt->execute()){ echo '<div class="card" style="border-left:4px solid var(--danger)"><b>Error:</b> '.htmlspecialchars($stmt->error).'</div>'; } else { echo '<div class="card" style="border-left:4px solid var(--green)">Saved successfully.</div>'; } $stmt->close(); }
    }
    if ($action === 'delete') {
        $ClubID = intval($_POST['ClubID'] ?? 0); $SponsorID = intval($_POST['SponsorID'] ?? 0); $EventID = intval($_POST['EventID'] ?? 0);
        $stmt = $mysqli->prepare("DELETE FROM ClubSponsorEvent WHERE ClubID=? AND SponsorID=? AND EventID=?");
        $stmt->bind_param('iii', $ClubID, $SponsorID, $EventID);
        if(!$stmt->execute()){ echo '<div class="card" style="border-left:4px solid var(--danger)">Delete error: '.htmlspecialchars($stmt->error).'</div>'; } else { echo '<div class="card" style="border-left:4px solid var(--green)">Sponsorship record deleted.</div>'; } $stmt->close();
    }
}
?>

<div class="card"><h3>All Sponsorship Records</h3>
    <div class="search-container">
        <label for="searchInput">🔍 Search Records:</label>
        <input type="text" id="searchInput" placeholder="Type an event, club, or sponsor name...">
    </div>
<?php 
    $query = "SELECT e.EventName, c.ClubName, s.SponsorName, cse.ContributionAmount, cse.ClubID, cse.SponsorID, cse.EventID FROM ClubSponsorEvent cse JOIN Event e ON cse.EventID = e.EventID JOIN Club c ON cse.ClubID = c.ClubID JOIN Sponsor s ON cse.SponsorID = s.SponsorID ORDER BY e.EventName, c.ClubName, s.SponsorName";
    $res=$mysqli->query($query); 
?>
<table class='table' id="recordsTable">
    <thead>
        <tr>
            <th>EventName</th>
            <th>ClubName</th>
            <th>SponsorName</th>
            <th>ContributionAmount</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if($res){ while($row=$res->fetch_assoc()){ $edit_params = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8'); echo '<tr>'; echo '<td>'.htmlspecialchars($row['EventName']).'</td>'; echo '<td>'.htmlspecialchars($row['ClubName']).'</td>'; echo '<td>'.htmlspecialchars($row['SponsorName']).'</td>'; echo '<td>'.htmlspecialchars($row['ContributionAmount']).'</td>'; echo '<td class="actions-cell"><button type="button" class="btn-small" onclick="populateSponsorshipForm('.$edit_params.')">Edit</button><form method="post" onsubmit="return confirm(\'Are you sure you want to delete this sponsorship record?\');"><input type="hidden" name="action" value="delete"><input type="hidden" name="ClubID" value="' . htmlspecialchars($row['ClubID']) . '"><input type="hidden" name="SponsorID" value="' . htmlspecialchars($row['SponsorID']) . '"><input type="hidden" name="EventID" value="' . htmlspecialchars($row['EventID']) . '"><button type="submit" class="btn-danger btn-small">Delete</button></form></td>'; echo '</tr>'; } } ?>
    </tbody>
</table>
</div>
<?php include 'footer.php'; ?>