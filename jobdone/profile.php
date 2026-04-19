<?php
session_start();
require 'db.php';
if (!isset($_SESSION['student_id'])) { header("Location: index.php"); exit(); }

$student_id = $_SESSION['student_id'];
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $college = mysqli_real_escape_string($conn, $_POST['college']);
    $branch = mysqli_real_escape_string($conn, $_POST['branch']);
    $semester = mysqli_real_escape_string($conn, $_POST['semester']);
    $cgpa = mysqli_real_escape_string($conn, $_POST['cgpa']);
    $target_role = mysqli_real_escape_string($conn, $_POST['target_role']);
    mysqli_query($conn, "UPDATE students SET full_name='$full_name', college='$college', branch='$branch', semester='$semester', cgpa='$cgpa', target_role='$target_role' WHERE id=$student_id");
    $_SESSION['student_name'] = $full_name;
    $success = "Profile updated successfully!";
}

$student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM students WHERE id=$student_id"));
$total_topics = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM preparation WHERE student_id=$student_id"));
$completed_topics = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM preparation WHERE student_id=$student_id AND is_completed=1"));
$total_companies = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM companies WHERE student_id=$student_id"));
$offers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM companies WHERE student_id=$student_id AND status='Offer'"));
$readiness = $total_topics['total'] > 0 ? round(($completed_topics['total'] / $total_topics['total']) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JobDone - Profile</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand">JobDone</div>
        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="companies.php">Companies</a>
            <a href="preparation.php">Preparation</a>
            <a href="profile.php" class="active">Profile</a>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </nav>
    <div class="container">
        <div class="page-header">
            <h2>My Profile</h2>
            <p>Manage your placement profile</p>
        </div>

        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="profile-grid">
            <div class="profile-summary section-card">
                <div class="profile-avatar"><?php echo strtoupper(substr($student['full_name'], 0, 2)); ?></div>
                <h3><?php echo $student['full_name']; ?></h3>
                <p><?php echo $student['branch']; ?> — <?php echo $student['semester']; ?> Sem</p>
                <p><?php echo $student['college']; ?></p>
                <div class="profile-stats">
                    <div class="profile-stat">
                        <div class="stat-value"><?php echo $readiness; ?>%</div>
                        <div class="stat-label">Readiness</div>
                    </div>
                    <div class="profile-stat">
                        <div class="stat-value"><?php echo $total_companies['total']; ?></div>
                        <div class="stat-label">Applied</div>
                    </div>
                    <div class="profile-stat">
                        <div class="stat-value"><?php echo $offers['total']; ?></div>
                        <div class="stat-label">Offers</div>
                    </div>
                </div>
            </div>

            <div class="section-card">
                <h3>Edit Profile</h3>
                <form method="POST">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="full_name" value="<?php echo $student['full_name']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>College Name</label>
                        <input type="text" name="college" value="<?php echo $student['college']; ?>">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Branch</label>
                            <select name="branch">
                                <option value="CSE" <?php echo $student['branch']=='CSE'?'selected':''; ?>>CSE</option>
                                <option value="ISE" <?php echo $student['branch']=='ISE'?'selected':''; ?>>ISE</option>
                                <option value="ECE" <?php echo $student['branch']=='ECE'?'selected':''; ?>>ECE</option>
                                <option value="ME" <?php echo $student['branch']=='ME'?'selected':''; ?>>ME</option>
                                <option value="Civil" <?php echo $student['branch']=='Civil'?'selected':''; ?>>Civil</option>
                                <option value="Other" <?php echo $student['branch']=='Other'?'selected':''; ?>>Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Semester</label>
                            <select name="semester">
                                <option value="5th" <?php echo $student['semester']=='5th'?'selected':''; ?>>5th Sem</option>
                                <option value="6th" <?php echo $student['semester']=='6th'?'selected':''; ?>>6th Sem</option>
                                <option value="7th" <?php echo $student['semester']=='7th'?'selected':''; ?>>7th Sem</option>
                                <option value="8th" <?php echo $student['semester']=='8th'?'selected':''; ?>>8th Sem</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>CGPA</label>
                            <input type="number" name="cgpa" step="0.01" min="0" max="10" value="<?php echo $student['cgpa']; ?>">
                        </div>
                        <div class="form-group">
                            <label>Target Role</label>
                            <select name="target_role">
                                <option value="Software Developer" <?php echo $student['target_role']=='Software Developer'?'selected':''; ?>>Software Developer</option>
                                <option value="Data Analyst" <?php echo $student['target_role']=='Data Analyst'?'selected':''; ?>>Data Analyst</option>
                                <option value="Web Developer" <?php echo $student['target_role']=='Web Developer'?'selected':''; ?>>Web Developer</option>
                                <option value="Testing Engineer" <?php echo $student['target_role']=='Testing Engineer'?'selected':''; ?>>Testing Engineer</option>
                                <option value="System Engineer" <?php echo $student['target_role']=='System Engineer'?'selected':''; ?>>System Engineer</option>
                                <option value="Other" <?php echo $student['target_role']=='Other'?'selected':''; ?>>Other</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Profile</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>