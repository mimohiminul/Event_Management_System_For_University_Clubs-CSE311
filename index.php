<?php 
require 'db.php'; 
include 'header.php';

// Fetch stats from the database
$student_count = $mysqli->query("SELECT COUNT(*) as count FROM Student")->fetch_assoc()['count'];
$club_count = $mysqli->query("SELECT COUNT(*) as count FROM Club")->fetch_assoc()['count'];
$event_count = $mysqli->query("SELECT COUNT(*) as count FROM Event")->fetch_assoc()['count'];
$sponsor_count = $mysqli->query("SELECT COUNT(*) as count FROM Sponsor")->fetch_assoc()['count'];
?>

<section class="hero">
    <div class="hero-content">
        <h1>EVENT MANAGEMENT SYSTEM FOR UNIVERSITY CLUBS</h1>
        <p>Streamline your club activities, manage events, and engage with students like never before.</p>
        <a href="events.php" class="cta-button">Explore Upcoming Events</a>
    </div>
    <div class="hero-animation">
        <img src="nsu-event-image.jpg" alt="Illustration of students celebrating at North South University">
    </div>
</section>

<section class="stats-section fade-in-section">
    <div class="stat-item">
        <i class="fas fa-user-graduate"></i>
        <span class="stat-number"><?php echo $student_count; ?></span>
        <p class="stat-label">Total Students</p>
    </div>
    <div class="stat-item">
        <i class="fas fa-users-cog"></i>
        <span class="stat-number"><?php echo $club_count; ?></span>
        <p class="stat-label">Active Clubs</p>
    </div>
    <div class="stat-item">
        <i class="fas fa-calendar-alt"></i>
        <span class="stat-number"><?php echo $event_count; ?></span>
        <p class="stat-label">Managed Events</p>
    </div>
    <div class="stat-item">
        <i class="fas fa-handshake"></i>
        <span class="stat-number"><?php echo $sponsor_count; ?></span>
        <p class="stat-label">Valued Sponsors</p>
    </div>
</section>

<section class="features fade-in-section">
    <h2>Core Features</h2>
    <div class="feature-cards">
        <div class="card">
            <h3><i class="fas fa-calendar-check"></i> Effortless Event Planning</h3>
            <p>Organize, schedule, and manage all your club events from a centralized dashboard.</p>
        </div>
        <div class="card">
            <h3><i class="fas fa-users"></i> Student Engagement</h3>
            <p>Easily manage members, volunteers, and participants for every activity.</p>
        </div>
        <div class="card">
            <h3><i class="fas fa-project-diagram"></i> Seamless Coordination</h3>
            <p>Coordinate with faculty advisors, sponsors, and venues all in one place.</p>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>