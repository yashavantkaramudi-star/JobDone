<?php
session_start();
require 'db.php';
if (!isset($_SESSION['student_id'])) { header("Location: index.php"); exit(); }

$student_id = $_SESSION['student_id'];
$student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM students WHERE id=$student_id"));

$total_topics = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM preparation WHERE student_id=$student_id"));
$completed_topics = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM preparation WHERE student_id=$student_id AND is_completed=1"));
$total = $total_topics['total'];
$completed = $completed_topics['total'];
$readiness = $total > 0 ? round(($completed / $total) * 100) : 0;

$total_companies = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM companies WHERE student_id=$student_id"));
$offers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM companies WHERE student_id=$student_id AND status='Offer'"));
$shortlisted = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM companies WHERE student_id=$student_id AND status='Shortlisted'"));

$recent_companies = mysqli_query($conn, "SELECT * FROM companies WHERE student_id=$student_id ORDER BY id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JobDone - Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand">JobDone</div>
        <div class="nav-links">
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="companies.php">Companies</a>
            <a href="preparation.php">Preparation</a>
            <a href="profile.php">Profile</a>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </nav>
    <div class="container">
        <div class="page-header">
            <h2>Welcome back, <?php echo $student['full_name']; ?>!</h2>
            <p>Here is your placement readiness overview</p>
        </div>
        <div class="metrics-grid">
            <div class="metric-card">
                <div class="metric-icon">🎯</div>
                <div class="metric-value"><?php echo $readiness; ?>%</div>
                <div class="metric-label">Readiness Score</div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width:<?php echo $readiness; ?>%"></div>
                </div>
            </div>
            <div class="metric-card">
                <div class="metric-icon">🏢</div>
                <div class="metric-value"><?php echo $total_companies['total']; ?></div>
                <div class="metric-label">Companies Applied</div>
            </div>
            <div class="metric-card">
                <div class="metric-icon">⭐</div>
                <div class="metric-value"><?php echo $shortlisted['total']; ?></div>
                <div class="metric-label">Shortlisted</div>
            </div>
            <div class="metric-card">
                <div class="metric-icon">🏆</div>
                <div class="metric-value"><?php echo $offers['total']; ?></div>
                <div class="metric-label">Offers Received</div>
            </div>
        </div>

        <div class="section-card">
            <div class="section-header">
                <h3>Preparation Progress</h3>
                <span><?php echo $completed; ?> of <?php echo $total; ?> topics completed</span>
            </div>
            <div class="progress-bar large">
                <div class="progress-fill" style="width:<?php echo $readiness; ?>%">
                    <span><?php echo $readiness; ?>%</span>
                </div>
            </div>
            <a href="preparation.php" class="btn btn-secondary" style="margin-top:12px">Continue Preparation</a>
        </div>

        <div class="section-card">
            <div class="section-header">
                <h3>Recent Company Applications</h3>
                <a href="companies.php" class="link">View All</a>
            </div>
            <?php if(mysqli_num_rows($recent_companies) > 0): ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Company</th>
                        <th>Role</th>
                        <th>Package</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($company = mysqli_fetch_assoc($recent_companies)): ?>
                    <tr>
                        <td><?php echo $company['company_name']; ?></td>
                        <td><?php echo $company['job_role']; ?></td>
                        <td><?php echo $company['package']; ?></td>
                        <td><span class="status-badge status-<?php echo strtolower($company['status']); ?>"><?php echo $company['status']; ?></span></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <p>No companies added yet</p>
                <a href="companies.php" class="btn btn-primary">Add Company</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>