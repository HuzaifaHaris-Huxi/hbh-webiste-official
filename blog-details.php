<?php
/**
 * HBH Properties - Blog Detail Page
 */
require_once 'admin-hbh/includes/config.php';

$slug = $_GET['slug'] ?? null;
$blog = null;

if ($slug) {
    // Fetch blog post details
    $stmt = $pdo->prepare("
        SELECT b.*, u.full_name AS author_name 
        FROM blogs b 
        LEFT JOIN users u ON b.author_id = u.id 
        WHERE b.slug = ? AND b.status = 'Published' AND b.publish_date <= NOW()
    ");
    $stmt->execute([$slug]);
    $blog = $stmt->fetch();
}

if (!$blog) {
    header("Location: blogs");
    exit;
}

// Fetch categories for this blog
$stmt = $pdo->prepare("
    SELECT c.* 
    FROM blog_categories c
    JOIN blog_category_map m ON c.id = m.category_id
    WHERE m.blog_id = ?
");
$stmt->execute([$blog['id']]);
$blog_categories = $stmt->fetchAll();

$category_names = [];
$category_ids = [];
foreach ($blog_categories as $cat) {
    $category_names[] = htmlspecialchars($cat['name']);
    $category_ids[] = $cat['id'];
}
$display_categories = !empty($category_names) ? implode(', ', $category_names) : 'Uncategorized';

// Estimate read time
$word_count = str_word_count(strip_tags($blog['content']));
$read_time = ceil($word_count / 200);
if ($read_time < 1) $read_time = 1;

// Image path
$featured_image_path = 'assets/blog_hero.png';
if (!empty($blog['featured_image'])) {
    $featured_image_path = 'admin-hbh/uploads/' . htmlspecialchars($blog['featured_image']);
}

// Fetch related posts (same categories, or latest as fallback)
$related_blogs = [];
if (!empty($category_ids)) {
    $in_query = implode(',', array_map('intval', $category_ids));
    $stmt = $pdo->prepare("
        SELECT DISTINCT b.* 
        FROM blogs b
        JOIN blog_category_map m ON b.id = m.blog_id
        WHERE m.category_id IN ($in_query) 
          AND b.id != ? 
          AND b.status = 'Published' 
          AND b.publish_date <= NOW()
        ORDER BY b.publish_date DESC
        LIMIT 2
    ");
    $stmt->execute([$blog['id']]);
    $related_blogs = $stmt->fetchAll();
}

if (count($related_blogs) < 2) {
    $exclude_ids = array_merge([$blog['id']], array_column($related_blogs, 'id'));
    $placeholders = implode(',', array_fill(0, count($exclude_ids), '?'));
    $needed = (int)(2 - count($related_blogs));
    
    $stmt = $pdo->prepare("
        SELECT * 
        FROM blogs 
        WHERE id NOT IN ($placeholders) 
          AND status = 'Published' 
          AND publish_date <= NOW()
        ORDER BY publish_date DESC
        LIMIT $needed
    ");
    
    $stmt->execute($exclude_ids);
    $fallback_blogs = $stmt->fetchAll();
    $related_blogs = array_merge($related_blogs, $fallback_blogs);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="/hbh-website/Website/">
    <title><?php echo htmlspecialchars($blog['title']); ?> | HBH Insights</title>

    <!-- Meta Tags -->
    <meta name="description" content="<?php echo htmlspecialchars($blog['summary'] ?? ''); ?>">

    <!-- CSS Dependencies -->
    <link rel="stylesheet" href="css/main.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="css/property-detail.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        .blog-detail-hero {
            padding: 120px 0 60px;
            background: #fff;
        }

        .blog-header {
            max-width: 900px;
            margin: 0 auto;
            text-align: center;
        }

        .blog-category-tag {
            color: var(--primary);
            font-size: 0.85rem;
            font-weight: 800;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 20px;
            display: block;
        }

        .blog-title {
            font-size: 3.5rem;
            line-height: 1.1;
            color: var(--dark);
            margin-bottom: 30px;
            letter-spacing: -2px;
        }

        .blog-post-meta {
            display: flex;
            justify-content: center;
            gap: 30px;
            color: var(--gray-text);
            font-size: 0.95rem;
            margin-bottom: 50px;
        }

        .blog-post-meta span i {
            margin-right: 8px;
            color: var(--primary);
        }

        .blog-main-image {
            width: 100%;
            height: 700px;
            border-radius: 40px;
            overflow: hidden;
            margin-bottom: 80px;
        }

        .blog-main-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .blog-content-wrapper {
            max-width: 800px;
            margin: 0 auto;
            padding-bottom: 100px;
        }

        .blog-body-text {
            font-size: 1.2rem;
            line-height: 1.9;
            color: var(--dark);
        }

        .blog-body-text p {
            margin-bottom: 30px;
        }

        .blog-body-text h2 {
            font-size: 2.2rem;
            margin: 60px 0 25px;
            color: var(--dark);
        }

        .blog-quote {
            padding: 40px;
            background: var(--gray-light);
            border-left: 5px solid var(--primary);
            font-style: italic;
            font-size: 1.5rem;
            margin: 50px 0;
            border-radius: 0 20px 20px 0;
            color: var(--dark);
        }

        .blog-sidebar {
            position: sticky;
            top: 100px;
        }

        .share-article {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 30px 0;
            border-top: 1px solid #eee;
            border-bottom: 1px solid #eee;
            margin: 60px 0;
        }

        .share-links {
            display: flex;
            gap: 15px;
        }

        .share-links a {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: var(--gray-light);
            color: var(--dark);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.3s;
        }

        .share-links a:hover {
            background: var(--primary);
            color: white;
        }

        .related-posts {
            padding: 100px 0;
            background: #fcfcfc;
            border-top: 1px solid #f0f0f0;
        }

        .blog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 40px;
        }

        .blog-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            border: 1px solid #f0f0f0;
            transition: 0.4s;
        }

        .blog-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            border-color: var(--primary);
        }

        .blog-card-image {
            height: 220px;
            overflow: hidden;
        }

        .blog-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.6s;
        }

        .blog-card:hover .blog-card-image img {
            transform: scale(1.1);
        }

        .blog-card-content {
            padding: 30px;
        }

        .blog-card-content h3 {
            font-size: 1.3rem;
            margin-bottom: 15px;
            color: var(--dark);
            line-height: 1.4;
            font-weight: 700;
        }

        .blog-meta {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            font-size: 0.75rem;
            color: var(--primary);
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .read-more {
            color: var(--dark);
            text-decoration: none;
            font-weight: 800;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            position: relative;
            padding-bottom: 5px;
            transition: 0.3s;
        }

        .read-more::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 30px;
            height: 2px;
            background: var(--primary);
            transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .read-more:hover {
            color: var(--primary);
        }

        .read-more:hover::after {
            width: 100%;
        }

        .read-more i {
            font-size: 0.7rem;
            transition: 0.4s;
        }

        .read-more:hover i {
            transform: translateX(5px);
        }

        @media (max-width: 1024px) {
            .blog-title { font-size: 2.5rem; }
            .blog-main-image { height: 400px; }
            .blog-content-wrapper { padding: 0 20px; }
        }
    </style>
</head>

<body class="detail-page">

    <!-- Top Bar -->
    <div class="top-bar">
        <div class="address-info">
            <i class="fas fa-map-marker-alt"></i> Office No. M1-08-24, Crystal Tower, Business Bay, Dubai. UAE
            <span style="margin: 0 15px; opacity: 0.3;">|</span>
            <i class="fas fa-phone-alt"></i> +971 50 1366 070
        </div>
    </div>

    <header>
        <nav class="nav-container">
            <a href="index.php" class="logo">
                <img src="assets/logos.png" alt="HBH Logo">
            </a>
            
            <ul class="nav-links" id="navLinks">
                <li><a href="./">Home</a></li>
                <li class="dropdown">
                    <a href="javascript:void(0);">Buy <i class="fas fa-chevron-down" style="font-size: 0.7rem;"></i></a>
                    <div class="dropdown-content">
                        <a href="search?category=buy&type=apartment">Apartment</a>
                        <a href="search?category=buy&type=villas">Villas</a>
                        <a href="search?category=buy&type=townhouse">Town House</a>
                        <a href="search?category=buy&type=all">Properties In Dubai</a>
                    </div>
                </li>
                <li class="dropdown">
                    <a href="javascript:void(0);">Rent <i class="fas fa-chevron-down" style="font-size: 0.7rem;"></i></a>
                    <div class="dropdown-content">
                        <a href="search?category=rent&type=apartment">Apartment</a>
                        <a href="search?category=rent&type=villas">Villas</a>
                        <a href="search?category=rent&type=townhouse">Town House</a>
                        <a href="search?category=rent&type=all">Properties In Dubai</a>
                    </div>
                </li>
                <li class="dropdown">
                    <a href="javascript:void(0);">Project <i class="fas fa-chevron-down" style="font-size: 0.7rem;"></i></a>
                    <div class="dropdown-content">
                        <a href="search?category=off-plan">Off Plan Project in Dubai</a>
                    </div>
                </li>
                <li class="dropdown">
                    <a href="javascript:void(0);">About Us <i class="fas fa-chevron-down" style="font-size: 0.7rem;"></i></a>
                    <div class="dropdown-content">
                        <a href="about-hbh">About HBH</a>
                        <a href="meet-the-team">Meet the team</a>
                        <a href="join-us">Join Us</a>
                    </div>
                </li>
                <li><a href="blogs">Blogs</a></li>
                <li><a href="contact-us" class="contact-btn">Contact Us</a></li>
            </ul>

            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </nav>
    </header>

    <!-- Blog Detail Header -->
    <section class="blog-detail-hero">
        <div class="container">
            <div class="blog-header">
                <span class="blog-category-tag"><?php echo $display_categories; ?></span>
                <h1 class="blog-title"><?php echo htmlspecialchars($blog['title']); ?></h1>
                <div class="blog-post-meta">
                    <span><i class="far fa-calendar-alt"></i> <?php echo date('F d, Y', strtotime($blog['publish_date'])); ?></span>
                    <span><i class="far fa-user"></i> By <?php echo htmlspecialchars($blog['author_name'] ?? 'HBH Platinum Team'); ?></span>
                    <span><i class="far fa-clock"></i> <?php echo $read_time; ?> Min Read</span>
                </div>
            </div>
            
            <div class="blog-main-image">
                <img src="<?php echo $featured_image_path; ?>" alt="<?php echo htmlspecialchars($blog['title']); ?>">
            </div>

            <div class="blog-content-wrapper">
                <div class="blog-body-text">
                    <?php echo $blog['content']; ?>
                </div>

                <!-- Social Share -->
                <div class="share-article">
                    <span style="font-weight: 700; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px;">Share this article</span>
                    <div class="share-links">
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>&text=<?php echo urlencode($blog['title']); ?>" target="_blank"><i class="fab fa-twitter"></i></a>
                        <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>&title=<?php echo urlencode($blog['title']); ?>" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                        <a href="https://api.whatsapp.com/send?text=<?php echo urlencode($blog['title'] . ' - ' . 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" target="_blank"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>

                <a href="blogs" class="btn-elegant" style="background: transparent; color: var(--dark);">
                    <i class="fas fa-arrow-left" style="margin-right: 10px;"></i>
                    <span>Back to Blogs</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Related Posts -->
    <?php if (!empty($related_blogs)): ?>
    <section class="related-posts">
        <div class="container">
            <div class="section-intro" style="margin-bottom: 50px;">
                <span class="section-tag">READ NEXT</span>
                <h2>You Might Also Like</h2>
            </div>

            <div class="blog-grid" style="grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));">
                <?php foreach ($related_blogs as $rel): ?>
                    <?php 
                    $rel_image = 'assets/blog_hero.png';
                    if (!empty($rel['featured_image'])) {
                        $rel_image = 'admin-hbh/uploads/' . htmlspecialchars($rel['featured_image']);
                    }
                    $rel_date = date('F d, Y', strtotime($rel['publish_date']));
                    ?>
                    <!-- Blog Card -->
                    <div class="blog-card">
                        <div class="blog-card-image">
                            <img src="<?php echo $rel_image; ?>" alt="<?php echo htmlspecialchars($rel['title']); ?>">
                        </div>
                        <div class="blog-card-content">
                            <div class="blog-meta">
                                <span><?php echo $rel_date; ?></span>
                            </div>
                            <h3><?php echo htmlspecialchars($rel['title']); ?></h3>
                            <a href="blog-details/<?php echo htmlspecialchars($rel['slug']); ?>" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col footer-brand">
                    <img src="assets/logos.png" alt="HBH Logo" class="footer-logo">
                    <p class="footer-about">HBH Real Estate is Dubai's premier luxury property agency, specializing in bespoke residential and investment opportunities across the UAE's most prestigious locations.</p>
                    <div class="footer-social">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h4 class="footer-title">Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="about-hbh.php">About Us</a></li>
                        <li><a href="index.php#featured">Featured Properties</a></li>
                        <li><a href="index.php#faq">FAQs</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4 class="footer-title">Our Services</h4>
                    <ul class="footer-links">
                        <li><a href="#">Property Management</a></li>
                        <li><a href="#">Investment Advisory</a></li>
                        <li><a href="#">Off-plan Projects</a></li>
                        <li><a href="#">Golden Visa Assistance</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4 class="footer-title">Contact Us</h4>
                    <ul class="footer-contact">
                        <li><i class="fas fa-map-marker-alt"></i> <span>Business Bay, Dubai. UAE</span></li>
                        <li><i class="fas fa-phone-alt"></i> <span>+971 50 136 6070</span></li>
                        <li><i class="fas fa-envelope"></i> <span>info@hbhproperties.ae</span></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 HBH Real Estate. All Rights Reserved. <span class="divider">|</span> Designed for Excellence.</p>
            </div>
        </div>
    </footer>

    <!-- JS Dependencies -->
    <script src="js/app.js"></script>
</body>

</html>
