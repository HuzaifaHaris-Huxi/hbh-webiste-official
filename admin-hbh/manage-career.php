<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
check_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$job = null;

if ($id) {
    // Edit mode
    $page_title = "Edit Job Posting";
    $page_subtitle = "Modify career details and active status";
    
    // Fetch job details
    $stmt = $pdo->prepare("SELECT * FROM careers WHERE id = ?");
    $stmt->execute([$id]);
    $job = $stmt->fetch();
    
    if (!$job) {
        header("Location: careers.php");
        exit;
    }
} else {
    // Create mode
    $page_title = "Add New Job";
    $page_subtitle = "Publish a new job opening";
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
        <?php if ($_GET['err'] == 'title_missing'): ?>
            <div class="alert alert-error"><strong>Error:</strong> Job Title is required.</div>
        <?php elseif ($_GET['err'] == 'db_error'): ?>
            <div class="alert alert-error"><strong>Error:</strong> Failed to save job details due to database issues.</div>
        <?php endif; ?>
    <?php endif; ?>

    <form action="actions/career-actions.php" method="POST">
        <?php if ($id): ?>
            <input type="hidden" name="id" value="<?php echo $id; ?>">
        <?php endif; ?>

        <div class="layout-grid">
            <!-- Left Column: Content Fields -->
            <div>
                <div class="form-card">
                    <div class="form-card-title">Job Details</div>
                    
                    <div class="form-group">
                        <label for="title">Job Title <span style="color:var(--danger)">*</span></label>
                        <input type="text" id="title" name="title" class="form-control" placeholder="e.g. Senior Real Estate Agent" value="<?php echo htmlspecialchars($job['title'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="description">Job Description (Duties, requirements, qualifications)</label>
                        <textarea id="description" name="description" class="form-control" rows="15"><?php echo htmlspecialchars($job['description'] ?? ''); ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Right Column: Publish settings -->
            <div>
                <div class="form-card">
                    <div class="form-card-title">Publish Options</div>

                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" class="form-control">
                            <option value="Active" <?php echo (isset($job['status']) && $job['status'] == 'Active') ? 'selected' : ''; ?>>Active</option>
                            <option value="Inactive" <?php echo (isset($job['status']) && $job['status'] == 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>

                    <div style="display: flex; gap: 0.5rem; margin-top: 1.5rem;">
                        <button type="submit" class="btn btn-accent" style="flex-grow: 1; justify-content: center;">
                            <i class="fas fa-save"></i> Save Job
                        </button>
                        <a href="careers.php" class="btn btn-primary" style="background: #dfe6e9; color: var(--text);">Cancel</a>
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
            selector: '#description',
            height: 400,
            menubar: true,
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
    </script>
</body>
</html>
