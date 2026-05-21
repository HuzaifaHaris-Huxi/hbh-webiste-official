<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
check_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$member = null;

if ($id) {
    // Edit mode
    $page_title = "Edit Staff Member";
    $page_subtitle = "Modify team member details and social links";
    
    // Fetch staff details
    $stmt = $pdo->prepare("SELECT * FROM staff WHERE id = ?");
    $stmt->execute([$id]);
    $member = $stmt->fetch();
    
    if (!$member) {
        header("Location: staff.php");
        exit;
    }
} else {
    // Create mode
    $page_title = "Add New Staff";
    $page_subtitle = "Register a new team member";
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
        .social-input-group {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #fdfdfd;
            overflow: hidden;
            transition: 0.3s;
        }
        .social-input-group:focus-within {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(155, 129, 68, 0.1);
        }
        .social-addon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f1f2f6;
            color: var(--text);
            border-right: 1px solid var(--border);
        }
        .social-addon.facebook { color: #3b5998; }
        .social-addon.instagram { color: #e1306c; }
        .social-addon.linkedin { color: #0077b5; }
        
        .social-input-group input {
            flex: 1;
            border: none;
            outline: none;
            padding: 0 1rem;
            height: 45px;
            font-family: inherit;
            font-size: 0.9rem;
            background: transparent;
        }
        .image-preview-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            padding: 1.5rem;
            border: 2px dashed var(--border);
            border-radius: 12px;
            text-align: center;
            margin-top: 0.5rem;
        }
        .image-preview {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary);
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }
        .image-preview-placeholder {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: #f1f2f6;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray);
            font-size: 2.5rem;
            border: 2px dashed var(--border);
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Alert Notifications -->
    <?php if (isset($_GET['err'])): ?>
        <?php if ($_GET['err'] == 'name_missing'): ?>
            <div class="alert alert-error"><strong>Error:</strong> Full Name is required.</div>
        <?php elseif ($_GET['err'] == 'designation_missing'): ?>
            <div class="alert alert-error"><strong>Error:</strong> Designation is required.</div>
        <?php elseif ($_GET['err'] == 'invalid_image_type'): ?>
            <div class="alert alert-error"><strong>Error:</strong> Invalid photo file type. Allowed formats: JPG, JPEG, PNG, WEBP, GIF.</div>
        <?php elseif ($_GET['err'] == 'db_error'): ?>
            <div class="alert alert-error"><strong>Error:</strong> Failed to save staff details due to database issues.</div>
        <?php endif; ?>
    <?php endif; ?>

    <form action="actions/staff-actions.php" method="POST" enctype="multipart/form-data">
        <?php if ($id): ?>
            <input type="hidden" name="id" value="<?php echo $id; ?>">
        <?php endif; ?>

        <div class="layout-grid">
            <!-- Left Column: Content Fields -->
            <div>
                <div class="form-card">
                    <div class="form-card-title">Staff Member Details</div>
                    
                    <div class="form-group">
                        <label for="name">Full Name <span style="color:var(--danger)">*</span></label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="e.g. Sarah Johnson" value="<?php echo htmlspecialchars($member['name'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="designation">Designation / Title <span style="color:var(--danger)">*</span></label>
                        <input type="text" id="designation" name="designation" class="form-control" placeholder="e.g. Senior Investment Advisor" value="<?php echo htmlspecialchars($member['designation'] ?? ''); ?>" required>
                    </div>
                </div>

                <div class="form-card">
                    <div class="form-card-title">Social Media Profiles</div>
                    <p style="font-size: 0.85rem; color: var(--gray); margin-bottom: 1.5rem; margin-top: -1rem;">Provide absolute URLs to the staff member's social profiles (optional).</p>

                    <div class="form-group">
                        <label>Facebook Profile</label>
                        <div class="social-input-group">
                            <span class="social-addon facebook"><i class="fab fa-facebook-f"></i></span>
                            <input type="url" name="facebook" placeholder="https://facebook.com/username" value="<?php echo htmlspecialchars($member['facebook'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Instagram Profile</label>
                        <div class="social-input-group">
                            <span class="social-addon instagram"><i class="fab fa-instagram"></i></span>
                            <input type="url" name="instagram" placeholder="https://instagram.com/username" value="<?php echo htmlspecialchars($member['instagram'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label>LinkedIn Profile</label>
                        <div class="social-input-group">
                            <span class="social-addon linkedin"><i class="fab fa-linkedin-in"></i></span>
                            <input type="url" name="linkedin" placeholder="https://linkedin.com/in/username" value="<?php echo htmlspecialchars($member['linkedin'] ?? ''); ?>">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Image and Submit Actions -->
            <div>
                <div class="form-card">
                    <div class="form-card-title">Profile Photo</div>
                    
                    <div class="form-group">
                        <label>Photo Upload</label>
                        <input type="file" name="image" id="image-upload" class="form-control" accept="image/*" style="padding: 10px;">
                        <span style="font-size: 0.8rem; color: var(--gray); display: block; margin-top: 5px;">Recommended: 1:1 Aspect Ratio (Square)</span>
                    </div>

                    <div class="form-group">
                        <label>Preview</label>
                        <div class="image-preview-container">
                            <?php if (isset($member['image']) && !empty($member['image'])): ?>
                                <img src="uploads/<?php echo htmlspecialchars($member['image']); ?>" class="image-preview" id="preview-img" alt="Avatar Preview">
                                <label style="display: flex; align-items: center; gap: 8px; font-weight: normal; margin-top: 0.5rem; cursor: pointer;">
                                    <input type="checkbox" name="delete_image" value="1">
                                    <span>Remove current photo</span>
                                </label>
                            <?php else: ?>
                                <div class="image-preview-placeholder" id="preview-placeholder">
                                    <i class="far fa-user"></i>
                                </div>
                                <img src="" class="image-preview" id="preview-img" style="display: none;" alt="Avatar Preview">
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="form-card">
                    <div class="form-card-title">Save Profile</div>
                    <div style="display: flex; flex-direction: column; gap: 0.8rem;">
                        <button type="submit" class="btn btn-accent" style="justify-content: center; width: 100%;">
                            <i class="fas fa-save" style="margin-right: 8px;"></i> Save Staff Member
                        </button>
                        <a href="staff.php" class="btn btn-primary" style="background: #dfe6e9; color: var(--text); justify-content: center; text-decoration: none;">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </form>

    </div><!-- close main-content from header.php -->

    <script>
    // Live image preview client-side
    document.getElementById('image-upload').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewImg = document.getElementById('preview-img');
                const placeholder = document.getElementById('preview-placeholder');
                
                previewImg.src = e.target.result;
                previewImg.style.display = 'block';
                if (placeholder) {
                    placeholder.style.display = 'none';
                }
            }
            reader.readAsDataURL(file);
        }
    });
    </script>
</body>
</html>
