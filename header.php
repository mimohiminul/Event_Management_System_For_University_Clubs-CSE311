<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Event Management System</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<header class="topbar">
    <div class="logo">
        <a href="index.php">🎓 ClubConnect</a>
    </div>
    <nav>
        <?php if (isset($_SESSION['admin_id'])): // --- ADMIN IS LOGGED IN --- ?>
            
            <span class="welcome-message">Welcome, <?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?>!</span>
            
            <a href="students.php"><i class="fas fa-user-graduate"></i> Students</a>
            <a href="clubs.php"><i class="fas fa-users-cog"></i> Clubs</a>
            <a href="venues.php"><i class="fas fa-map-marker-alt"></i> Venues</a>
            <a href="events.php"><i class="fas fa-calendar-alt"></i> Events</a>
            <a href="sponsors.php"><i class="fas fa-handshake"></i> Sponsors</a>
            <a href="club_sponsor_event.php"><i class="fas fa-link"></i> Event Sponsorship</a>
            <a href="advisors.php"><i class="fas fa-user-tie"></i> Faculty</a>
            <a href="supervision.php"><i class="fas fa-user-shield"></i> Supervision</a>
            <a href="event_members.php"><i class="fas fa-user-friends"></i> Event Members</a>
            <a href="volunteer_tasks.php"><i class="fas fa-tasks"></i> Volunteer</a>
            <a href="feedback.php"><i class="fas fa-comment"></i> Feedback</a>
            
            <a href="logout.php" class="btn-small btn-danger" style="text-decoration: none;">Logout</a>

        <?php else: // --- PUBLIC VISITOR --- ?>

            <a href="index.php"><i class="fas fa-home"></i> Home</a>
            <a href="register.php"><i class="fas fa-user-plus"></i> Student Registration</a>
            <a href="feedback.php"><i class="fas fa-comment"></i> Feedback</a>

        <?php endif; ?>
    </nav>
</header>

<main class="container">