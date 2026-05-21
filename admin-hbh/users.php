<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
check_login();

$page_title = "Manage Users";
$page_subtitle = "Add, edit, or remove administrative users";

// Handle Deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // Prevent self-deletion
    if ($id === (int)$_SESSION['admin_id']) {
        header("Location: users.php?err=self_delete");
        exit;
    }

    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: users.php?msg=deleted");
    exit;
}

// Fetch all users
$stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();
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
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="table-container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h2 style="font-size: 1.2rem; font-weight: 600;">System Admins (<?php echo count($users); ?>)</h2>
            <a href="manage-user.php" class="btn btn-primary"><i class="fas fa-user-plus"></i> Add New User</a>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <?php if ($_GET['msg'] == 'added'): ?>
                <div class="alert alert-success">User created successfully.</div>
            <?php elseif ($_GET['msg'] == 'updated'): ?>
                <div class="alert alert-success">User details updated successfully.</div>
            <?php elseif ($_GET['msg'] == 'deleted'): ?>
                <div class="alert alert-success">User deleted successfully.</div>
            <?php endif; ?>
        <?php endif; ?>

        <?php if (isset($_GET['err'])): ?>
            <?php if ($_GET['err'] == 'self_delete'): ?>
                <div class="alert alert-error"><strong>Error:</strong> You cannot delete your own logged-in account.</div>
            <?php endif; ?>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>Full Name</th>
                    <th>Username</th>
                    <th>Email Address</th>
                    <th>Created Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($user['full_name'] ?: 'N/A'); ?></strong>
                            <?php if ((int)$user['id'] === (int)$_SESSION['admin_id']): ?>
                                <span class="badge badge-gold" style="margin-left: 5px;">You</span>
                            <?php endif; ?>
                        </td>
                        <td><code><?php echo htmlspecialchars($user['username']); ?></code></td>
                        <td><?php echo htmlspecialchars($user['email'] ?: 'N/A'); ?></td>
                        <td><?php echo date('M d, Y H:i', strtotime($user['created_at'])); ?></td>
                        <td>
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="manage-user.php?id=<?php echo $user['id']; ?>" class="btn" style="padding: 0.5rem; background: #f1f2f6; color: var(--text);" title="Edit User">
                                    <i class="fas fa-user-edit"></i>
                                </a>
                                <?php if ((int)$user['id'] === (int)$_SESSION['admin_id']): ?>
                                    <button class="btn" style="padding: 0.5rem; background: #dfe6e9; color: #b2bec3; cursor: not-allowed;" title="Cannot delete yourself" disabled>
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                <?php else: ?>
                                    <a href="users.php?delete=<?php echo $user['id']; ?>" class="btn" style="padding: 0.5rem; background: #fff5f5; color: var(--danger);" onclick="return confirm('Are you sure you want to delete admin user \'<?php echo htmlspecialchars(addslashes($user['username'])); ?>\'? This action is irreversible.')" title="Delete User">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    </div> <!-- Close main-content from header.php -->
</body>
</html>
