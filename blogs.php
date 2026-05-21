<?php
/**
 * HBH Properties - Blogs Page
 */
require_once 'admin-hbh/includes/config.php';

// Fetch all categories
$categories = $pdo->query("SELECT * FROM blog_categories ORDER BY name ASC")->fetchAll();

// Fetch published blogs with their category info
$query = "
    SELECT b.*, 
           GROUP_CONCAT(c.name SEPARATOR ', ') AS category_names,
           GROUP_CONCAT(c.slug SEPARATOR ',') AS category_slugs
    FROM blogs b
    LEFT JOIN blog_category_map m ON b.id = m.blog_id
    LEFT JOIN blog_categories c ON m.category_id = c.id
    WHERE b.status = 'Published' AND b.publish_date <= NOW()
    GROUP BY b.id
    ORDER BY b.publish_date DESC
";
$blogs = $pdo->query($query)->fetchAll();

// Separate featured blog and grid blogs
$featured_blog = null;
$grid_blogs = [];

if (!empty($blogs)) {
    $featured_blog = $blogs[0];
    $grid_blogs = array_slice($blogs, 1);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insights & News | HBH Properties Dubai</title>

    <!-- Meta Tags -->
    <meta name="description" content="Stay updated with the latest Dubai real estate market trends, luxury lifestyle insights, and investment guides from HBH Properties.">

    <base href="/hbh-website/Website/">

    <!-- CSS Dependencies -->
    <link rel="stylesheet" href="css/main.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="css/property-detail.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        .blog-hero {
            height: 40vh;
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('assets/blog_hero.png') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }

        .blog-section {
            padding: 80px 0;
            background: #fff;
        }

        .featured-blog {
            margin-bottom: 80px;
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 50px;
            align-items: center;
            background: var(--gray-light);
            border-radius: 40px;
            overflow: hidden;
            padding-right: 50px;
        }

        .featured-image {
            height: 500px;
            overflow: hidden;
        }

        .featured-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.6s;
        }

        .featured-blog:hover .featured-image img {
            transform: scale(1.05);
        }

        .blog-meta {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            font-size: 0.85rem;
            color: var(--primary);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .blog-meta span i {
            margin-right: 8px;
        }

        .featured-content h2 {
            font-size: 2.8rem;
            margin-bottom: 25px;
            line-height: 1.2;
            color: var(--dark);
        }

        .featured-content p {
            font-size: 1.1rem;
            line-height: 1.8;
            color: var(--gray-text);
            margin-bottom: 30px;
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
            height: 250px;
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
            font-size: 1.4rem;
            margin-bottom: 15px;
            color: var(--dark);
            line-height: 1.4;
        }

        .blog-card-content p {
            font-size: 0.95rem;
            color: var(--gray-text);
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .btn-elegant {
            display: inline-flex;
            align-items: center;
            gap: 15px;
            padding: 16px 45px;
            background: var(--dark);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid var(--dark);
        }

        .btn-elegant:hover {
            background: transparent;
            color: var(--dark);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .btn-elegant i {
            transition: 0.4s;
            font-size: 0.8rem;
        }

        .btn-elegant:hover i {
            transform: translateX(8px);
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

        .blog-filters {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 60px;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 10px 25px;
            border-radius: 50px;
            background: var(--gray-light);
            color: var(--dark);
            border: none;
            font-weight: 700;
            font-size: 0.85rem;
            cursor: pointer;
            transition: 0.3s;
        }

        .filter-btn.active, .filter-btn:hover {
            background: var(--primary);
            color: white;
        }

        @media (max-width: 1024px) {
            .featured-blog { grid-template-columns: 1fr; padding: 0; }
            .featured-content { padding: 40px 30px; }
            .featured-image { height: 350px; }
            .featured-content h2 { font-size: 2rem; }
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
            <a href="./" class="logo">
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
                <li><a href="blogs" class="active">Blogs</a></li>
                <li><a href="contact-us" class="contact-btn">Contact Us</a></li>
            </ul>

            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </nav>
    </header>

    <!-- Blog Hero -->
    <section class="blog-hero">
        <div class="container">
            <span class="section-tag" style="color: var(--primary);">HBH INSIGHTS</span>
            <h1 class="about-hero-title">Knowledge is Luxury</h1>
            <p class="section-subtitle" style="color: rgba(255,255,255,0.7); margin: 0 auto;">Expert perspectives on Dubai's dynamic property landscape.</p>
        </div>
    </section>

    <!-- Blog Content -->
    <section class="blog-section">
        <div class="container">
            
            <?php if ($featured_blog): ?>
                <?php 
                $featured_image_path = 'assets/blog_hero.png';
                if (!empty($featured_blog['featured_image'])) {
                    $featured_image_path = 'admin-hbh/uploads/' . htmlspecialchars($featured_blog['featured_image']);
                }
                $featured_date = date('F d, Y', strtotime($featured_blog['publish_date']));
                $featured_cats = !empty($featured_blog['category_names']) ? htmlspecialchars($featured_blog['category_names']) : 'Uncategorized';
                $featured_slugs = !empty($featured_blog['category_slugs']) ? htmlspecialchars($featured_blog['category_slugs']) : '';
                ?>
                <!-- Featured Blog -->
                <div class="featured-blog" data-categories="<?php echo $featured_slugs; ?>">
                    <div class="featured-image">
                        <img src="<?php echo $featured_image_path; ?>" alt="<?php echo htmlspecialchars($featured_blog['title']); ?>">
                    </div>
                    <div class="featured-content">
                        <div class="blog-meta">
                            <span><i class="far fa-calendar-alt"></i> <?php echo $featured_date; ?></span>
                            <span><i class="far fa-folder"></i> <?php echo $featured_cats; ?></span>
                        </div>
                        <h2><?php echo htmlspecialchars($featured_blog['title']); ?></h2>
                        <p><?php echo htmlspecialchars($featured_blog['summary'] ?? ''); ?></p>
                        <a href="blog-details/<?php echo htmlspecialchars($featured_blog['slug']); ?>" class="btn-elegant">
                            <span>Read Full Article</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Categories -->
            <div class="blog-filters">
                <button class="filter-btn active" data-filter="all">All Posts</button>
                <?php foreach ($categories as $cat): ?>
                    <button class="filter-btn" data-filter="<?php echo htmlspecialchars($cat['slug']); ?>">
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <!-- Blog Grid -->
            <div class="blog-grid">
                <?php if (empty($grid_blogs) && !$featured_blog): ?>
                    <div style="grid-column: 1 / -1; text-align: center; padding: 40px 0; color: var(--gray-text);">
                        <i class="far fa-newspaper" style="font-size: 3rem; margin-bottom: 15px; color: var(--primary);"></i>
                        <p style="font-size: 1.2rem;">No blogs published yet. Check back soon!</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($grid_blogs as $post): ?>
                        <?php 
                        $image_path = 'assets/blog_hero.png';
                        if (!empty($post['featured_image'])) {
                            $image_path = 'admin-hbh/uploads/' . htmlspecialchars($post['featured_image']);
                        }
                        $post_date = date('F d, Y', strtotime($post['publish_date']));
                        $post_cats = !empty($post['category_names']) ? htmlspecialchars($post['category_names']) : 'Uncategorized';
                        $post_slugs = !empty($post['category_slugs']) ? htmlspecialchars($post['category_slugs']) : '';
                        ?>
                        <!-- Blog Card -->
                        <div class="blog-card" data-categories="<?php echo $post_slugs; ?>">
                            <div class="blog-card-image">
                                <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($post['title']); ?>">
                            </div>
                            <div class="blog-card-content">
                                <div class="blog-meta">
                                    <span><i class="far fa-calendar-alt"></i> <?php echo $post_date; ?></span>
                                    <span><i class="far fa-folder"></i> <?php echo $post_cats; ?></span>
                                </div>
                                <h3><?php echo htmlspecialchars($post['title']); ?></h3>
                                <p><?php echo htmlspecialchars($post['summary'] ?? ''); ?></p>
                                <a href="blog-details/<?php echo htmlspecialchars($post['slug']); ?>" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="cta-section" style="background: var(--dark);">
        <div class="container">
            <div class="cta-content" style="max-width: 600px; margin: 0 auto;">
                <h2 class="cta-title">Subscribe to <span class="gold-text">HBH Insights</span></h2>
                <p class="cta-subtitle">Receive exclusive market reports and off-plan opportunities directly in your inbox.</p>
                <form style="display: flex; gap: 10px; margin-top: 30px;">
                    <input type="email" placeholder="Your Email Address" style="flex: 1; padding: 15px 20px; border-radius: 12px; border: none;">
                    <button type="submit" class="btn-elegant" style="padding: 15px 30px; border-radius: 12px;">Subscribe</button>
                </form>
            </div>
        </div>
    </section>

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
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterButtons = document.querySelectorAll('.filter-btn');
        const blogCards = document.querySelectorAll('.blog-card');
        const featuredBlog = document.querySelector('.featured-blog');

        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Remove active class from all buttons
                filterButtons.forEach(btn => btn.classList.remove('active'));
                // Add active class to clicked button
                this.classList.add('active');

                const filterValue = this.getAttribute('data-filter');

                // Filter Featured Blog
                if (featuredBlog) {
                    if (filterValue === 'all') {
                        featuredBlog.style.display = '';
                    } else {
                        const categoriesStr = featuredBlog.getAttribute('data-categories') || '';
                        const categoriesList = categoriesStr.split(',');
                        if (categoriesList.includes(filterValue)) {
                            featuredBlog.style.display = '';
                        } else {
                            featuredBlog.style.display = 'none';
                        }
                    }
                }

                // Filter Blog Grid Cards
                blogCards.forEach(card => {
                    if (filterValue === 'all') {
                        card.style.display = '';
                    } else {
                        const categoriesStr = card.getAttribute('data-categories') || '';
                        const categoriesList = categoriesStr.split(',');
                        if (categoriesList.includes(filterValue)) {
                            card.style.display = '';
                        } else {
                            card.style.display = 'none';
                        }
                    }
                });
            });
        });
    });
    </script>
</body>

</html>
