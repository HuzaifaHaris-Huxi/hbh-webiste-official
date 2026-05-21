<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
check_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$faq = null;

if ($id) {
    // Edit mode
    $page_title = "Edit FAQ";
    $page_subtitle = "Modify frequently asked question, answer, and position details";
    
    // Fetch FAQ details
    $stmt = $pdo->prepare("SELECT * FROM faqs WHERE id = ?");
    $stmt->execute([$id]);
    $faq = $stmt->fetch();
    
    if (!$faq) {
        header("Location: faqs.php");
        exit;
    }
} else {
    // Create mode
    $page_title = "Add New FAQ";
    $page_subtitle = "Publish a new frequently asked question";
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
        .layout-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
            align-items: start;
        }
        @media (max-width: 1024px) {
            .layout-grid {
                grid-template-columns: 1fr;
            }
        }
        .form-card {
            background: var(--white);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.02);
            margin-bottom: 2rem;
        }
        .form-card-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid var(--border);
            padding-bottom: 0.8rem;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Alert Notifications -->
    <?php if (isset($_GET['err'])): ?>
        <?php if ($_GET['err'] == 'question_missing'): ?>
            <div class="alert alert-error"><strong>Error:</strong> Question field is required.</div>
        <?php elseif ($_GET['err'] == 'answer_missing'): ?>
            <div class="alert alert-error"><strong>Error:</strong> Answer field is required.</div>
        <?php elseif ($_GET['err'] == 'position_taken'): ?>
            <div class="alert alert-error"><strong>Error:</strong> Position is already taken<?php echo isset($_GET['taken_question']) ? ' by: "' . htmlspecialchars($_GET['taken_question']) . '"' : ''; ?>. If you want to claim this position, please check the box in the options below.</div>
        <?php elseif ($_GET['err'] == 'db_error'): ?>
            <div class="alert alert-error"><strong>Error:</strong> Failed to save FAQ details due to database issues.</div>
        <?php endif; ?>
    <?php endif; ?>

    <form action="actions/faq-actions.php" method="POST">
        <?php if ($id): ?>
            <input type="hidden" name="id" value="<?php echo $id; ?>">
        <?php endif; ?>

        <div class="layout-grid">
            <!-- Left Column: Content Fields -->
            <div>
                <div class="form-card">
                    <div class="form-card-title">FAQ Details</div>
                    
                    <div class="form-group">
                        <label for="question">Question <span style="color:var(--danger)">*</span></label>
                        <textarea id="question" name="question" class="form-control" rows="3" placeholder="e.g. Can non-residents buy property in Dubai?" required><?php echo htmlspecialchars($faq['question'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="answer">Answer <span style="color:var(--danger)">*</span></label>
                        <textarea id="answer" name="answer" class="form-control" rows="12"><?php echo htmlspecialchars($faq['answer'] ?? ''); ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Right Column: Publish settings -->
            <div>
                <div class="form-card">
                    <div class="form-card-title">Publish Options</div>

                    <div class="form-group">
                        <label for="position">Position (Sorting Order)</label>
                        <input type="number" id="position" name="position" class="form-control" placeholder="0" min="0" value="<?php echo htmlspecialchars($faq['position'] ?? '0'); ?>">
                        <small style="color: var(--gray); display: block; margin-top: 0.3rem;">Lower numbers appear first on the page.</small>
                        
                        <!-- Real-time Position collision warning -->
                        <div id="position-collision-warning" style="display: none; margin-top: 0.8rem; background: rgba(230, 126, 34, 0.1); border: 1px solid rgba(230, 126, 34, 0.2); padding: 0.8rem; border-radius: 8px; font-size: 0.85rem;">
                            <span style="color: #e67e22; font-weight: 600; display: block; margin-bottom: 0.5rem;">
                                <i class="fas fa-exclamation-triangle"></i> Position already taken!
                            </span>
                            <p style="margin: 0 0 0.5rem 0; color: #555; font-size: 0.8rem; line-height: 1.4;">
                                Currently used by: <strong id="collision-faq-title" style="color: #000;"></strong>
                            </p>
                            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; color: #2c3e50; font-weight: 600;">
                                <input type="checkbox" name="force_position" id="force_position" value="1">
                                Forcefully take this position?
                            </label>
                            <small style="color: #7f8c8d; display: block; margin-top: 0.3rem; font-weight: 400; line-height: 1.3;">
                                (Checking this moves the existing FAQ to the end automatically.)
                            </small>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" class="form-control">
                            <option value="Active" <?php echo (isset($faq['status']) && $faq['status'] == 'Active') ? 'selected' : ''; ?>>Active</option>
                            <option value="Inactive" <?php echo (isset($faq['status']) && $faq['status'] == 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>

                    <div style="display: flex; gap: 0.5rem; margin-top: 1.5rem;">
                        <button type="submit" class="btn btn-accent" style="flex-grow: 1; justify-content: center;">
                            <i class="fas fa-save"></i> Save FAQ
                        </button>
                        <a href="faqs.php" class="btn btn-primary" style="background: #dfe6e9; color: var(--text);">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </form>

    </div><!-- close main-content from header.php -->

    <!-- TinyMCE Script & Initializer -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.3/tinymce.min.js"></script>
    <script>
        // Initialize TinyMCE Rich Text Editor
        tinymce.init({
            selector: '#answer',
            height: 350,
            menubar: false,
            plugins: [
                'advlist', 'autolink', 'lists', 'link', 'charmap', 'preview',
                'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                'insertdatetime', 'table', 'help', 'wordcount'
            ],
            toolbar: 'undo redo | blocks | ' +
            'bold italic backcolor | alignleft aligncenter ' +
            'alignright alignjustify | bullist numlist outdent indent | ' +
            'removeformat | help',
            content_style: 'body { font-family: Outfit, sans-serif; font-size: 14px; }',
            promotion: false
        });

        // Real-time Position Collision Detection
        document.addEventListener('DOMContentLoaded', function() {
            const positionInput = document.getElementById('position');
            const collisionWarning = document.getElementById('position-collision-warning');
            const collisionFaqTitle = document.getElementById('collision-faq-title');
            const forceCheckbox = document.getElementById('force_position');
            const currentFaqId = <?php echo json_encode($id); ?>;

            function checkPositionCollision() {
                const positionVal = parseInt(positionInput.value);
                if (isNaN(positionVal) || positionVal <= 0) {
                    collisionWarning.style.display = 'none';
                    forceCheckbox.checked = false;
                    return;
                }

                let url = 'actions/check-position.php?position=' + positionVal;
                if (currentFaqId) {
                    url += '&id=' + currentFaqId;
                }

                fetch(url)
                    .then(response => response.json())
                    .then(data => {
                        if (data.taken) {
                            collisionFaqTitle.textContent = data.question;
                            collisionWarning.style.display = 'block';
                        } else {
                            collisionWarning.style.display = 'none';
                            // Do not uncheck if it was checked manually
                        }
                    })
                    .catch(err => {
                        console.error('Error checking position:', err);
                    });
            }

            positionInput.addEventListener('input', checkPositionCollision);
            positionInput.addEventListener('change', checkPositionCollision);
            
            // Initial check if value exists
            if (positionInput.value) {
                checkPositionCollision();
            }
        });
    </script>
</body>
</html>
