<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
check_login();

$page_title = "FAQs";
$page_subtitle = "Publish and manage Frequently Asked Questions";

// Handle Deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    try {
        $stmt = $pdo->prepare("DELETE FROM faqs WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: faqs.php?msg=deleted");
        exit;
    } catch (Exception $e) {
        header("Location: faqs.php?err=db_error");
        exit;
    }
}

// Fetch all FAQs
try {
    $stmt = $pdo->query("SELECT * FROM faqs ORDER BY position ASC, created_at DESC");
    $faqs = $stmt->fetchAll();
} catch (Exception $e) {
    $faqs = [];
    $error_msg = "Error fetching FAQs: " . $e->getMessage();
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
        .status-badge {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .status-active {
            background: rgba(46, 204, 113, 0.1);
            color: var(--success);
            border: 1px solid rgba(46, 204, 113, 0.2);
        }
        .status-inactive {
            background: rgba(99, 110, 114, 0.1);
            color: var(--gray);
            border: 1px solid rgba(99, 110, 114, 0.2);
        }
        .faq-question-text {
            display: block;
            max-width: 450px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="table-container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h2 style="font-size: 1.2rem; font-weight: 600;">All FAQs (<?php echo count($faqs); ?>)</h2>
            <a href="manage-faq.php" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Add New FAQ</a>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <?php if ($_GET['msg'] == 'added'): ?>
                <div class="alert alert-success">FAQ created successfully.</div>
            <?php elseif ($_GET['msg'] == 'updated'): ?>
                <div class="alert alert-success">FAQ details updated successfully.</div>
            <?php elseif ($_GET['msg'] == 'deleted'): ?>
                <div class="alert alert-success">FAQ deleted successfully.</div>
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
                    <th>Question</th>
                    <th style="width: 100px; text-align: center;">Position</th>
                    <th style="width: 120px;">Status</th>
                    <th style="width: 160px;">Date Created</th>
                    <th style="width: 120px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($faqs)): ?>
                    <tr>
                        <td colspan="5" style="text-align: center; color: var(--gray); padding: 3rem 1rem;">
                            <i class="fas fa-question-circle" style="font-size: 2rem; margin-bottom: 1rem; display: block; opacity: 0.5;"></i>
                            No FAQs found. Click "Add New FAQ" to create one.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($faqs as $faq): ?>
                        <tr>
                            <td>
                                <strong class="faq-question-text" title="<?php echo htmlspecialchars($faq['question']); ?>">
                                    <?php echo htmlspecialchars($faq['question']); ?>
                                </strong>
                            </td>
                            <td style="text-align: center;">
                                <span style="font-weight: 600; color: var(--accent);"><?php echo (int)$faq['position']; ?></span>
                            </td>
                            <td>
                                <?php if ($faq['status'] === 'Active'): ?>
                                    <span class="status-badge status-active">Active</span>
                                <?php else: ?>
                                    <span class="status-badge status-inactive">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('M d, Y H:i', strtotime($faq['created_at'])); ?></td>
                            <td>
                                <div style="display: flex; gap: 0.5rem;">
                                    <a href="manage-faq.php?id=<?php echo $faq['id']; ?>" class="btn" style="padding: 0.5rem; background: #f1f2f6; color: var(--text);" title="Edit FAQ">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="faqs.php?delete=<?php echo $faq['id']; ?>" class="btn" style="padding: 0.5rem; background: #fff5f5; color: var(--danger);" onclick="return confirm('Are you sure you want to delete this FAQ? This action cannot be undone.')" title="Delete FAQ">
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
