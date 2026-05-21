<?php
require_once 'admin-hbh/includes/config.php';

$slug = $_GET['slug'] ?? null;
$property = null;

if ($slug) {
    $stmt = $pdo->prepare("SELECT p.*, (SELECT file_path FROM property_media WHERE property_id = p.id AND media_type = 'image' LIMIT 1) as main_image FROM properties p WHERE p.slug = ?");
    $stmt->execute([$slug]);
    $property = $stmt->fetch();
}

if (!$property) {
    header("Location: index.php");
    exit;
}

// Fetch Media
$stmt = $pdo->prepare("SELECT * FROM property_media WHERE property_id = ?");
$stmt->execute([$property['id']]);
$media = $stmt->fetchAll();

// Fetch Amenities
$stmt = $pdo->prepare("SELECT amenity FROM property_amenities WHERE property_id = ?");
$stmt->execute([$property['id']]);
$amenities = $stmt->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="/hbh-website/Website/">
    <title><?php echo htmlspecialchars($property['name']); ?> | HBH Real Estate Dubai</title>

    <!-- Meta Tags -->
    <meta name="description" content="Explore premium luxury properties in Dubai's most prestigious locations with HBH Real Estate.">

    <!-- CSS Dependencies -->
    <link rel="stylesheet" href="css/main.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="css/property-detail.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="detail-page">

    <!-- Top Bar -->
    <div class="top-bar">
        <div class="address-info">
            <i class="fas fa-map-marker-alt"></i> Office No. M1-08-24, Crystal Tower, Business Bay, Dubai. UAE
            <span style="margin: 0 15px; opacity: 0.3;">|</span>
            <i class="fas fa-phone-alt"></i> +971 50 1366 070
        </div>
        <div class="top-bar-links">
      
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


    <!-- Property Hero Bar (above gallery) -->
    <div class="property-hero-bar">
        <div class="phb-left">
            <span class="phb-label"><?php echo $property['category'] === 'Rent' ? 'For Rent' : 'For Sale'; ?></span>
            <h1 class="phb-title"><?php echo htmlspecialchars($property['name']); ?></h1>
            <p class="phb-address"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($property['building_name'] . ', ' . $property['address']); ?></p>
        </div>
    </div>

    <!-- Editorial Gallery Section -->
    <?php
    $main_image_path = $property['main_image'];
    $side_media = [];
    $main_image_found = false;
    foreach ($media as $m) {
        if (!$main_image_found && $m['file_path'] == $main_image_path) {
            $main_image_found = true;
            continue;
        }
        $side_media[] = $m;
    }
    
    $total_images = count($media);
    $grid_class = '';
    if ($total_images == 1) {
        $grid_class = 'single-image';
    } elseif ($total_images == 2) {
        $grid_class = 'two-images';
    } elseif ($total_images == 3) {
        $grid_class = 'three-images';
    } elseif ($total_images == 4) {
        $grid_class = 'four-images';
    }
    ?>
    <section class="property-gallery-section">
        <div class="detail-gallery-grid <?php echo $grid_class; ?>">
            <div class="gallery-main">
                <img src="admin-hbh/uploads/<?php echo $property['main_image'] ?: 'placeholder.png'; ?>" alt="Main View">
            </div>
            <?php if ($total_images > 1): ?>
            <div class="gallery-side">
                <?php 
                $count = 0;
                foreach($side_media as $m): 
                    if($count >= 4) break;
                    $is_last = ($count == 3 && $total_images > 5);
                ?>
                    <div class="gallery-item <?php echo $is_last ? 'more-photos' : ''; ?>" <?php echo $is_last ? 'data-count="+'.($total_images - 4).'"' : ''; ?>>
                        <img src="admin-hbh/uploads/<?php echo $m['file_path']; ?>" alt="Property View">
                    </div>
                <?php 
                    $count++;
                endforeach; 
                ?>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Property Details Split Section -->
    <section class="property-details-section">
        <div class="property-content-split">
            
            <!-- Left Column: Details -->
            <div class="details-main">
                <!-- Quick Specs Bar -->
                <div class="property-quick-specs-card">
                    <div class="pqsc-header">
                        <div class="pqsc-header-left">
                            <h1 class="pqsc-title"><?php echo htmlspecialchars($property['name']); ?></h1>
                            <p class="pqsc-location"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($property['building_name'] . ', ' . $property['address']); ?></p>
                        </div>
                        <div class="pqsc-header-right">
                            <span class="pqsc-badge"><?php echo $property['property_status']; ?></span>
                            <button class="pqsc-fav-btn"><i class="far fa-heart"></i></button>
                        </div>
                    </div>
                    
                    <div class="pqsc-price-section">
                        <h2 class="pqsc-price">AED <?php echo number_format($property['price']); ?></h2>
                
                    </div>

                    <div class="pqsc-grid">
                        <div class="pqsc-grid-item">
                            <div class="pqsc-icon"><i class="fas fa-home"></i></div>
                            <div class="pqsc-info">
                                <span class="pqsc-label">Type</span>
                                <span class="pqsc-value">
                                    <?php 
                                    $types = json_decode($property['type'], true);
                                    echo htmlspecialchars(is_array($types) ? implode(', ', $types) : $property['type']);
                                    ?>
                                </span>
                            </div>
                        </div>
                        <div class="pqsc-grid-item">
                            <div class="pqsc-icon"><i class="fas fa-expand-arrows-alt"></i></div>
                            <div class="pqsc-info">
                                <span class="pqsc-label">Size</span>
                                <span class="pqsc-value"><?php echo htmlspecialchars($property['area']); ?></span>
                            </div>
                        </div>
                        <div class="pqsc-grid-item">
                            <div class="pqsc-icon"><i class="fas fa-bed"></i></div>
                            <div class="pqsc-info">
                                <span class="pqsc-label">Bedroom</span>
                                <span class="pqsc-value"><?php echo htmlspecialchars($property['bedrooms']); ?></span>
                            </div>
                        </div>
                        <div class="pqsc-grid-item">
                            <div class="pqsc-icon"><i class="fas fa-bath"></i></div>
                            <div class="pqsc-info">
                                <span class="pqsc-label">Bath</span>
                                <span class="pqsc-value"><?php echo htmlspecialchars($property['bathrooms']); ?></span>
                            </div>
                        </div>
                        <div class="pqsc-grid-item">
                            <div class="pqsc-icon"><i class="fas fa-user-cog"></i></div>
                            <div class="pqsc-info">
                                <span class="pqsc-label">Developer</span>
                                <span class="pqsc-value"><?php echo htmlspecialchars($property['developer'] ?? 'N/A'); ?></span>
                            </div>
                        </div>
                        <div class="pqsc-grid-item">
                            <div class="pqsc-icon"><i class="far fa-eye"></i></div>
                            <div class="pqsc-info">
                                <span class="pqsc-label">View</span>
                                <span class="pqsc-value"><?php echo htmlspecialchars($property['view_type'] ?? 'N/A'); ?></span>
                            </div>
                        </div>
                        <div class="pqsc-grid-item">
                            <div class="pqsc-icon"><i class="fas fa-hashtag"></i></div>
                            <div class="pqsc-info">
                                <span class="pqsc-label">Ref No.</span>
                                <span class="pqsc-value"><?php echo htmlspecialchars($property['ref_no'] ?? 'N/A'); ?></span>
                            </div>
                        </div>
                        <div class="pqsc-grid-item">
                            <div class="pqsc-icon"><i class="far fa-calendar-check"></i></div>
                            <div class="pqsc-info">
                                <span class="pqsc-label">Completion Date</span>
                                <span class="pqsc-value">
                                    <?php 
                                    if (!empty($property['completion_date'])) {
                                        echo date('M Y', strtotime($property['completion_date']));
                                    } else {
                                        echo 'Ready';
                                    }
                                    ?>
                                </span>
                            </div>
                        </div>
                        <div class="pqsc-grid-item">
                            <div class="pqsc-icon"><i class="far fa-calendar-alt"></i></div>
                            <div class="pqsc-info">
                                <span class="pqsc-label">Listed</span>
                                <span class="pqsc-value">
                                    <?php 
                                    $created = new DateTime($property['created_at']);
                                    $now = new DateTime();
                                    $diff = $now->diff($created);
                                    if ($diff->d == 0) echo 'Today';
                                    else if ($diff->d == 1) echo 'Yesterday';
                                    else echo $diff->d . ' days ago';
                                    ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detailed Description -->
                <div class="details-block">
                    <h3>About this Property</h3>
                    <p><?php echo nl2br(htmlspecialchars($property['description'])); ?></p>
                </div>

                <!-- Features & Amenities -->
                <div class="details-block">
                    <h3>Features & Amenities</h3>
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
                        <?php if (!empty($amenities)): ?>
                            <?php foreach ($amenities as $amenity): ?>
                                <div style="display: flex; align-items: center; gap: 15px; font-weight: 600;">
                                    <i class="fas fa-check" style="color: var(--primary);"></i> 
                                    <?php echo htmlspecialchars($amenity); ?>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p style="grid-column: span 2; color: #888;">No specific amenities listed.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($property['category'] !== 'Rent'): ?>
                <!-- Mortgage Calculator -->
                <div class="details-block">
                    <h3>Mortgage Calculator</h3>
                    <div class="mortgage-calc">
                        <div class="mortgage-inputs">
                            <div class="mc-field">
                                <label>Property Price (AED)</label>
                                <div class="mc-input-wrap">
                                    <span class="mc-prefix">AED</span>
                                    <input type="number" id="mc-price" value="<?php echo intval($property['price']); ?>" min="0">
                                </div>
                            </div>
                            <div class="mc-field">
                                <label>Down Payment <?php echo ($property['mortgage_down_payment_type'] == 'amount' ? '(AED)' : '(%)'); ?></label>
                                <div class="mc-input-wrap">
                                    <input type="number" id="mc-down" value="<?php echo floatval($property['mortgage_down_payment'] ?? 20); ?>" min="0">
                                    <span class="mc-suffix" id="mc-down-suffix"><?php echo ($property['mortgage_down_payment_type'] == 'amount' ? 'AED' : '%'); ?></span>
                                    <input type="hidden" id="mc-down-type" value="<?php echo $property['mortgage_down_payment_type'] ?? 'percentage'; ?>">
                                </div>
                            </div>
                            <div class="mc-field">
                                <label>Loan Term (Years)</label>
                                <div class="mc-input-wrap">
                                    <input type="number" id="mc-term" value="<?php echo intval($property['mortgage_loan_terms'] ?? 25); ?>" min="1" max="30">
                                    <span class="mc-suffix">Yrs</span>
                                </div>
                            </div>
                            <div class="mc-field">
                                <label>Interest Rate (%)</label>
                                <div class="mc-input-wrap">
                                    <input type="number" id="mc-rate" value="<?php echo floatval($property['mortgage_interest_rate'] ?? 4.5); ?>" min="0" max="20" step="0.1">
                                    <span class="mc-suffix">%</span>
                                </div>
                            </div>
                        </div>
                        <div class="mc-result">
                            <div class="mc-result-main">
                                <span class="mc-result-label">Monthly Payment</span>
                                <span class="mc-result-value" id="mc-monthly">AED —</span>
                            </div>
                            <div class="mc-result-breakdown">
                                <div class="mc-breakdown-item">
                                    <span>Loan Amount</span>
                                    <strong id="mc-loan">—</strong>
                                </div>
                                <div class="mc-breakdown-item">
                                    <span>Down Payment</span>
                                    <strong id="mc-downamt">—</strong>
                                </div>
                                <div class="mc-breakdown-item">
                                    <span>Total Interest</span>
                                    <strong id="mc-interest">—</strong>
                                </div>
                            </div>
                            <button class="mc-calc-btn" onclick="calcMortgage()"><i class="fas fa-calculator"></i> Calculate</button>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!empty($property['map_location'])): ?>
                <!-- Google Map Location -->
                <div class="details-block">
                    <h3><?php echo htmlspecialchars($property['name']); ?> Location</h3>
                    <div class="property-map-wrap">
                        <?php
                        $map = trim($property['map_location']);
                        if (stripos($map, '<iframe') !== false) {
                            echo preg_replace('/\s*(width|height)\s*=\s*["\'][^"\']*["\']/i', '', $map);
                        } else {
                            echo '<iframe src="' . htmlspecialchars($map) . '" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>';
                        }
                        ?>
                    </div>
                </div>
                <?php endif; ?>

            </div><!-- end details-main -->

            <!-- Right Column: Sticky Sidebar -->
            <div class="details-sidebar">
                <div class="sticky-contact-card">
                    <div class="agent-info">
                        <div class="agent-avatar">
                            <img src="assets/logos.png" alt="HBH Agent"> 
                        </div>
                        <div class="agent-details">
                            <h4>HBH Platinum Team</h4>
                            <p>Luxury Sales Division</p>
                        </div>
                    </div>
                    <div class="contact-actions">
                        <a href="https://wa.me/971501366070" class="btn-sidebar btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp Inquiry</a>
                        <button class="btn-sidebar btn-message" id="openEnquiryModal"><i class="fas fa-envelope"></i> Message</button>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Enquiry Modal -->
    <div class="enquiry-modal-overlay" id="enquiryModal">
        <div class="enquiry-modal">
            <div class="enquiry-modal-header">
                <h3>Send an Enquiry</h3>
                <button class="enquiry-modal-close" id="closeEnquiryModal"><i class="fas fa-times"></i></button>
            </div>
            <div class="enquiry-modal-body">
                <p class="enquiry-property-name"><?php echo htmlspecialchars($property['name']); ?></p>
                <form class="enquiry-form" id="enquiryForm">
                    <input type="hidden" name="property_name" value="<?php echo htmlspecialchars($property['name']); ?>">
                    <div class="enquiry-field">
                        <span class="enquiry-field-icon"><i class="fas fa-user"></i></span>
                        <input type="text" name="name" placeholder="Your Full Name" required>
                    </div>
                    <div class="enquiry-field">
                        <span class="enquiry-field-icon"><i class="fas fa-phone"></i></span>
                        <input type="tel" name="phone" placeholder="+971 50 123 4567">
                    </div>
                    <div class="enquiry-field">
                        <span class="enquiry-field-icon"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" placeholder="Email Address" required>
                    </div>
                    <div class="enquiry-field enquiry-field-textarea">
                        <textarea name="message" placeholder="Your message or note..." rows="4" required></textarea>
                    </div>
                    <div class="enquiry-form-actions">
                        <button type="button" class="enquiry-btn-close" id="closeEnquiryModal2"><i class="fas fa-times-circle"></i> Close</button>
                        <button type="submit" class="enquiry-btn-send"><i class="fas fa-paper-plane"></i> Send Enquiry</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Similar Properties Section -->
    <section class="similar-properties-section">
        <div class="section-header">
            <h2 class="section-title">Similar Properties</h2>
            <div class="slider-controls" style="display: flex; gap: 15px;">
                <button class="slider-btn similar-prev" style="width: 50px; height: 50px; border-radius: 50%; border: 1px solid #ddd; background: white; cursor: pointer;"><i class="fas fa-chevron-left"></i></button>
                <button class="slider-btn similar-next" style="width: 50px; height: 50px; border-radius: 50%; border: 1px solid #ddd; background: white; cursor: pointer;"><i class="fas fa-chevron-right"></i></button>
            </div>
        </div>
        
        <div class="similar-slider-wrapper">
            <div class="similar-slider">
                <!-- Card 1 -->
                <div class="similar-card">
                    <div class="similar-card-image">
                        <img src="assets/luxury_villa_palm_jumeirah_1778063872853.png" alt="Property">
                        <span class="similar-card-tag">Featured</span>
                    </div>
                    <div class="similar-card-content">
                        <p class="similar-card-location"><i class="fas fa-map-marker-alt"></i> Palm Jumeirah, Dubai</p>
                        <h3 class="similar-card-title">Ultra-Luxury Mansion</h3>
                        <div class="similar-card-features">
                            <span><i class="fas fa-bed"></i> 6</span>
                            <span><i class="fas fa-bath"></i> 7</span>
                            <span><i class="fas fa-expand-arrows-alt"></i> 12,000 ft²</span>
                        </div>
                        <div class="similar-card-footer">
                            <span class="similar-card-price">AED 38,500,000</span>
                            <a href="#" class="similar-card-link"><i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="similar-card">
                    <div class="similar-card-image">
                        <img src="assets/dubai_skyline_hero_1778063851989.png" alt="Property">
                    </div>
                    <div class="similar-card-content">
                        <p class="similar-card-location"><i class="fas fa-map-marker-alt"></i> Downtown Dubai</p>
                        <h3 class="similar-card-title">Skyline Penthouse</h3>
                        <div class="similar-card-features">
                            <span><i class="fas fa-bed"></i> 4</span>
                            <span><i class="fas fa-bath"></i> 5</span>
                            <span><i class="fas fa-expand-arrows-alt"></i> 5,500 ft²</span>
                        </div>
                        <div class="similar-card-footer">
                            <span class="similar-card-price">AED 12,000,000</span>
                            <a href="#" class="similar-card-link"><i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="similar-card">
                    <div class="similar-card-image">
                        <img src="assets/luxury_villa_palm_jumeirah_1778063872853.png" alt="Property">
                    </div>
                    <div class="similar-card-content">
                        <p class="similar-card-location"><i class="fas fa-map-marker-alt"></i> Emirates Hills</p>
                        <h3 class="similar-card-title">Exclusive Villa</h3>
                        <div class="similar-card-features">
                            <span><i class="fas fa-bed"></i> 7</span>
                            <span><i class="fas fa-bath"></i> 9</span>
                            <span><i class="fas fa-expand-arrows-alt"></i> 18,500 ft²</span>
                        </div>
                        <div class="similar-card-footer">
                            <span class="similar-card-price">AED 85,000,000</span>
                            <a href="#" class="similar-card-link"><i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="similar-card">
                    <div class="similar-card-image">
                        <img src="assets/dubai_skyline_hero_1778063851989.png" alt="Property">
                    </div>
                    <div class="similar-card-content">
                        <p class="similar-card-location"><i class="fas fa-map-marker-alt"></i> Jumeirah Bay Island</p>
                        <h3 class="similar-card-title">Modern Beachfront Villa</h3>
                        <div class="similar-card-features">
                            <span><i class="fas fa-bed"></i> 5</span>
                            <span><i class="fas fa-bath"></i> 6</span>
                            <span><i class="fas fa-expand-arrows-alt"></i> 9,800 ft²</span>
                        </div>
                        <div class="similar-card-footer">
                            <span class="similar-card-price">AED 62,000,000</span>
                            <a href="#" class="similar-card-link"><i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                
                <!-- Column 1: Brand -->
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

                <!-- Column 2: Quick Links -->
                <div class="footer-col">
                    <h4 class="footer-title">Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="./">Home</a></li>
                        <li><a href="about-hbh.php">About Us</a></li>
                        <li><a href="index.php#featured">Featured Properties</a></li>
                        <li><a href="index.php#faq">FAQs</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                    </ul>
                </div>

                <!-- Column 3: Services -->
                <div class="footer-col">
                    <h4 class="footer-title">Our Services</h4>
                    <ul class="footer-links">
                        <li><a href="#">Property Management</a></li>
                        <li><a href="#">Investment Advisory</a></li>
                        <li><a href="#">Off-plan Projects</a></li>
                        <li><a href="#">Golden Visa Assistance</a></li>
                        <li><a href="#">Market Analysis</a></li>
                    </ul>
                </div>

                <!-- Column 4: Contact -->
                <div class="footer-col">
                    <h4 class="footer-title">Contact Us</h4>
                    <ul class="footer-contact">
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Office No. M1-08-24, Crystal Tower, Business Bay, Dubai. UAE</span>
                        </li>
                        <li>
                            <i class="fas fa-phone-alt"></i>
                            <span>+971 50 136 6070</span>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <span>info@hbhproperties.ae</span>
                        </li>
                    </ul>
                </div>

            </div>

            <div class="footer-bottom">
                <p>&copy; 2026 HBH Real Estate. All Rights Reserved. <span class="divider">|</span> Designed for Excellence.</p>
                <div class="footer-bottom-links">
                    <a href="#">Terms of Use</a>
                    <a href="#">Legal Info</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Lightbox Modal -->
    <div id="propertyLightbox" class="lightbox-modal">
        <span class="lightbox-close">&times;</span>
        <div class="lightbox-content">
            <div class="lightbox-main">
                <img id="lightboxImg" src="" alt="Lightbox View">
                <button class="lightbox-nav prev-lightbox"><i class="fas fa-chevron-left"></i></button>
                <button class="lightbox-nav next-lightbox"><i class="fas fa-chevron-right"></i></button>
            </div>
            <div class="lightbox-thumbnails-container">
                <div class="lightbox-thumbnails" id="lightboxThumbs">
                    <!-- Thumbnails injected via JS -->
                </div>
            </div>
        </div>
    </div>

    <!-- JS Dependencies -->
    <script src="js/app.js?v=<?php echo filemtime('js/app.js'); ?>"></script>
    <script src="js/property-detail.js"></script>
    <script>
    (function () {
        const overlay  = document.getElementById('enquiryModal');
        const openBtn  = document.getElementById('openEnquiryModal');
        const closeBtn = document.getElementById('closeEnquiryModal');
        const closeBtn2 = document.getElementById('closeEnquiryModal2');
        const form     = document.getElementById('enquiryForm');

        function openModal()  { overlay.classList.add('active'); document.body.style.overflow = 'hidden'; }
        function closeModal() { overlay.classList.remove('active'); document.body.style.overflow = ''; }

        openBtn.addEventListener('click', openModal);
        closeBtn.addEventListener('click', closeModal);
        closeBtn2.addEventListener('click', closeModal);

        // Close on backdrop click
        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) closeModal();
        });

        // Close on Escape key
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeModal();
        });

        // Form submit feedback
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const btn = form.querySelector('.enquiry-btn-send');
            const originalText = btn.innerHTML;
            
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
            
            const formData = new FormData(form);
            
            fetch('admin-hbh/actions/submit-enquiry-ajax.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    btn.innerHTML = '<i class="fas fa-check"></i> Enquiry Sent!';
                    btn.style.background = '#2ecc71';
                    setTimeout(function () {
                        closeModal();
                        form.reset();
                        btn.disabled = false;
                        btn.innerHTML = originalText;
                        btn.style.background = '';
                    }, 1800);
                } else {
                    alert(data.message || 'An error occurred. Please try again.');
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                }
            })
            .catch(err => {
                alert('Connection error. Please try again.');
                btn.disabled = false;
                btn.innerHTML = originalText;
            });
        });
    })();

    // Mortgage Calculator
    function calcMortgage() {
        const price    = parseFloat(document.getElementById('mc-price').value)  || 0;
        const downVal  = parseFloat(document.getElementById('mc-down').value)   || 0;
        const downType = document.getElementById('mc-down-type').value;
        const years    = parseFloat(document.getElementById('mc-term').value)   || 25;
        const rate     = parseFloat(document.getElementById('mc-rate').value)   || 4.5;

        let downAmt = 0;
        if (downType === 'amount') {
            downAmt = downVal;
        } else {
            downAmt = price * (downVal / 100);
        }

        const loan     = Math.max(0, price - downAmt);
        const months   = years * 12;
        const r        = (rate / 100) / 12;

        let monthly = 0;
        if (loan > 0) {
            if (r === 0) {
                monthly = loan / months;
            } else {
                monthly = loan * (r * Math.pow(1 + r, months)) / (Math.pow(1 + r, months) - 1);
            }
        }

        const totalPaid    = monthly * months;
        const totalInterest = Math.max(0, totalPaid - loan);

        const fmt = n => 'AED ' + Math.round(n).toLocaleString('en-AE');

        document.getElementById('mc-monthly').textContent  = fmt(monthly);
        document.getElementById('mc-loan').textContent     = fmt(loan);
        document.getElementById('mc-downamt').textContent  = fmt(downAmt);
        document.getElementById('mc-interest').textContent = fmt(totalInterest);
    }

    // Auto-calculate on page load
    document.addEventListener('DOMContentLoaded', calcMortgage);
    </script>
</body>

</html>
