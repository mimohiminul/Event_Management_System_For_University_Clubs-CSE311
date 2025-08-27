<?php 
require 'auth_check.php';
require 'db.php'; 
include 'header.php'; 

// --- INITIALIZE VARIABLES ---
$student_to_edit = null;
$student_phones = [];
$primary_phone = '';
$edit_mode = false;

// --- HANDLE GET REQUEST FOR EDITING ---
if (isset($_GET['edit_id'])) {
    $edit_id = intval($_GET['edit_id']);
    if ($edit_id > 0) {
        $stmt = $mysqli->prepare("SELECT * FROM Student WHERE StudentID = ?");
        $stmt->bind_param("i", $edit_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $student_to_edit = $result->fetch_assoc();
            $edit_mode = true;
            $phone_stmt = $mysqli->prepare("SELECT * FROM StudentPhone WHERE StudentID = ?");
            $phone_stmt->bind_param("i", $edit_id);
            $phone_stmt->execute();
            $phone_result = $phone_stmt->get_result();
            while ($phone_row = $phone_result->fetch_assoc()) {
                $student_phones[] = $phone_row;
            }
            if (!empty($student_phones)) {
                $primary_phone = $student_phones[0]['Phone'];
            }
            $phone_stmt->close();
        }
        $stmt->close();
    }
}

// --- HANDLE ALL POST ACTIONS ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save_student') {
        $StudentID = ($_POST['StudentID']??'')!=='' ? intval($_POST['StudentID']) : NULL;
        $FirstName = trim($_POST['FirstName'] ?? ''); $LastName = trim($_POST['LastName'] ?? '');
        $DateOfBirth = trim($_POST['DateOfBirth'] ?? ''); $Email = trim($_POST['Email'] ?? '');
        $Department = trim($_POST['Department'] ?? '');
        $PrimaryPhone = trim($_POST['PrimaryPhone'] ?? '');

        if ($StudentID === NULL) {
            echo '<div class="card" style="border-left:4px solid var(--danger)"><b>Error:</b> StudentID is a required field.</div>';
        } else {
            $stmt_student = $mysqli->prepare('INSERT INTO Student (StudentID, FirstName, LastName, DateOfBirth, Email, Department) VALUES (?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE FirstName=VALUES(FirstName), LastName=VALUES(LastName), DateOfBirth=VALUES(DateOfBirth), Email=VALUES(Email), Department=VALUES(Department)');
            $stmt_student->bind_param('isssss', $StudentID, $FirstName, $LastName, $DateOfBirth, $Email, $Department);
            
            if ($stmt_student->execute()) {
                if ($PrimaryPhone !== '') {
                    $stmt_phone = $mysqli->prepare("INSERT INTO StudentPhone (StudentID, Phone) VALUES (?, ?) ON DUPLICATE KEY UPDATE Phone=Phone");
                    $stmt_phone->bind_param("is", $StudentID, $PrimaryPhone);
                    $stmt_phone->execute();
                    $stmt_phone->close();
                }
                echo '<div class="card" style="border-left:4px solid var(--green)">Student data saved successfully.</div>';
            } else {
                echo '<div class="card" style="border-left:4px solid var(--danger)"><b>Error:</b> '.htmlspecialchars($stmt_student->error).'</div>';
            }
            $stmt_student->close();
        }
    }

    if ($action === 'delete_student') {
        $StudentID = intval($_POST['StudentID'] ?? 0);
        if ($StudentID > 0) {
            $mysqli->begin_transaction();
            try {
                $stmt_phone = $mysqli->prepare('DELETE FROM StudentPhone WHERE StudentID=?');
                $stmt_phone->bind_param('i', $StudentID);
                $stmt_phone->execute();
                $stmt_phone->close();
                $stmt_student = $mysqli->prepare('DELETE FROM Student WHERE StudentID=?');
                $stmt_student->bind_param('i', $StudentID);
                $stmt_student->execute();
                $stmt_student->close();
                $mysqli->commit();
                echo '<div class="card" style="border-left:4px solid var(--green)">Student and their phone numbers deleted successfully.</div>';
            } catch (mysqli_sql_exception $exception) {
                $mysqli->rollback();
                echo '<div class="card" style="border-left:4px solid var(--danger)">Delete error: '.htmlspecialchars($exception->getMessage()).'</div>';
            }
        }
    }

    if ($action === 'add_phone') {
        $StudentID = intval($_POST['StudentID'] ?? 0);
        $Phone = trim($_POST['Phone'] ?? '');
        if ($StudentID > 0 && $Phone !== '') {
            $stmt = $mysqli->prepare('INSERT INTO StudentPhone (StudentID, Phone) VALUES (?, ?)');
            $stmt->bind_param('is', $StudentID, $Phone);
            if(!$stmt->execute()){ echo '<div class="card" style="border-left:4px solid var(--danger)"><b>Error adding phone:</b> '.htmlspecialchars($stmt->error).'</div>'; } 
            else { echo '<div class="card" style="border-left:4px solid var(--green)">Phone number added successfully.</div>'; }
            $stmt->close();
            echo "<script>window.location.href='students.php?edit_id=$StudentID';</script>";
        }
    }

    if ($action === 'delete_phone') {
        $StudentID = intval($_POST['StudentID'] ?? 0);
        $Phone = trim($_POST['Phone'] ?? '');
        if ($StudentID > 0 && $Phone !== '') {
            $stmt = $mysqli->prepare('DELETE FROM StudentPhone WHERE StudentID=? AND Phone=?');
            $stmt->bind_param('is', $StudentID, $Phone);
            if(!$stmt->execute()){ echo '<div class="card" style="border-left:4px solid var(--danger)"><b>Error deleting phone:</b> '.htmlspecialchars($stmt->error).'</div>'; } 
            else { echo '<div class="card" style="border-left:4px solid var(--green)">Phone number deleted successfully.</div>'; }
            $stmt->close();
            echo "<script>window.location.href='students.php?edit_id=$StudentID';</script>";
        }
    }
}

