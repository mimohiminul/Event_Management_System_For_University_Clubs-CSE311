<?php 
require 'db.php'; 
include 'header.php'; 
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save_student') {
        $StudentID = ($_POST['StudentID']??'')!=='' ? intval($_POST['StudentID']) : NULL;
        $FirstName = trim($_POST['FirstName'] ?? ''); $LastName = trim($_POST['LastName'] ?? '');
        $DateOfBirth = trim($_POST['DateOfBirth'] ?? ''); $Email = trim($_POST['Email'] ?? '');
        $Department = trim($_POST['Department'] ?? '');
        $PrimaryPhone = trim($_POST['PrimaryPhone'] ?? '');

        if ($StudentID === NULL) {
            $message = '<div class="card" style="border-left:4px solid var(--danger)"><b>Error:</b> StudentID is a required field.</div>';
        } else {
            // Check if StudentID already exists to prevent errors
            $check_stmt = $mysqli->prepare("SELECT StudentID FROM Student WHERE StudentID = ?");
            $check_stmt->bind_param("i", $StudentID);
            $check_stmt->execute();
            $check_stmt->store_result();
            if ($check_stmt->num_rows > 0) {
                 $message = '<div class="card" style="border-left:4px solid var(--danger)"><b>Error:</b> A student with this ID already exists.</div>';
            } else {
                $stmt_student = $mysqli->prepare('INSERT INTO Student (StudentID, FirstName, LastName, DateOfBirth, Email, Department) VALUES (?, ?, ?, ?, ?, ?)');
                $stmt_student->bind_param('isssss', $StudentID, $FirstName, $LastName, $DateOfBirth, $Email, $Department);
                
                if ($stmt_student->execute()) {
                    if ($PrimaryPhone !== '') {
                        $stmt_phone = $mysqli->prepare("INSERT INTO StudentPhone (StudentID, Phone) VALUES (?, ?)");
                        $stmt_phone->bind_param("is", $StudentID, $PrimaryPhone);
                        $stmt_phone->execute();
                        $stmt_phone->close();
                    }
                    $message = '<div class="card" style="border-left:4px solid var(--green)">Registration successful! Thank you.</div>';
                } else {
                    $message = '<div class="card" style="border-left:4px solid var(--danger)"><b>Error:</b> '.htmlspecialchars($stmt_student->error).'</div>';
                }
                $stmt_student->close();
            }
            $check_stmt->close();
        }
    }
}
?>

<h2>Student Registration</h2>
<div class="card">
    <h3>Create Your Profile</h3>
    <?php echo $message; ?>
    <form method='post' class='grid'>
        <input type='hidden' name='action' value='save_student'>
        <div><label>StudentID</label><input type='number' name='StudentID' required></div>
        <div><label>First Name</label><input type='text' name='FirstName'></div>
        <div><label>Last Name</label><input type='text' name='LastName'></div>
        <div><label>Date of Birth</label><input type='date' name='DateOfBirth'></div>
        <div><label>Email</label><input type='email' name='Email'></div>
        <div><label>Department</label><input type='text' name='Department'></div>
        <div><label>Mobile Number</label><input type='text' name='PrimaryPhone'></div>
        <div class='btn-row'><button type='submit'>Register</button></div>
    </form>
</div>

<?php include 'footer.php'; ?>