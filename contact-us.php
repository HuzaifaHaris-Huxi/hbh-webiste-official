<?php
/**
 * HBH Properties - Contact Us Page
 */
require_once 'admin-hbh/includes/config.php';

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $inquiry_type = isset($_POST['inquiry_type']) ? trim($_POST['inquiry_type']) : '';
    $subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';

    if (empty($name) || empty($email) || empty($phone) || empty($inquiry_type) || empty($message)) {
        $error_message = "Please fill in all the required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Please enter a valid email address.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO contacts (name, email, phone, inquiry_type, subject, message, is_read) VALUES (?, ?, ?, ?, ?, ?, 0)");
            $stmt->execute([$name, $email, $phone, $inquiry_type, $subject, $message]);
            $success_message = "Thank you for reaching out! Your message has been sent successfully. One of our property consultants will contact you shortly.";
            // Clear post values after success
            $_POST = array();
        } catch (Exception $e) {
            $error_message = "An error occurred while saving your message. Please try again later.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <base href="/hbh-website/Website/">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | HBH Properties Dubai</title>

    <!-- Meta Tags -->
    <meta name="description" content="Get in touch with HBH Properties. We're here to help you find your dream luxury property in Dubai.">

    <!-- CSS Dependencies -->
    <link rel="stylesheet" href="css/main.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="css/property-detail.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        .contact-hero {
            padding: 60px 0 30px;
            background: #fff;
            text-align: center;
        }

        .contact-section {
            padding-bottom: 60px;
            background: #fff;
        }

        .contact-container {
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 40px;
            background: #fff;
            align-items: stretch; /* Ensure equal height */
        }

        .contact-info-card {
            background: var(--dark);
            color: white;
            padding: 40px;
            border-radius: 30px;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .contact-info-card h2 {
            font-size: 1.8rem;
            margin-bottom: 15px;
            color: white;
        }

        .contact-info-card p {
            color: rgba(255,255,255,0.7);
            margin-bottom: 25px;
            line-height: 1.5;
            font-size: 0.9rem;
        }

        .info-item {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            align-items: center;
        }

        .info-icon {
            width: 40px;
            height: 40px;
            background: rgba(155, 129, 68, 0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 1rem;
            flex-shrink: 0;
        }

        .info-text h4 {
            font-size: 1rem;
            margin-bottom: 2px;
            color: white;
        }

        .info-text p {
            margin-bottom: 0;
            font-size: 0.85rem;
        }

        .whatsapp-cta-large {
            margin-top: 25px;
            background: #25D366;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 25px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            transition: 0.3s;
            border: 2px solid #25D366;
            font-size: 0.9rem;
        }

        .contact-form-wrapper {
            padding: 0;
            display: flex;
            flex-direction: column;
        }

        .contact-form {
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .contact-form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }

        .form-group.full-width {
            grid-column: span 2;
        }

        .contact-form-wrapper input, 
        .contact-form-wrapper select, 
        .contact-form-wrapper textarea {
            width: 100%;
            padding: 12px 20px;
            border-radius: 12px;
            border: 1px solid #eee;
            background: #fcfcfc;
            font-size: 0.9rem;
            transition: 0.3s;
        }

        .contact-form-wrapper label {
            display: block;
            margin-bottom: 6px;
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--dark);
        }

        .submit-btn-large {
            width: 100%;
            background: var(--dark);
            color: white;
            padding: 16px;
            border-radius: 12px;
            border: none;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            transition: 0.4s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-size: 0.9rem;
        }

        .submit-btn-large:hover {
            background: var(--primary);
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(155, 129, 68, 0.2);
        }

        @media (max-width: 1024px) {
            .contact-container { grid-template-columns: 1fr; }
            .contact-info-card { padding: 40px; }
            .contact-form-grid { grid-template-columns: 1fr; }
            .form-group.full-width { grid-column: span 1; }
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

    <!-- Contact Hero -->
    <section class="contact-hero">
        <div class="container">
            <span class="section-tag">GET IN TOUCH</span>
            <h1 style="font-size: 2.2rem; margin-bottom: 5px; color: var(--dark);">Let's Begin Your Journey</h1>
            <p class="section-subtitle" style="margin: 0 auto; font-size: 0.95rem;">Our advisors are ready to help you navigate the Dubai luxury market.</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <div class="contact-container">
                
                <!-- Left: Info -->
                <div class="contact-info-card">
                    <h2>Contact Information</h2>
                    <p>Have a specific property in mind or just want to explore your options? Reach out to us today.</p>
                    
                    <div class="info-item">
                        <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="info-text">
                            <h4>Our Office</h4>
                            <p>M1-08-24, Crystal Tower, Business Bay, Dubai. UAE</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon"><i class="fas fa-phone-alt"></i></div>
                        <div class="info-text">
                            <h4>Call Us</h4>
                            <p>+971 50 1366 070</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon"><i class="fas fa-envelope"></i></div>
                        <div class="info-text">
                            <h4>Email Us</h4>
                            <p>info@hbhproperties.ae</p>
                        </div>
                    </div>

                    <a href="https://wa.me/971501366070" target="_blank" class="whatsapp-cta-large">
                        <i class="fab fa-whatsapp"></i>
                        <span>Chat on WhatsApp</span>
                    </a>
                </div>

                <!-- Right: Form -->
                <div class="contact-form-wrapper">
                    <?php if (!empty($success_message)): ?>
                        <div style="background: rgba(155, 129, 68, 0.1); border-left: 4px solid var(--primary); color: var(--dark); padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 500; font-size: 0.9rem;">
                            <i class="fas fa-check-circle" style="color: var(--primary); margin-right: 10px; font-size: 1.1rem; vertical-align: middle;"></i>
                            <?php echo $success_message; ?>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($error_message)): ?>
                        <div style="background: #ffebe9; border-left: 4px solid #ff7675; color: #c0392b; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 500; font-size: 0.9rem;">
                            <i class="fas fa-exclamation-circle" style="margin-right: 10px; font-size: 1.1rem; vertical-align: middle;"></i>
                            <?php echo $error_message; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form class="contact-form" id="contactForm" action="contact-us#contactForm" method="POST">
                        <div class="contact-form-grid">
                            <div class="form-group">
                                <label>Your Name</label>
                                <input type="text" name="name" placeholder="John Doe" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" name="email" placeholder="john@example.com" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="tel" name="phone" placeholder="+971 -- --- ----" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Inquiry Type</label>
                                <select name="inquiry_type" required>
                                    <option value="">Select Service</option>
                                    <option value="buy" <?php echo (isset($_POST['inquiry_type']) && $_POST['inquiry_type'] == 'buy') ? 'selected' : ''; ?>>Buying a Property</option>
                                    <option value="rent" <?php echo (isset($_POST['inquiry_type']) && $_POST['inquiry_type'] == 'rent') ? 'selected' : ''; ?>>Renting a Property</option>
                                    <option value="sell" <?php echo (isset($_POST['inquiry_type']) && $_POST['inquiry_type'] == 'sell') ? 'selected' : ''; ?>>Selling Your Property</option>
                                    <option value="investment" <?php echo (isset($_POST['inquiry_type']) && $_POST['inquiry_type'] == 'investment') ? 'selected' : ''; ?>>Investment Advisory</option>
                                    <option value="other" <?php echo (isset($_POST['inquiry_type']) && $_POST['inquiry_type'] == 'other') ? 'selected' : ''; ?>>Other Inquiry</option>
                                </select>
                            </div>
                            <div class="form-group full-width">
                                <label>Subject</label>
                                <input type="text" name="subject" placeholder="How can we help?" value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : ''; ?>">
                            </div>
                            <div class="form-group full-width">
                                <label>Message</label>
                                <textarea rows="5" name="message" placeholder="Tell us more about your requirements..." required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                            </div>
                        </div>
                        <button type="submit" class="submit-btn-large">
                            <span>Send Message</span>
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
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
