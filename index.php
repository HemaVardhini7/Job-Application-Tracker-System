<?php
include "jobDb.php";
$obj = new Job();

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'User';

// Dashboard counts
$total     = $obj->countByStatus($user_id);
$interview = $obj->countByStatus($user_id, 'Interview');
$offer     = $obj->countByStatus($user_id, 'Offer');
$rejected  = $obj->countByStatus($user_id, 'Rejected');

// Search & filter
$company = isset($_GET['company']) ? $_GET['company'] : '';
$status  = isset($_GET['status']) ? $_GET['status'] : '';

// Call search function
$jobs = $obj->searchJobs($user_id, $company, $status);

$statusBadge = [
    'Applied'   => 'badge-blue',
    'Interview' => 'badge-yellow',
    'Rejected'  => 'badge-red',
    'Offer'     => 'badge-green',
];
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Job Tracker</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet"/>
</head>
<body class="dashboard-body">

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="nav-inner">
            <span class="nav-logo">
                <span class="logo-dot"></span> Job Tracker
            </span>
            <div class="nav-links">
                <a href="index.php" class="nav-link active">Dashboard</a>
                <a href="add.php"   class="nav-link">+ Add Job</a>
                <div class="nav-user">
                    <span class="nav-username"><?php echo htmlspecialchars($user_name); ?></span>
                    <a href="logout.php" class="btn-logout">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="dash-main">

        <!-- HEADER -->
        <div class="dash-header">
            <div>
                <h1 class="dash-title">My Applications</h1>
                <p class="dash-sub">Welcome back, <strong><?php echo htmlspecialchars($user_name); ?></strong></p>
            </div>
            <a href="add.php" class="btn-primary">+ Add Application</a>
        </div>

        <!-- STAT CARDS -->
        <div class="stats-grid">
            <div class="stat-card stat-total">
                <div class="stat-icon">📋</div>
                <div class="stat-info">
                    <span class="stat-num"><?php echo $total; ?></span>
                    <span class="stat-label">Total Applied</span>
                </div>
            </div>
            <div class="stat-card stat-interview">
                <div class="stat-icon">🎯</div>
                <div class="stat-info">
                    <span class="stat-num"><?php echo $interview; ?></span>
                    <span class="stat-label">Interviews</span>
                </div>
            </div>
            <div class="stat-card stat-offer">
                <div class="stat-icon">✅</div>
                <div class="stat-info">
                    <span class="stat-num"><?php echo $offer; ?></span>
                    <span class="stat-label">Offers</span>
                </div>
            </div>
            <div class="stat-card stat-rejected">
                <div class="stat-icon">❌</div>
                <div class="stat-info">
                    <span class="stat-num"><?php echo $rejected; ?></span>
                    <span class="stat-label">Rejected</span>
                </div>
            </div>
        </div>

        <!-- SEARCH + FILTER -->
        <div class="filter-bar">
            <form method="GET" action="index.php" class="filter-form">
                <div class="search-wrap">
                    <svg class="search-icon" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.35-4.35"/></svg>
                    <input type="text" name="search"
                           placeholder="Search company, role, location..."
                           >
                </div>
                <select name="status_filter">
                    <option value="">All Status</option>
                    <option value="Applied" <?php if($status=='Applied') echo 'selected'; ?>>Applied</option>
                    <option value="Interview" <?php if($status=='Interview') echo 'selected'; ?>>Interview</option>
                    <option value="Selected" <?php if($status=='Selected') echo 'selected'; ?>>Selected</option>
                    <option value="Rejected" <?php if($status=='Rejected') echo 'selected'; ?>>Rejected</option>
                </select>
                <button class="btn-filter" type="submit">Filter</button>
                <a href="index.php" class="btn-clear-filter">Clear</a>
                
            </form>
        </div>

        <p class="results-count">
            
        </p>

        <!-- JOB CARDS -->
        <?php if (empty($jobs)): ?>
        <div class="empty-state">
            <div class="empty-icon">📭</div>
            <h3>No applications found</h3>
            <p>Start by adding your first job application.</p>
            <a href="add.php" class="btn-primary">Add Application</a>
        </div>
        <?php else: ?>
        <div class="jobs-grid">
            <?php foreach ($jobs as $job): ?>
            <div class="job-card">
                <div class="job-card-top">
                    <div class="company-avatar"><?php echo strtoupper(substr($job['company'], 0, 2)); ?></div>
                    <span class="badge <?php echo $statusBadge[$job['status']] ?? 'badge-blue'; ?>">
                        <?php echo htmlspecialchars($job['status']); ?>
                    </span>
                </div>
                <div class="job-info">
                    <h3><?php echo htmlspecialchars($job['company']); ?></h3>
                    <p class="job-role"><?php echo htmlspecialchars($job['role']); ?></p>
                    <div class="job-meta">
                        <?php if (!empty($job['location'])): ?>
                        <span class="meta-item">
                            📍 <?php echo htmlspecialchars($job['location']); ?>
                        </span>
                        <?php endif; ?>
                        <span class="meta-item">
                            📅 <?php echo date('M d, Y', strtotime($job['date_applied'])); ?>
                        </span>
                    </div>
                    
                </div>
                <div class="job-actions">
                    <a href="#" class="btn-edit">Edit</a>
                    <a href="#" class="btn-delete"
                       onclick="return confirm('Delete this application?')">Delete</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

    </main>

    <footer class="footer">
        <p>Job Tracker &copy; <?php echo date('Y'); ?></p>
    </footer>

</body>
</html>

