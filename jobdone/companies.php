<?php
session_start();
require 'db.php';
if (!isset($_SESSION['student_id'])) { header("Location: index.php"); exit(); }

$student_id = $_SESSION['student_id'];
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['add_company'])) {
        $company_name = mysqli_real_escape_string($conn, $_POST['company_name']);
        $job_role = mysqli_real_escape_string($conn, $_POST['job_role']);
        $package = mysqli_real_escape_string($conn, $_POST['package']);
        $status = $_POST['status'];
        $applied_date = $_POST['applied_date'];
        $notes = mysqli_real_escape_string($conn, $_POST['notes']);
        mysqli_query($conn, "INSERT INTO companies (student_id, company_name, job_role, package, status, applied_date, notes) VALUES ('$student_id', '$company_name', '$job_role', '$package', '$status', '$applied_date', '$notes')");
        $success = "Company added successfully!";
    }
    if (isset($_POST['update_status'])) {
        $company_id = $_POST['company_id'];
        $new_status = $_POST['new_status'];
        mysqli_query($conn, "UPDATE companies SET status='$new_status' WHERE id=$company_id AND student_id=$student_id");
    }
    if (isset($_POST['delete_company'])) {
        $company_id = $_POST['company_id'];
        mysqli_query($conn, "DELETE FROM companies WHERE id=$company_id AND student_id=$student_id");
    }
}

$companies = mysqli_query($conn, "SELECT * FROM companies WHERE student_id=$student_id ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JobDone - Companies</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand">JobDone</div>
        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="companies.php" class="active">Companies</a>
            <a href="preparation.php">Preparation</a>
            <a href="profile.php">Profile</a>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </nav>
    <div class="container">
        <div class="page-header">
            <h2>Company Tracker</h2>
            <p>Track all your placement applications in one place</p>
        </div>

        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="section-card">
            <h3>Add New Company</h3>
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label>Company Name</label>
                        <input type="text" name="company_name" placeholder="e.g. TCS, Infosys" required>
                    </div>
                    <div class="form-group">
                        <label>Job Role</label>
                        <input type="text" name="job_role" placeholder="e.g. Software Developer">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Package (LPA)</label>
                        <input type="text" name="package" placeholder="e.g. 6 LPA">
                    </div>
                    <div class="form-group">
                        <label>Applied Date</label>
                        <input type="date" name="applied_date">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status">
                            <option value="Applied">Applied</option>
                            <option value="Shortlisted">Shortlisted</option>
                            <option value="Interview">Interview</option>
                            <option value="Offer">Offer</option>
                            <option value="Rejected">Rejected</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Notes</label>
                        <input type="text" name="notes" placeholder="Any notes about this company">
                    </div>
                </div>
                <button type="submit" name="add_company" class="btn btn-primary">Add Company</button>
            </form>
        </div>

        <div class="section-card">
            <div class="section-header">
                <h3>Your Applications</h3>
            </div>
            <?php if(mysqli_num_rows($companies) > 0): ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Company</th>
                        <th>Role</th>
                        <th>Package</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Update</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($company = mysqli_fetch_assoc($companies)): ?>
                    <tr>
                        <td><?php echo $company['company_name']; ?></td>
                        <td><?php echo $company['job_role']; ?></td>
                        <td><?php echo $company['package']; ?></td>
                        <td><?php echo $company['applied_date']; ?></td>
                        <td><span class="status-badge status-<?php echo strtolower($company['status']); ?>"><?php echo $company['status']; ?></span></td>
                        <td>
                            <form method="POST" style="display:flex;gap:6px">
                                <input type="hidden" name="company_id" value="<?php echo $company['id']; ?>">
                                <select name="new_status" style="font-size:12px;padding:4px">
                                    <option value="Applied">Applied</option>
                                    <option value="Shortlisted">Shortlisted</option>
                                    <option value="Interview">Interview</option>
                                    <option value="Offer">Offer</option>
                                    <option value="Rejected">Rejected</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-small">Update</button>
                            </form>
                        </td>
                        <td>
                            <form method="POST" onsubmit="return confirm('Delete this company?')">
                                <input type="hidden" name="company_id" value="<?php echo $company['id']; ?>">
                                <button type="submit" name="delete_company" class="btn btn-danger btn-small">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <p>No companies added yet. Start tracking your applications!</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>