<?php
session_start();
require 'db.php';
if (!isset($_SESSION['student_id'])) { header("Location: index.php"); exit(); }

$student_id = $_SESSION['student_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['toggle_topic'])) {
    $topic_id = $_POST['topic_id'];
    $current = mysqli_fetch_assoc(mysqli_query($conn, "SELECT is_completed FROM preparation WHERE id=$topic_id AND student_id=$student_id"));
    $new_status = $current['is_completed'] == 1 ? 0 : 1;
    mysqli_query($conn, "UPDATE preparation SET is_completed=$new_status WHERE id=$topic_id AND student_id=$student_id");
}

$categories = ['DSA', 'Core CS', 'Aptitude', 'Soft Skills'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JobDone - Preparation</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand">JobDone</div>
        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="companies.php">Companies</a>
            <a href="preparation.php" class="active">Preparation</a>
            <a href="profile.php">Profile</a>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </nav>
    <div class="container">
        <div class="page-header">
            <h2>Preparation Tracker</h2>
            <p>Track your topics and measure your readiness</p>
        </div>
        <?php foreach($categories as $category): ?>
        <?php
        $topics = mysqli_query($conn, "SELECT * FROM preparation WHERE student_id=$student_id AND category='$category'");
        $cat_total = mysqli_num_rows($topics);
        $cat_done = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM preparation WHERE student_id=$student_id AND category='$category' AND is_completed=1"));
        $cat_percent = $cat_total > 0 ? round(($cat_done['total'] / $cat_total) * 100) : 0;
        $topics = mysqli_query($conn, "SELECT * FROM preparation WHERE student_id=$student_id AND category='$category'");
        ?>
        <div class="section-card">
            <div class="section-header">
                <h3><?php echo $category; ?></h3>
                <span><?php echo $cat_done['total']; ?>/<?php echo $cat_total; ?> completed — <?php echo $cat_percent; ?>%</span>
            </div>
            <div class="progress-bar" style="margin-bottom:16px">
                <div class="progress-fill" style="width:<?php echo $cat_percent; ?>%"></div>
            </div>
            <div class="topics-grid">
                <?php while($topic = mysqli_fetch_assoc($topics)): ?>
                <form method="POST">
                    <input type="hidden" name="topic_id" value="<?php echo $topic['id']; ?>">
                    <button type="submit" name="toggle_topic" class="topic-btn <?php echo $topic['is_completed'] ? 'completed' : ''; ?>">
                        <span class="topic-check"><?php echo $topic['is_completed'] ? '✓' : '○'; ?></span>
                        <?php echo $topic['topic']; ?>
                    </button>
                </form>
                <?php endwhile; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</body>
</html>