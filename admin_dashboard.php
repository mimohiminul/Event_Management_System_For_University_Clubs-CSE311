<?php require 'auth_check.php'; ?>
<?php include 'header.php'; ?>

<h2>Admin Dashboard</h2>
<div class="card">
    <h3>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?>!</h3>
    <p>From here, you can manage all aspects of the University Club System. Select an option from the main navigation menu above to get started.</p>
</div>

<div class="card">
    <h3>Quick Actions</h3>
    <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
        <a href="students.php" class="cta-button" style="text-align:center; padding: 20px; width: 100%;">Manage Students</a>
        <a href="clubs.php" class="cta-button" style="text-align:center; padding: 20px; width: 100%;">Manage Clubs</a>
        <a href="events.php" class="cta-button" style="text-align:center; padding: 20px; width: 100%;">Manage Events</a>
        <a href="venues.php" class="cta-button" style="text-align:center; padding: 20px; width: 100%;">Manage Venues</a>
    </div>
</div>

<?php include 'footer.php'; ?>