<?php
/**
 * HBH Properties - Meet the Team Page
 */
require_once 'admin-hbh/includes/config.php';

// Fetch staff members
try {
    $stmt = $pdo->query("SELECT * FROM staff ORDER BY id ASC");
    $staff_members = $stmt->fetchAll();
} catch (Exception $e) {
    $staff_members = [];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meet the Team | HBH Properties Dubai</title>

    <!-- Meta Tags -->
    <meta name="description" content="Meet the experts behind HBH Properties. Our team of dedicated real estate professionals is here to guide you through Dubai's luxury property market.">

    <!-- CSS Dependencies -->
    <link rel="stylesheet" href="css/main.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="css/property-detail.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        .team-hero {
            height: 50vh;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('assets/dubai_skyline_hero_1778063851989.png') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }

        .team-section {
            padding: 100px 0;
            background: #fff;
        }

        .leadership-container {
            margin-bottom: 100px;
        }

        .leader-card {
            display: grid;
            grid-template-columns: 450px 1fr;
            gap: 60px;
            background: var(--gray-light);
            border-radius: 40px;
            overflow: hidden;
            align-items: stretch;
            padding-right: 60px;
            min-height: 600px;
        }

        .leader-image {
            position: relative;
            overflow: hidden;
            border-radius: 40px 0 0 40px;
        }

        .leader-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            border-radius: 40px 0 0 40px;
        }

        .leader-info {
            padding: 60px 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .leader-info h2 {
            font-size: 3rem;
            margin-bottom: 10px;
            color: var(--dark);
        }

        .leader-role {
            font-size: 1.2rem;
            color: var(--primary);
            font-weight: 700;
            margin-bottom: 20px;
            display: block;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .leader-bio {
            font-size: 1.1rem;
            line-height: 1.8;
            color: var(--gray-text);
            margin-bottom: 20px;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 40px;
            margin-top: 60px;
        }

        .member-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            transition: 0.4s;
            border: 1px solid rgba(0,0,0,0.05);
            text-align: center;
            padding-bottom: 30px;
        }

        .member-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            border-color: var(--primary);
        }

        .member-image {
            height: 380px;
            overflow: hidden;
            margin-bottom: 25px;
        }

        .member-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.6s;
        }

        .member-card:hover .member-image img {
            transform: scale(1.05);
        }

        .member-info h3 {
            font-size: 1.5rem;
            margin-bottom: 5px;
            color: var(--dark);
        }

        .member-position {
            font-size: 0.9rem;
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 15px;
            display: block;
        }

        .member-social {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .member-social a {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: var(--gray-light);
            color: var(--dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            transition: 0.3s;
        }

        .member-social a:hover {
            background: var(--primary);
            color: white;
        }

        .section-tag {
            color: var(--primary);
            font-size: 0.75rem;
            font-weight: 800;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 15px;
            display: block;
        }

        .section-intro {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 80px;
        }

        .section-intro .section-subtitle {
            margin: 0 auto;
        }

        .section-intro h2 {
            font-size: 3.2rem;
            font-weight: 700;
            letter-spacing: -1.5px;
            line-height: 1.1;
            margin-bottom: 20px;
        }

        .career-split {
            background: var(--dark);
            border-radius: 40px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            color: white;
            align-items: center;
        }

        .career-content {
            padding: 80px;
        }

        .career-content h2 {
            font-size: 2.8rem;
            color: white;
            margin-bottom: 25px;
        }

        .career-content p {
            color: rgba(255,255,255,0.7);
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 35px;
        }

        .career-image img {
            width: 100%;
            height: 500px;
            object-fit: cover;
        }

        .btn-elegant {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 15px 40px;
            background: var(--primary);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn-elegant:hover {
            background: var(--primary-hover);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(155, 129, 68, 0.4);
        }

        @media (max-width: 1024px) {
            .leader-card { grid-template-columns: 1fr; padding: 0; text-align: center; }
            .leader-info { padding: 40px 30px; }
            .leader-image img { height: 400px; }
            .career-split { grid-template-columns: 1fr; }
            .career-content { padding: 50px 30px; text-align: center; }
            .career-image img { height: 350px; }
            .section-intro h2 { font-size: 2.5rem; }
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
                <li><a href="index.php">Home</a></li>
                <li class="dropdown">
                    <a href="javascript:void(0);">Buy <i class="fas fa-chevron-down" style="font-size: 0.7rem;"></i></a>
                    <div class="dropdown-content">
                        <a href="search.php?category=buy&type=apartment">Apartment</a>
                        <a href="search.php?category=buy&type=villas">Villas</a>
                        <a href="search.php?category=buy&type=townhouse">Town House</a>
                        <a href="search.php?category=buy&type=all">Properties In Dubai</a>
                    </div>
                </li>
                <li class="dropdown">
                    <a href="javascript:void(0);">Rent <i class="fas fa-chevron-down" style="font-size: 0.7rem;"></i></a>
                    <div class="dropdown-content">
                        <a href="search.php?category=rent&type=apartment">Apartment</a>
                        <a href="search.php?category=rent&type=villas">Villas</a>
                        <a href="search.php?category=rent&type=townhouse">Town House</a>
                        <a href="search.php?category=rent&type=all">Properties In Dubai</a>
                    </div>
                </li>
                <li class="dropdown">
                    <a href="javascript:void(0);">Project <i class="fas fa-chevron-down" style="font-size: 0.7rem;"></i></a>
                    <div class="dropdown-content">
                        <a href="search.php?category=off-plan">Off Plan Project in Dubai</a>
                    </div>
                </li>
                <li class="dropdown">
                    <a href="javascript:void(0);">About Us <i class="fas fa-chevron-down" style="font-size: 0.7rem;"></i></a>
                    <div class="dropdown-content">
                        <a href="about-hbh.php">About HBH</a>
                        <a href="meet-the-team.php">Meet the team</a>
                        <a href="join-us.php">Join Us</a>
                    </div>
                </li>
                <li><a href="blogs">Blogs</a></li>
                <li><a href="contact-us.php" class="contact-btn">Contact Us</a></li>
            </ul>

            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </nav>
    </header>

    <!-- Team Hero -->
    <section class="team-hero">
        <div class="container">
            <span class="section-tag" style="color: var(--primary);">EXPERTISE YOU CAN TRUST</span>
            <h1 class="about-hero-title">The Faces Behind HBH</h1>
            <p class="section-subtitle" style="color: rgba(255,255,255,0.8); margin: 0 auto;">Dedicated professionals committed to elevating your real estate experience.</p>
        </div>
    </section>

    <!-- Team Content -->
    <section class="team-section">
        <div class="container">
            
            <!-- Leadership Section -->
            <div class="leadership-container">
                <div class="leader-card">
                    <div class="leader-image">
                        <img src="assets/team_ceo_aftab.png" alt="Aftab Hussain - Founder & CEO">
                    </div>
                    <div class="leader-info">
                        <span class="leader-role">About CEO</span>
                        <h2>Aftab Hussain</h2>
                        <p class="leader-bio" style="font-weight: 600; color: var(--primary); margin-bottom: 15px;">15+ years of real estate experience</p>
                        <p class="leader-bio">My passion for real estate began at a young age. In Dubai, this opportunity came early in the 2000s, and since then, I have successfully bought & sold multiple properties across the emirates.</p>
                        <p class="leader-bio">Today, we service numerous clients in Brokerage, Off Plan, Leasing, and Property Management. Whether you are a new buyer or a seasoned investor, HBH provides the highest level of service tailored to your needs. Our philosophy is simple – love what you do. Our passion motivates us to continually learn, keep a finger on the pulse of the market, and build a network of professionals we can rely on.</p>
                        <div class="member-social" style="justify-content: flex-start;">
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Team Grid -->
            <div class="section-intro">
                <span class="section-tag">OUR ADVISORS</span>
                <h2 class="section-title">Luxury Property Experts</h2>
                <p class="section-subtitle">Our multilingual team of experts brings diverse market knowledge and a shared passion for excellence.</p>
            </div>

            <div class="team-grid">
                <?php if (empty($staff_members)): ?>
                    <!-- Default fallback members if database is empty -->
                    <div class="member-card">
                        <div class="member-image">
                            <img src="assets/team_advisor_1.png" alt="Sarah Johnson">
                        </div>
                        <div class="member-info">
                            <h3>Sarah Johnson</h3>
                            <span class="member-position">Senior Investment Advisor</span>
                            <div class="member-social">
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <?php foreach ($staff_members as $member): ?>
                        <?php 
                        $img_src = 'assets/property1.png'; // default fallback
                        if (!empty($member['image'])) {
                            $img_src = 'admin-hbh/uploads/' . htmlspecialchars($member['image']);
                        }
                        ?>
                        <div class="member-card">
                            <div class="member-image">
                                <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($member['name']); ?>">
                            </div>
                            <div class="member-info">
                                <h3><?php echo htmlspecialchars($member['name']); ?></h3>
                                <span class="member-position"><?php echo htmlspecialchars($member['designation']); ?></span>
                                <?php if (!empty($member['facebook']) || !empty($member['instagram']) || !empty($member['linkedin'])): ?>
                                    <div class="member-social">
                                        <?php if (!empty($member['facebook'])): ?>
                                            <a href="<?php echo htmlspecialchars($member['facebook']); ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                                        <?php endif; ?>
                                        <?php if (!empty($member['instagram'])): ?>
                                            <a href="<?php echo htmlspecialchars($member['instagram']); ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                                        <?php endif; ?>
                                        <?php if (!empty($member['linkedin'])): ?>
                                            <a href="<?php echo htmlspecialchars($member['linkedin']); ?>" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

        </div>
    </section>

    <!-- Join Us Section -->
    <section class="team-section" style="background: #fdfdfd;">
        <div class="container">
            <div class="career-split">
                <div class="career-content">
                    <span class="section-tag" style="color: var(--primary);">CAREERS</span>
                    <h2>Join Our Success Story</h2>
                    <p>Are you a passionate real estate professional looking to take your career to the next level? At HBH, we provide a platform for excellence, professional growth, and unrivaled support.</p>
                    <a href="join-us.php" class="btn-elegant">
                        <span>View Openings</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="career-image">
                    <img src="assets/building-pictures/2.png" alt="Office Culture">
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="cta-bg-overlay"></div>
        <div class="container">
            <div class="cta-content">
                <h2 class="cta-title">Connect with an <span class="gold-text">Expert Advisor</span></h2>
                <p class="cta-subtitle">Our team is ready to provide you with bespoke market insights and opportunities.</p>
                <div class="cta-actions">
                    <a href="contact-us.php" class="btn-cta-main">
                        <span>Contact Team</span>
                        <i class="fas fa-phone-alt" style="margin-left: 10px;"></i>
                    </a>
                </div>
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
                <p>&copy; 2026 HBH Real Estate. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- JS Dependencies -->
    <script src="js/app.js"></script>
</body>

</html>
