<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
check_login();

$page_title = "Contact Enquiries";
$page_subtitle = "View and manage contact form submissions from website visitors";

// Handle Deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    try {
        $stmt = $pdo->prepare("DELETE FROM contacts WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: contacts.php?msg=deleted");
        exit;
    } catch (Exception $e) {
        header("Location: contacts.php?err=db_error");
        exit;
    }
}

// Fetch all contact enquiries
try {
    $stmt = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC");
    $contacts = $stmt->fetchAll();
} catch (Exception $e) {
    $contacts = [];
    $error_msg = "Error fetching contact enquiries: " . $e->getMessage();
}

// Fetch detailed view if requested
$view_msg = null;
if (isset($_GET['view'])) {
    $view_id = (int)$_GET['view'];
    try {
        $stmt = $pdo->prepare("SELECT * FROM contacts WHERE id = ?");
        $stmt->execute([$view_id]);
        $view_msg = $stmt->fetch();
        
        // Mark as read if it was unread
        if ($view_msg && $view_msg['is_read'] == 0) {
            $update_stmt = $pdo->prepare("UPDATE contacts SET is_read = 1 WHERE id = ?");
            $update_stmt->execute([$view_id]);
            
            // Increment/decrement counts or redirect to prevent resubmission of update
            // Actually, we can just let it stay on the view page
        }
    } catch (Exception $e) {
        // Fail silently
    }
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
        
        /* Modal Styles */
        .modal-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(5px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }
        .modal-content {
            background: white;
            width: 90%;
            max-width: 600px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            animation: modalFadeIn 0.3s ease;
        }
        @keyframes modalFadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .modal-header {
            background: var(--dark, #26272a);
            color: white;
            padding: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .modal-header h3 {
            margin: 0;
            font-size: 1.2rem;
            font-weight: 600;
            color: white;
        }
        .modal-close {
            color: white;
            font-size: 1.8rem;
            text-decoration: none;
            line-height: 1;
            opacity: 0.8;
            transition: opacity 0.2s;
        }
        .modal-close:hover {
            opacity: 1;
        }
        .modal-body {
            padding: 1.5rem;
            max-height: 70vh;
            overflow-y: auto;
        }
        .detail-row {
            display: flex;
            padding: 0.8rem 0;
            border-bottom: 1px solid var(--border, #f1f2f6);
            font-size: 0.95rem;
        }
        .detail-label {
            width: 130px;
            font-weight: 600;
            color: var(--gray, #747d8c);
            flex-shrink: 0;
        }
        .detail-val {
            color: var(--text, #2c272a);
        }
        .detail-val a {
            color: var(--accent, #c5a059);
            text-decoration: none;
        }
        .detail-val a:hover {
            text-decoration: underline;
        }
        .detail-message-body {
            width: 100%;
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            padding: 1rem;
            border-radius: 8px;
            color: #2c272a;
            line-height: 1.6;
            white-space: pre-line;
            margin-top: 0.5rem;
        }
        .modal-footer {
            padding: 1rem 1.5rem;
            background: #f8f9fa;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid var(--border, #f1f2f6);
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="table-container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h2 style="font-size: 1.2rem; font-weight: 600;">Submitted Enquiries (<?php echo count($contacts); ?>)</h2>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <?php if ($_GET['msg'] == 'deleted'): ?>
                <div class="alert alert-success">Enquiry deleted successfully.</div>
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
                    <th>Sender Name</th>
                    <th>Email & Phone</th>
                    <th>Inquiry Type</th>
                    <th>Subject</th>
                    <th>Date Received</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($contacts)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center; color: var(--gray); padding: 3rem 1rem;">
                            <i class="fas fa-envelope-open" style="font-size: 2rem; margin-bottom: 1rem; display: block; opacity: 0.5;"></i>
                            No contact enquiries found.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($contacts as $contact): ?>
                        <tr style="<?php echo $contact['is_read'] == 0 ? 'background-color: rgba(197, 160, 89, 0.03);' : ''; ?>">
                            <td>
                                <?php if ($contact['is_read'] == 0): ?>
                                    <span class="badge badge-gold" style="font-size: 0.65rem; padding: 2px 6px; margin-right: 5px; vertical-align: middle;">NEW</span>
                                <?php endif; ?>
                                <strong style="vertical-align: middle;"><?php echo htmlspecialchars($contact['name']); ?></strong>
                            </td>
                            <td>
                                <div style="font-size: 0.85rem; color: var(--gray);"><?php echo htmlspecialchars($contact['email']); ?></div>
                                <div style="font-size: 0.85rem; color: var(--gray);"><?php echo htmlspecialchars($contact['phone']); ?></div>
                            </td>
                            <td style="text-transform: capitalize;">
                                <?php
                                $type = $contact['inquiry_type'];
                                $bg = 'rgba(116, 125, 140, 0.1)';
                                $color = 'var(--gray)';
                                if ($type == 'buy') {
                                    $bg = 'rgba(46, 204, 113, 0.1)';
                                    $color = 'var(--success)';
                                } elseif ($type == 'rent') {
                                    $bg = 'rgba(52, 152, 219, 0.1)';
                                    $color = '#3498db';
                                } elseif ($type == 'sell') {
                                    $bg = 'rgba(155, 89, 182, 0.1)';
                                    $color = '#9b59b6';
                                } elseif ($type == 'investment') {
                                    $bg = 'rgba(197, 160, 89, 0.1)';
                                    $color = 'var(--accent)';
                                } elseif ($type == 'property') {
                                    $bg = 'rgba(230, 126, 34, 0.1)';
                                    $color = '#e67e22';
                                }
                                ?>
                                <span class="badge" style="background: <?php echo $bg; ?>; color: <?php echo $color; ?>; padding: 0.3rem 0.6rem; font-size: 0.75rem; font-weight: 600; border-radius: 20px;"><?php echo htmlspecialchars($type); ?></span>
                            </td>
                            <td>
                                <span style="font-size: 0.9rem;"><?php echo htmlspecialchars($contact['subject'] ? $contact['subject'] : 'N/A'); ?></span>
                            </td>
                            <td><?php echo date('M d, Y H:i', strtotime($contact['created_at'])); ?></td>
                            <td>
                                <?php if ($contact['is_read'] == 1): ?>
                                    <span class="status-badge status-inactive">Read</span>
                                <?php else: ?>
                                    <span class="status-badge status-active" style="background: rgba(197, 160, 89, 0.15); color: var(--accent); border-color: rgba(197, 160, 89, 0.3);">Unread</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="display: flex; gap: 0.5rem;">
                                    <a href="contacts.php?view=<?php echo $contact['id']; ?>" class="btn" style="padding: 0.5rem; background: #ecf0f1; color: #2c3e50;" title="View Enquiry Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="contacts.php?delete=<?php echo $contact['id']; ?>" class="btn" style="padding: 0.5rem; background: #fff5f5; color: var(--danger);" onclick="return confirm('Are you sure you want to delete this enquiry? This action cannot be undone.')" title="Delete Enquiry">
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

    <!-- Modal view detailed message -->
    <?php if ($view_msg): ?>
        <div class="modal-backdrop" id="viewModal" onclick="if(event.target === this) window.location.href='contacts.php';">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Enquiry Details</h3>
                    <a href="contacts.php" class="modal-close">&times;</a>
                </div>
                <div class="modal-body">
                    <div class="detail-row">
                        <span class="detail-label">Name</span>
                        <span class="detail-val" style="font-weight: 600;"><?php echo htmlspecialchars($view_msg['name']); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Email</span>
                        <span class="detail-val"><a href="mailto:<?php echo htmlspecialchars($view_msg['email']); ?>"><?php echo htmlspecialchars($view_msg['email']); ?></a></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Phone</span>
                        <span class="detail-val"><a href="tel:<?php echo htmlspecialchars($view_msg['phone']); ?>"><?php echo htmlspecialchars($view_msg['phone']); ?></a></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Inquiry Type</span>
                        <span class="detail-val" style="text-transform: capitalize; font-weight: 600;"><?php echo htmlspecialchars($view_msg['inquiry_type']); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Subject</span>
                        <span class="detail-val" style="font-weight: 600;"><?php echo htmlspecialchars($view_msg['subject'] ? $view_msg['subject'] : 'N/A'); ?></span>
                    </div>
                    <div class="detail-row" style="flex-direction: column; align-items: flex-start; border-bottom: none;">
                        <span class="detail-label" style="margin-bottom: 0.5rem;">Message</span>
                        <div class="detail-message-body"><?php echo nl2br(htmlspecialchars($view_msg['message'])); ?></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="contacts.php?delete=<?php echo $view_msg['id']; ?>" class="btn" style="padding: 0.6rem 1.2rem; background: #fff5f5; color: var(--danger); font-weight: 600; text-decoration: none; border-radius: 8px; border: 1px solid rgba(231, 76, 60, 0.2);" onclick="return confirm('Are you sure you want to delete this enquiry?')"><i class="fas fa-trash-alt"></i> Delete Enquiry</a>
                    <a href="contacts.php" class="btn" style="padding: 0.6rem 1.2rem; background: #e4e7eb; color: #2c272a; font-weight: 600; text-decoration: none; border-radius: 8px; border: 1px solid #dcdde1;">Close</a>
                </div>
            </div>
        </div>
    <?php endif; ?>

    </div> <!-- Close main-content from header.php -->
</body>
</html>
