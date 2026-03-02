<?php
include "jobDb.php";
$obj = new Job();
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$errors  = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $company      = trim($_POST['company']      ?? '');
    $role         = trim($_POST['role']         ?? '');
    $location     = trim($_POST['location']     ?? '');
    $date_applied = $_POST['date_applied']      ?? '';
    $status       = $_POST['status']            ?? 'Applied';
    $notes        = trim($_POST['notes']        ?? '');

    if (empty($company))      $errors[] = "Company name is required.";
    if (empty($role))         $errors[] = "Role is required.";
    if (empty($date_applied)) $errors[] = "Date applied is required.";

    $allowed = ['Applied','Interview','Rejected','Offer'];
    if (!in_array($status, $allowed)) $status = 'Applied';

    if (empty($errors)) {
        $ins = $obj->insertJob($user_id, $company, $role, $location, $date_applied, $status, $notes);
        if ($ins) {
            header("Location: index.php");
            exit();
        } else {
            $errors[] = "Something went wrong. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Application — Job Tracker</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet"/>
</head>
<body class="dashboard-body">

    <nav class="navbar">
        <div class="nav-inner">
            <span class="nav-logo"><span class="logo-dot"></span> Job Tracker</span>
            <div class="nav-links">
                <a href="index.php" class="nav-link">Dashboard</a>
                <a href="add.php"   class="nav-link active">+ Add Job</a>
                <div class="nav-user">
                    <span class="nav-username"><?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?></span>
                    <a href="logout.php" class="btn-logout">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="dash-main">
        <div class="form-page-header">
            <a href="index.php" class="back-link">← Back to Dashboard</a>
            <h1 class="dash-title">Add New Application</h1>
            <p class="dash-sub">Track a new job opportunity.</p>
        </div>

        <div class="form-card">

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <?php foreach ($errors as $e): ?>
                        <p><?php echo htmlspecialchars($e); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="add.php" method="post">
                <div class="form-grid">
                    <div class="field">
                        <label for="company">Company Name *</label>
                        <input type="text" id="company" name="company"
                               placeholder="e.g. Google"
                               value="<?php echo htmlspecialchars($_POST['company'] ?? ''); ?>" required>
                    </div>
                    <div class="field">
                        <label for="role">Role / Position *</label>
                        <input type="text" id="role" name="role"
                               placeholder="e.g. Frontend Developer"
                               value="<?php echo htmlspecialchars($_POST['role'] ?? ''); ?>" required>
                    </div>
                    <div class="field">
                        <label for="location">Location</label>
                        <input type="text" id="location" name="location"
                               placeholder="e.g. Mumbai, India"
                               value="<?php echo htmlspecialchars($_POST['location'] ?? ''); ?>">
                    </div>
                    <div class="field">
                        <label for="date_applied">Date Applied *</label>
                        <input type="date" id="date_applied" name="date_applied"
                               value="<?php echo htmlspecialchars($_POST['date_applied'] ?? date('Y-m-d')); ?>" required>
                    </div>
                    <div class="field">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <?php foreach (['Applied','Interview','Rejected','Offer'] as $s): ?>
                                <option value="<?php echo $s; ?>" <?php echo ($_POST['status'] ?? 'Applied') === $s ? 'selected' : ''; ?>><?php echo $s; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-actions">
                    <a href="index.php" class="clear btn-ghost-form">Cancel</a>
                    <button type="submit" class="register">Save Application</button>
                </div>
            </form>
        </div>
    </main>

    <footer class="footer">
        <p>Job Tracker &copy; <?php echo date('Y'); ?></p>
    </footer>
</body>
</html>