<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
check_login();
$page_title = "Dashboard Overview";
$page_subtitle = "Here's what's happening with HBH Properties today.";

// Fetch some basic stats
$propCount = $pdo->query("SELECT COUNT(*) FROM properties")->fetchColumn();
$activeCount = $pdo->query("SELECT COUNT(*) FROM properties WHERE status = 'Active'")->fetchColumn();
$soldCount = $pdo->query("SELECT COUNT(*) FROM properties WHERE is_sold = 1")->fetchColumn();
$unreadEnquiries = $pdo->query("SELECT COUNT(*) FROM contacts WHERE is_read = 0")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | HBH Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin-style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">
        <div class="stat-card" style="background: var(--white); padding: 2rem; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.02); display: flex; align-items: center; gap: 1.5rem;">
            <div class="stat-icon" style="width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; background: rgba(52, 152, 219, 0.1); color: #3498db;">
                <i class="fas fa-building"></i>
            </div>
            <div class="stat-info">
                <h3 style="font-size: 0.9rem; color: var(--gray); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem;">Total Properties</h3>
                <p style="font-size: 1.8rem; font-weight: 600;"><?php echo $propCount; ?></p>
            </div>
        </div>
        <div class="stat-card" style="background: var(--white); padding: 2rem; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.02); display: flex; align-items: center; gap: 1.5rem;">
            <div class="stat-icon" style="width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; background: rgba(46, 204, 113, 0.1); color: #2ecc71;">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-info">
                <h3 style="font-size: 0.9rem; color: var(--gray); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem;">Active Listings</h3>
                <p style="font-size: 1.8rem; font-weight: 600;"><?php echo $activeCount; ?></p>
            </div>
        </div>
        <div class="stat-card" style="background: var(--white); padding: 2rem; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.02); display: flex; align-items: center; gap: 1.5rem;">
            <div class="stat-icon" style="width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; background: rgba(197, 160, 89, 0.1); color: var(--accent);">
                <i class="fas fa-key"></i>
            </div>
            <div class="stat-info">
                <h3 style="font-size: 0.9rem; color: var(--gray); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem;">Sold/Rented</h3>
                <p style="font-size: 1.8rem; font-weight: 600;"><?php echo $soldCount; ?></p>
            </div>
        </div>
        <div class="stat-card" style="background: var(--white); padding: 2rem; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.02); display: flex; align-items: center; gap: 1.5rem; cursor: pointer;" onclick="window.location.href='contacts';">
            <div class="stat-icon" style="width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; background: rgba(231, 76, 60, 0.1); color: #e74c3c;">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="stat-info">
                <h3 style="font-size: 0.9rem; color: var(--gray); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem;">Pending Enquiries</h3>
                <p style="font-size: 1.8rem; font-weight: 600;"><?php echo $unreadEnquiries; ?></p>
            </div>
        </div>
    </div>

    <div class="content-area" style="background: var(--white); padding: 2rem; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.02); min-height: 400px; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; color: #b2bec3;">
        <i class="fas fa-chart-line" style="font-size: 4rem; margin-bottom: 1.5rem;"></i>
        <h2 style="color: var(--text); margin-bottom: 1rem;">Property Management Ready</h2>
        <p style="max-width: 500px; margin-bottom: 2rem;">You can now manage your property listings, upload images, and control what appears on the homepage.</p>
        <a href="manage-property" class="btn btn-accent">Add Your First Property</a>
    </div>

    </div> <!-- Close main-content from header.php -->
</body>
</html>