// --- Display "New Student Created" Message ---
if (isset($_GET['new']) && $_GET['new'] == 1) {
    echo '<div class="card" style="border-left:4px solid var(--green)">New student created successfully. You can now add their phone numbers below.</div>';
}
?>

<h2>Students</h2>

<div class="card"><h3>Add / Update Student</h3>
<form method='post' class='grid'>
<input type='hidden' name='action' value='save_student'>
<div><label>StudentID</label><input type='number' name='StudentID' value="<?php echo htmlspecialchars($student_to_edit['StudentID'] ?? ''); ?>" required></div>
<div><label>First Name</label><input type='text' name='FirstName' value="<?php echo htmlspecialchars($student_to_edit['FirstName'] ?? ''); ?>"></div>
<div><label>Last Name</label><input type='text' name='LastName' value="<?php echo htmlspecialchars($student_to_edit['LastName'] ?? ''); ?>"></div>
<div><label>Date of Birth</label><input type='date' name='DateOfBirth' value="<?php echo htmlspecialchars($student_to_edit['DateOfBirth'] ?? ''); ?>"></div>
<div><label>Email</label><input type='text' name='Email' value="<?php echo htmlspecialchars($student_to_edit['Email'] ?? ''); ?>"></div>
<div><label>Department</label><input type='text' name='Department' value="<?php echo htmlspecialchars($student_to_edit['Department'] ?? ''); ?>"></div>
<div><label>Mobile Number</label><input type='text' name='PrimaryPhone' value="<?php echo htmlspecialchars($primary_phone); ?>"></div>
<div class='btn-row'>
    <button type='submit'>Save Student</button>
    <?php if ($edit_mode): ?>
        <a href="students.php" class="btn-secondary" style="text-decoration: none; padding: 12px 24px;">Cancel Edit</a>
    <?php endif; ?>
</div>
</form></div>

<?php if ($edit_mode): ?>
<div class="card">
    <h3>Manage All Phone Numbers for <?php echo htmlspecialchars($student_to_edit['FirstName'].' '.$student_to_edit['LastName']); ?></h3>
    <table class="table">
        <thead><tr><th>Phone Number</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($student_phones as $phone): ?>
                <tr>
                    <td><?php echo htmlspecialchars($phone['Phone'] ?? ''); ?></td>
                    <td class="actions-cell">
                        <form method="post" onsubmit="return confirm('Are you sure?');">
                            <input type="hidden" name="action" value="delete_phone">
                            <input type="hidden" name="StudentID" value="<?php echo htmlspecialchars($phone['StudentID'] ?? ''); ?>">
                            <input type="hidden" name="Phone" value="<?php echo htmlspecialchars($phone['Phone'] ?? ''); ?>">
                            <button type="submit" class="btn-danger btn-small">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($student_phones)): ?>
                <tr><td colspan="2">No phone numbers found for this student.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <hr style="margin: 1.5rem 0;">
    <form method="post" style="display:flex; gap:1rem; align-items:flex-end;">
        <input type="hidden" name="action" value="add_phone">
        <input type="hidden" name="StudentID" value="<?php echo htmlspecialchars($student_to_edit['StudentID']); ?>">
        <div style="flex-grow:1;">
            <label>Add Another Phone Number</label>
            <input type="text" name="Phone" required>
        </div>
        <div>
            <button type="submit">Add Phone</button>
        </div>
    </form>
</div>
<?php endif; ?>

<div class="card"><h3>All Student Records</h3>
    <div class="search-container">
        <label for="searchInput">🔍 Search Students:</label>
        <input type="text" id="searchInput" placeholder="Type a name, email, or department...">
    </div>
<?php 
    $query = "SELECT s.StudentID, s.FirstName, s.LastName, s.DateOfBirth, s.Email, s.Department, 
                (SELECT MIN(Phone) FROM StudentPhone sp WHERE sp.StudentID = s.StudentID) AS MobileNumber
              FROM Student s 
              ORDER BY s.StudentID DESC";
    $res = $mysqli->query($query); 
?>
<table class='table' id="recordsTable">
    <thead>
        <tr>
            <th>StudentID</th>
            <th>FirstName</th>
            <th>LastName</th>
            <th>DateOfBirth</th>
            <th>Email</th>
            <th>Department</th>
            <th>Mobile Number</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        if($res){
            while($row=$res->fetch_assoc()){ 
                $edit_url = 'students.php?edit_id=' . htmlspecialchars($row['StudentID']);
                echo '<tr>';
                echo '<td>'.htmlspecialchars($row['StudentID']).'</td>';
                echo '<td>'.htmlspecialchars($row['FirstName']).'</td>';
                echo '<td>'.htmlspecialchars($row['LastName']).'</td>';
                echo '<td>'.htmlspecialchars($row['DateOfBirth']).'</td>';
                echo '<td>'.htmlspecialchars($row['Email']).'</td>';
                echo '<td>'.htmlspecialchars($row['Department']).'</td>';
                echo '<td>'.htmlspecialchars($row['MobileNumber'] ?? 'N/A').'</td>';
                echo '<td class="actions-cell">
                        <button type="button" class="btn-small" onclick="window.location.href=\'' . $edit_url . '\'">Edit</button>
                        <form method="post" onsubmit="return confirm(\'Are you sure you want to delete this student and all their phone numbers?\');">
                            <input type="hidden" name="action" value="delete_student">
                            <input type="hidden" name="StudentID" value="' . htmlspecialchars($row['StudentID']) . '">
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