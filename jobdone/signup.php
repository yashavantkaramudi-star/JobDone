<?php
session_start();
require 'db.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $college = mysqli_real_escape_string($conn, $_POST['college']);
    $branch = mysqli_real_escape_string($conn, $_POST['branch']);
    $semester = mysqli_real_escape_string($conn, $_POST['semester']);
    $cgpa = mysqli_real_escape_string($conn, $_POST['cgpa']);
    $target_role = mysqli_real_escape_string($conn, $_POST['target_role']);

    $check = mysqli_query($conn, "SELECT * FROM students WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Email already registered";
    } else {
        $insert = "INSERT INTO students (full_name, email, password, college, branch, semester, cgpa, target_role) 
                   VALUES ('$full_name', '$email', '$password', '$college', '$branch', '$semester', '$cgpa', '$target_role')";
        if (mysqli_query($conn, $insert)) {
            $student_id = mysqli_insert_id($conn);
            $topics = mysqli_query($conn, "SELECT * FROM preparation WHERE student_id IS NULL");
            while ($topic = mysqli_fetch_assoc($topics)) {
                mysqli_query($conn, "INSERT INTO preparation (student_id, topic, category) VALUES ('$student_id', '{$topic['topic']}', '{$topic['category']}')");
            }
            $success = "Account created! Please login.";
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JobDone - Sign Up</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="auth-body">
    <div class="auth-container">
        <div class="auth-card" style="max-width:500px">
            <div class="brand">
                <h1>JobDone</h1>
                <p>Create Your Account</p>
            </div>
            <?php if($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?> <a href="index.php">Login here</a></div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="full_name" placeholder="Your full name" required>
                    </div>
                    <div class="form-group">
                        <label>College Email</label>
                        <input type="email" name="email" placeholder="yourname@college.edu" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Create password" required>
                    </div>
                    <div class="form-group">
                        <label>College Name</label>
                        <input type="text" name="college" placeholder="Your college name" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Branch</label>
                        <select name="branch" required>
                            <option value="">Select Branch</option>
                            <option value="CSE">CSE</option>
                            <option value="ISE">ISE</option>
                            <option value="ECE">ECE</option>
                            <option value="ME">ME</option>
                            <option value="Civil">Civil</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Semester</label>
                        <select name="semester" required>
                            <option value="">Select Semester</option>
                            <option value="5th">5th Sem</option>
                            <option value="6th">6th Sem</option>
                            <option value="7th">7th Sem</option>
                            <option value="8th">8th Sem</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>CGPA</label>
                        <input type="number" name="cgpa" step="0.01" min="0" max="10" placeholder="e.g. 8.5" required>
                    </div>
                    <div class="form-group">
                        <label>Target Role</label>
                        <select name="target_role" required>
                            <option value="">Select Role</option>
                            <option value="Software Developer">Software Developer</option>
                            <option value="Data Analyst">Data Analyst</option>
                            <option value="Web Developer">Web Developer</option>
                            <option value="Testing Engineer">Testing Engineer</option>
                            <option value="System Engineer">System Engineer</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-full">Create Account</button>
            </form>
            <p class="auth-link">Already have an account? <a href="index.php">Login</a></p>
        </div>
    </div>
</body>
</html>