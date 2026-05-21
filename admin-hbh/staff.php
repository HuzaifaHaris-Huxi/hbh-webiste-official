<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
check_login();

$page_title = "Staff";
$page_subtitle = "Manage team members, roles, and social media links";

// Handle Deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    try {
        // Fetch staff member to delete photo file
        $stmt = $pdo->prepare("SELECT image FROM staff WHERE id = ?");
        $stmt->execute([$id]);
        $current_img = $stmt->fetchColumn();

        if ($current_img) {
            $img_path = 'uploads/' . $current_img;
            if (file_exists($img_path)) {
                unlink($img_path);
            }
        }

        $stmt = $pdo->prepare("DELETE FROM staff WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: staff.php?msg=deleted");
        exit;
    } catch (Exception $e) {
        header("Location: staff.php?err=db_error");
        exit;
    }
}

// Fetch all staff members
try {
    $stmt = $pdo->query("SELECT * FROM staff ORDER BY created_at DESC");
    $members = $stmt->fetchAll();
} catch (Exception $e) {
    $members = [];
    $error_msg = "Error fetching team members: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> | HBH Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin-style.css">
    <style>
        .staff-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--primary);
            background: #f1f2f6;
        }
        .social-indicator {
            display: inline-flex;
            gap: 0.5rem;
        }
        .social-icon-badge {
            width: 25px;
            height: 25px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            background: #f1f2f6;
            color: var(--gray);
            transition: 0.3s;
        }
        .social-icon-badge.active {
            background: var(--primary);
            color: #fff;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="table-container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h2 style="font-size: 1.2rem; font-weight: 600;">Team Members (<?php echo count($members); ?>)</h2>
            <a href="manage-staff.php" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Add New Staff</a>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <?php if ($_GET['msg'] == 'added'): ?>
                <div class="alert alert-success">Staff member added successfully.</div>
            <?php elseif ($_GET['msg'] == 'updated'): ?>
                <div class="alert alert-success">Staff member details updated successfully.</div>
            <?php elseif ($_GET['msg'] == 'deleted'): ?>
                <div class="alert alert-success">Staff member deleted successfully.</div>
            <?php endif; ?>
        <?php endif; ?>

        <?php if (isset($_GET['err'])): ?>
            <?php if ($_GET['err'] == 'db_error'): ?>
                <div class="alert alert-error"><strong>Error:</strong> Failed to complete operation due to database error.</div>
            <?php endif; ?>
        <?php endif; ?>

        <?php if (isset($error_msg)): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error_msg); ?></div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th style="width: 70px;">Photo</th>
                    <th>Name</th>
                    <th>Designation</th>
                    <th>Social Links</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($members)): ?>
                    <tr>
                        <td colspan="5" style="text-align: center; color: var(--gray); padding: 3rem 1rem;">
                            <i class="fas fa-user-tie" style="font-size: 2.5rem; margin-bottom: 1rem; display: block; opacity: 0.5;"></i>
                            No staff members found. Click "Add New Staff" to create one.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($members as $member): ?>
                        <tr>
                            <td>
                                <?php if (!empty($member['image'])): ?>
                                    <img src="uploads/<?php echo htmlspecialchars($member['image']); ?>" class="staff-avatar" alt="<?php echo htmlspecialchars($member['name']); ?>">
                                <?php else: ?>
                                    <img src="../assets/property1.png" class="staff-avatar" alt="Default Avatar">
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong style="font-size: 0.95rem;"><?php echo htmlspecialchars($member['name']); ?></strong>
                            </td>
                            <td>
                                <span style="font-size: 0.9rem; color: var(--text-muted);"><?php echo htmlspecialchars($member['designation']); ?></span>
                            </td>
                            <td>
                                <div class="social-indicator">
                                    <span class="social-icon-badge <?php echo !empty($member['facebook']) ? 'active' : ''; ?>" title="Facebook">
                                        <i class="fab fa-facebook-f"></i>
                                    </span>
                                    <span class="social-icon-badge <?php echo !empty($member['instagram']) ? 'active' : ''; ?>" title="Instagram">
                                        <i class="fab fa-instagram"></i>
                                    </span>
                                    <span class="social-icon-badge <?php echo !empty($member['linkedin']) ? 'active' : ''; ?>" title="LinkedIn">
                                        <i class="fab fa-linkedin-in"></i>
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div style="display: flex; gap: 0.5rem;">
                                    <a href="manage-staff.php?id=<?php echo $member['id']; ?>" class="btn" style="padding: 0.5rem; background: #f1f2f6; color: var(--text);" title="Edit Staff">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="staff.php?delete=<?php echo $member['id']; ?>" class="btn" style="padding: 0.5rem; background: #fff5f5; color: var(--danger);" onclick="return confirm('Are you sure you want to delete this staff member? This will permanently remove their profile and photo.')" title="Delete Staff">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    </div> <!-- Close main-content from header.php -->
</body>
</html>
