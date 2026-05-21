<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
check_login();

$id = $_GET['id'] ?? null;
$user = null;

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();
    if (!$user) {
        header("Location: users.php");
        exit;
    }
}

$page_title = $id ? "Edit User" : "Add New User";
$page_subtitle = $id ? "Update administrative credentials for " . htmlspecialchars($user['username']) : "Create a new administrator account";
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

    <div style="max-width: 600px; margin: 0 auto;">
        <form action="actions/user-actions.php" method="POST" class="card" id="userForm">
            <input type="hidden" name="id" value="<?php echo $id; ?>">

            <div style="margin-bottom: 2rem; border-bottom: 2px solid var(--bg); padding-bottom: 0.5rem; font-size: 0.95rem; color: var(--accent); text-transform: uppercase; letter-spacing: 1px; display: flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-user-cog"></i> Account details
            </div>

            <?php if (isset($_GET['err'])): ?>
                <?php if ($_GET['err'] == 'fields_missing'): ?>
                    <div class="alert alert-error">Please fill in all required fields.</div>
                <?php elseif ($_GET['err'] == 'passwords_mismatch'): ?>
                    <div class="alert alert-error">Passwords do not match. Please verify your entries.</div>
                <?php elseif ($_GET['err'] == 'username_taken'): ?>
                    <div class="alert alert-error"><strong>Error:</strong> The username is already taken by another account.</div>
                <?php elseif ($_GET['err'] == 'db_error'): ?>
                    <div class="alert alert-error">Failed to save user details. Please try again.</div>
                <?php endif; ?>
            <?php endif; ?>

            <div id="js-error" class="alert alert-error" style="display: none;"></div>

            <div class="form-group">
                <label for="full_name">Full Name *</label>
                <input type="text" id="full_name" name="full_name" class="form-control" required value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>" placeholder="e.g. Huzaifa Haris">
            </div>

            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" class="form-control" required value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" placeholder="e.g. example@domain.com">
            </div>

            <div class="form-group">
                <label for="username">Username *</label>
                <input type="text" id="username" name="username" class="form-control" required value="<?php echo htmlspecialchars($user['username'] ?? ''); ?>" placeholder="e.g. huzaifaharis">
            </div>

            <div class="form-group">
                <label for="password">Password <?php echo $id ? '(Leave blank to keep current)' : '*'; ?></label>
                <input type="password" id="password" name="password" class="form-control" <?php echo $id ? '' : 'required'; ?> placeholder="<?php echo $id ? 'Enter new password if changing' : 'Enter account password'; ?>">
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password <?php echo $id ? '(Leave blank to keep current)' : '*'; ?></label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" <?php echo $id ? '' : 'required'; ?> placeholder="<?php echo $id ? 'Re-type new password if changing' : 'Re-type account password'; ?>">
            </div>

            <div style="margin-top: 3rem; display: flex; gap: 1rem; border-top: 1px solid var(--bg); padding-top: 2rem;">
                <button type="submit" class="btn btn-primary" style="padding: 1rem 3rem;"><i class="fas fa-save"></i> Save Account</button>
                <a href="users.php" class="btn" style="background: #f1f2f6; padding: 1rem 2rem;">Cancel</a>
            </div>
        </form>
    </div>

    <script>
    document.getElementById('userForm').addEventListener('submit', function(e) {
        const pass = document.getElementById('password').value;
        const confirmPass = document.getElementById('confirm_password').value;
        const errorDiv = document.getElementById('js-error');
        
        errorDiv.style.display = 'none';
        
        if (pass !== confirmPass) {
            e.preventDefault();
            errorDiv.textContent = 'Passwords do not match. Please verify.';
            errorDiv.style.display = 'block';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });
    </script>
    </div> <!-- Close main-content from header.php -->
</body>
</html>
