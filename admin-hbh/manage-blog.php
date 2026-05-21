<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
check_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$blog = null;
$selected_categories = [];

if ($id) {
    // Edit mode
    $page_title = "Edit Blog Post";
    $page_subtitle = "Modify post details and publication parameters";
    
    // Fetch blog details
    $stmt = $pdo->prepare("SELECT * FROM blogs WHERE id = ?");
    $stmt->execute([$id]);
    $blog = $stmt->fetch();
    
    if (!$blog) {
        header("Location: blogs.php");
        exit;
    }
    
    // Fetch selected categories
    $stmt = $pdo->prepare("SELECT category_id FROM blog_category_map WHERE blog_id = ?");
    $stmt->execute([$id]);
    $selected_categories = $stmt->fetchAll(PDO::FETCH_COLUMN);
} else {
    // Create mode
    $page_title = "Add New Blog";
    $page_subtitle = "Create and configure a new blog article";
}

// Fetch all available categories
$categories = $pdo->query("SELECT * FROM blog_categories ORDER BY name ASC")->fetchAll();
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
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .categories-container {
            max-height: 180px;
            overflow-y: auto;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 0.8rem;
            background: #fafafa;
            margin-bottom: 1rem;
        }
        .category-item {
            margin-bottom: 0.6rem;
        }
        .category-item:last-child {
            margin-bottom: 0;
        }
        .category-item label {
            display: inline-flex;
            align-items: center;
            font-weight: 400;
            cursor: pointer;
            gap: 0.6rem;
            margin-bottom: 0;
            font-size: 0.9rem;
            width: 100%;
        }
        .category-item input[type="checkbox"] {
            cursor: pointer;
        }
        .category-ajax-form {
            display: flex;
            gap: 0.5rem;
            margin-top: 0.8rem;
        }
        .category-ajax-form input {
            padding: 0.5rem;
            font-size: 0.85rem;
        }
        .category-ajax-form button {
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
        }
        .img-preview-container {
            margin-top: 1rem;
            position: relative;
            display: inline-block;
        }
        .img-preview {
            max-width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid var(--border);
        }
        .delete-img-option {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.5rem;
            font-size: 0.85rem;
            color: var(--danger);
            cursor: pointer;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Alert Notifications -->
    <?php if (isset($_GET['err'])): ?>
        <?php if ($_GET['err'] == 'title_missing'): ?>
            <div class="alert alert-error"><strong>Error:</strong> Blog Title is a required field.</div>
        <?php elseif ($_GET['err'] == 'invalid_image_type'): ?>
            <div class="alert alert-error"><strong>Error:</strong> Invalid image format. Allowed formats: JPG, JPEG, PNG, WEBP, GIF.</div>
        <?php elseif ($_GET['err'] == 'db_error'): ?>
            <div class="alert alert-error"><strong>Error:</strong> Failed to save blog post details due to database issues.</div>
        <?php endif; ?>
    <?php endif; ?>

    <form action="actions/blog-actions.php" method="POST" enctype="multipart/form-data">
        <?php if ($id): ?>
            <input type="hidden" name="id" value="<?php echo $id; ?>">
        <?php endif; ?>

        <div class="layout-grid">
            <!-- Left Column: Content Fields -->
            <div>
                <div class="form-card">
                    <div class="form-card-title">Blog Content</div>
                    
                    <div class="form-group">
                        <label for="title">Blog Title <span style="color:var(--danger)">*</span></label>
                        <input type="text" id="title" name="title" class="form-control" placeholder="Enter post title" value="<?php echo htmlspecialchars($blog['title'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="slug">URL Slug (Auto-generated)</label>
                        <input type="text" id="slug" name="slug" class="form-control" placeholder="e.g. market-trends-2026" value="<?php echo htmlspecialchars($blog['slug'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="summary">Excerpt / Summary (Short plain text description)</label>
                        <textarea id="summary" name="summary" class="form-control" rows="3" placeholder="Enter a brief summary of the article..."><?php echo htmlspecialchars($blog['summary'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="content">Full Article Description</label>
                        <!-- TinyMCE will bind to this textarea -->
                        <textarea id="content" name="content" class="form-control" rows="15"><?php echo htmlspecialchars($blog['content'] ?? ''); ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Right Column: Settings & Sidebar Widgets -->
            <div>
                <!-- Publish Control Widget -->
                <div class="form-card">
                    <div class="form-card-title">Publish Options</div>

                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" class="form-control">
                            <option value="Published" <?php echo (isset($blog['status']) && $blog['status'] == 'Published') ? 'selected' : ''; ?>>Published</option>
                            <option value="Draft" <?php echo (isset($blog['status']) && $blog['status'] == 'Draft') ? 'selected' : ''; ?>>Draft</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="publish_date">Publish Date</label>
                        <?php 
                        $p_date = isset($blog['publish_date']) 
                            ? date('Y-m-d\TH:i', strtotime($blog['publish_date'])) 
                            : date('Y-m-d\TH:i'); 
                        ?>
                        <input type="datetime-local" id="publish_date" name="publish_date" class="form-control" value="<?php echo $p_date; ?>">
                    </div>

                    <div style="display: flex; gap: 0.5rem; margin-top: 1.5rem;">
                        <button type="submit" class="btn btn-accent" style="flex-grow: 1; justify-content: center;">
                            <i class="fas fa-save"></i> Save Post
                        </button>
                        <a href="blogs.php" class="btn btn-primary" style="background: #dfe6e9; color: var(--text);">Cancel</a>
                    </div>
                </div>

                <!-- Categories Widget -->
                <div class="form-card">
                    <div class="form-card-title">Blog Categories</div>
                    
                    <div class="categories-container" id="categories-container">
                        <?php if (empty($categories)): ?>
                            <div class="no-cats-msg" style="color:var(--gray); font-style:italic; font-size: 0.85rem; text-align: center; padding: 1rem 0;">No categories available.</div>
                        <?php else: ?>
                            <?php foreach ($categories as $cat): ?>
                                <div class="category-item">
                                    <label>
                                        <input type="checkbox" name="categories[]" value="<?php echo $cat['id']; ?>" <?php echo in_array($cat['id'], $selected_categories) ? 'checked' : ''; ?>>
                                        <span><?php echo htmlspecialchars($cat['name']); ?></span>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <!-- AJAX Inline Category Addition Form -->
                    <div style="border-top: 1px dashed var(--border); padding-top: 1rem;">
                        <label for="new-category-name" style="font-size: 0.85rem;">Quick Add Category</label>
                        <div class="category-ajax-form">
                            <input type="text" id="new-category-name" class="form-control" placeholder="New category name..." style="height: 35px;">
                            <button type="button" id="btn-add-category" class="btn btn-primary" style="height: 35px; padding: 0 1rem; border-radius: 8px;">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <div id="category-ajax-status" style="font-size: 0.8rem; margin-top: 0.4rem; min-height: 1rem; font-weight: 600;"></div>
                    </div>
                </div>

                <!-- Featured Image Widget -->
                <div class="form-card">
                    <div class="form-card-title">Featured Image</div>
                    
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="featured_image">Upload Image</label>
                        <input type="file" id="featured_image" name="featured_image" class="form-control" accept="image/*">
                        
                        <?php if (isset($blog['featured_image']) && !empty($blog['featured_image'])): ?>
                            <div class="img-preview-container">
                                <img src="uploads/<?php echo htmlspecialchars($blog['featured_image']); ?>" alt="Featured Preview" class="img-preview">
                                <label class="delete-img-option">
                                    <input type="checkbox" name="delete_image" value="1">
                                    <span>Remove current image</span>
                                </label>
                            </div>
                        <?php endif; ?>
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
            selector: '#content',
            height: 400,
            menubar: true,
            plugins: [
                'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                'insertdatetime', 'media', 'table', 'help', 'wordcount'
            ],
            toolbar: 'undo redo | blocks | ' +
            'bold italic backcolor | alignleft aligncenter ' +
            'alignright alignjustify | bullist numlist outdent indent | ' +
            'removeformat | help',
            content_style: 'body { font-family: Outfit, sans-serif; font-size: 14px; }',
            promotion: false
        });

        // Slug generation logic
        const titleInput = document.getElementById('title');
        const slugInput = document.getElementById('slug');
        let autoSlug = true;

        if (slugInput.value !== '') {
            autoSlug = false;
        }

        titleInput.addEventListener('input', function() {
            if (autoSlug) {
                slugInput.value = generateSlug(titleInput.value);
            }
        });

        slugInput.addEventListener('input', function() {
            autoSlug = (slugInput.value.trim() === '');
        });

        function generateSlug(text) {
            return text.toString().toLowerCase()
                .replace(/\s+/g, '-')           // Replace spaces with -
                .replace(/[^\w\-]+/g, '')       // Remove all non-word chars
                .replace(/\-\-+/g, '-')         // Replace multiple - with single -
                .replace(/^-+/, '')             // Trim - from start of text
                .replace(/-+$/, '');            // Trim - from end of text
        }

        // AJAX Quick Add Category logic
        document.getElementById('btn-add-category').addEventListener('click', function(e) {
            e.preventDefault();
            const catInput = document.getElementById('new-category-name');
            const catName = catInput.value.trim();
            const statusDiv = document.getElementById('category-ajax-status');
            
            if (catName === '') {
                statusDiv.style.color = 'var(--danger)';
                statusDiv.textContent = 'Please enter a category name.';
                return;
            }
            
            statusDiv.style.color = 'var(--gray)';
            statusDiv.textContent = 'Adding...';
            
            const formData = new FormData();
            formData.append('name', catName);
            
            fetch('actions/add-category-ajax.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    statusDiv.style.color = 'var(--success)';
                    statusDiv.textContent = 'Category added!';
                    catInput.value = '';
                    
                    const container = document.getElementById('categories-container');
                    
                    // Remove "No categories available" warning if it exists
                    const noCatsMsg = container.querySelector('.no-cats-msg');
                    if (noCatsMsg) {
                        noCatsMsg.remove();
                    }
                    
                    // Append new checkbox
                    const div = document.createElement('div');
                    div.className = 'category-item';
                    div.innerHTML = `
                        <label>
                            <input type="checkbox" name="categories[]" value="${data.id}" checked>
                            <span>${escapeHTML(data.name)}</span>
                        </label>
                    `;
                    container.appendChild(div);
                    
                    // Clear message after 2 seconds
                    setTimeout(() => { statusDiv.textContent = ''; }, 2000);
                } else {
                    statusDiv.style.color = 'var(--danger)';
                    statusDiv.textContent = data.message;
                }
            })
            .catch(error => {
                statusDiv.style.color = 'var(--danger)';
                statusDiv.textContent = 'Connection error.';
            });
        });

        // HTML escaping utility
        function escapeHTML(str) {
            return str.replace(/[&<>'"]/g, 
                tag => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    "'": '&#39;',
                    '"': '&quot;'
                }[tag] || tag)
            );
        }
    </script>
</body>
</html>
