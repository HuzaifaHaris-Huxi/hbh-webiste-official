<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
check_login();

$id = $_GET['id'] ?? null;
$property = null;
$media = [];
$amenities = [];

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ?");
    $stmt->execute([$id]);
    $property = $stmt->fetch();
    if (!$property) { header("Location: properties"); exit; }

    $stmt = $pdo->prepare("SELECT * FROM property_media WHERE property_id = ? ORDER BY sort_order ASC, id ASC");
    $stmt->execute([$id]);
    $media = $stmt->fetchAll();

    // Fetch amenities
    try {
        $stmt = $pdo->prepare("SELECT amenity FROM property_amenities WHERE property_id = ? ORDER BY id ASC");
        $stmt->execute([$id]);
        $amenities = $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch(Exception $e) { $amenities = []; }

    // Decode types if stored as JSON
    $storedTypes = json_decode($property['type'] ?? '[]', true);
    if (!is_array($storedTypes)) {
        $storedTypes = $property['type'] ? [$property['type']] : [];
    }
} else {
    $storedTypes = [];
}

$page_title = $id ? "Edit Property" : "Add New Property";
$page_subtitle = $id ? "Update details for " . htmlspecialchars($property['name'] ?? '') : "Create a new real estate listing";

$allTypes = ['Apartment','Villa','Townhouse','Hotel Apartment','Duplex','Penthouse','Mansion','Office','Shop','Residential Plot','Commercial Plot'];
$allBedrooms = ['Studio','1','2','3','4','5','6','7','7+'];
$allBathrooms = ['1','2','3','4','5','6','7','7+'];
$allViews = ['Sea View','Burj Khalifa View','City View','Pool View','Garden View','Golf View','Canal View','Skyline View','Community View','No View'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $page_title; ?> | HBH Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin-style.css">
    <style>
        /* ── Media Preview ── */
        .media-preview { display:grid; grid-template-columns:repeat(auto-fill,minmax(110px,1fr)); gap:1rem; margin-top:1rem; }
        .media-item { position:relative; aspect-ratio:1; border-radius:8px; overflow:hidden; border:1px solid var(--border); cursor:grab; }
        .media-item img,.media-item video { width:100%; height:100%; object-fit:cover; cursor:pointer; }
        /* ── Lightbox ── */
        .lightbox-modal { display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background-color:rgba(0,0,0,0.85); align-items:center; justify-content:center; }
        .lightbox-modal.active { display:flex; }
        .lightbox-modal img { max-width:90%; max-height:90%; border-radius:8px; box-shadow:0 10px 30px rgba(0,0,0,0.5); }
        .lightbox-close { position:absolute; top:20px; right:30px; color:#fff; font-size:2rem; cursor:pointer; }
        .delete-media { position:absolute; top:5px; right:5px; background:rgba(231,76,60,.8); color:#fff; border:none; border-radius:50%; width:24px; height:24px; cursor:pointer; font-size:.7rem; display:flex; align-items:center; justify-content:center; }

        /* ── Section Title ── */
        .section-title { margin:2rem 0 1rem; padding-bottom:.5rem; border-bottom:2px solid var(--bg); font-size:.95rem; color:var(--accent); text-transform:uppercase; letter-spacing:1px; display:flex; align-items:center; gap:.5rem; }
        .section-title i { font-size:1rem; }

        /* ── Pill Selectors ── */
        .pill-group { display:flex; flex-wrap:wrap; gap:.5rem; margin-top:.4rem; }
        .pill-option { display:none; }
        .pill-label { padding:.4rem 1rem; border-radius:50px; border:1.5px solid var(--border); cursor:pointer; font-size:.85rem; font-weight:500; transition:.2s; user-select:none; white-space:nowrap; }
        .pill-option:checked + .pill-label { border-color:var(--accent); background:rgba(197,160,89,.12); color:var(--accent); font-weight:600; }
        .pill-label:hover { border-color:var(--accent); color:var(--accent); }

        /* ── Amenities ── */
        .amenities-list { display:flex; flex-wrap:wrap; gap:.5rem; margin-bottom:.8rem; min-height:36px; }
        .amenity-tag { display:inline-flex; align-items:center; gap:.4rem; background:rgba(197,160,89,.1); border:1px solid rgba(197,160,89,.3); color:#333; border-radius:50px; padding:.3rem .8rem; font-size:.85rem; }
        .amenity-tag button { background:none; border:none; cursor:pointer; color:#888; font-size:.75rem; padding:0; line-height:1; }
        .amenity-tag button:hover { color:var(--danger); }
        .amenity-input-row { display:flex; gap:.6rem; }
        .amenity-input-row input { flex:1; }
        .add-amenity-btn { padding:.8rem 1.2rem; background:var(--accent); color:#fff; border:none; border-radius:8px; cursor:pointer; font-size:.9rem; white-space:nowrap; transition:.2s; }
        .add-amenity-btn:hover { opacity:.88; }

        /* ── Mortgage Calculator ── */
        .mortgage-card { background:#fafafa; border:1px solid var(--border); border-radius:12px; padding:1.5rem; margin-top:.5rem; }
        .mortgage-result { background:#fff; border:1px solid var(--border); border-radius:8px; padding:1rem 1.5rem; margin-top:1rem; display:flex; align-items:center; gap:1.5rem; flex-wrap:wrap; }
        .mortgage-result-item { text-align:center; }
        .mortgage-result-item .val { font-size:1.3rem; font-weight:700; color:var(--accent); }
        .mortgage-result-item .lbl { font-size:.75rem; color:var(--gray); margin-top:.2rem; }
        #mortgageSection { transition:.3s; }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <form action="actions/property-actions.php" method="POST" enctype="multipart/form-data" class="card">
        <input type="hidden" name="id" value="<?php echo $id; ?>">

        <!-- ══ BASIC INFO ══ -->
        <div class="section-title" style="margin-top:0"><i class="fas fa-info-circle"></i> Basic Information</div>
        <div class="form-grid">
            <div class="form-group">
                <label for="name">Property Name *</label>
                <input type="text" id="name" name="name" class="form-control" required value="<?php echo htmlspecialchars($property['name'] ?? ''); ?>" placeholder="e.g. Royal Atlantis Villa" oninput="generateSlug(this.value)">
            </div>
            <div class="form-group">
                <label for="slug">SEO Slug *</label>
                <input type="text" id="slug" name="slug" class="form-control" required value="<?php echo htmlspecialchars($property['slug'] ?? ''); ?>" placeholder="e.g. royal-atlantis-villa" readonly style="background-color: #f8f9fa; color: #636e72; cursor: not-allowed;" title="Auto-generated from property name">
            </div>
            <div class="form-group">
                <label for="ref_no">Ref No.</label>
                <input type="text" id="ref_no" name="ref_no" class="form-control" value="<?php echo htmlspecialchars($property['ref_no'] ?? ''); ?>" placeholder="e.g. HBH-2024-001">
            </div>
            <div class="form-group">
                <label for="building_name">Building / Project Name</label>
                <input type="text" id="building_name" name="building_name" class="form-control" value="<?php echo htmlspecialchars($property['building_name'] ?? ''); ?>" placeholder="e.g. Palm Jumeirah Residences">
            </div>
            <div class="form-group">
                <label for="developer">Developer</label>
                <input type="text" id="developer" name="developer" class="form-control" value="<?php echo htmlspecialchars($property['developer'] ?? ''); ?>" placeholder="e.g. Emaar, DAMAC, Nakheel">
            </div>
            <div class="form-group">
                <label for="address">Location / Address *</label>
                <input type="text" id="address" name="address" class="form-control" required value="<?php echo htmlspecialchars($property['address'] ?? ''); ?>" placeholder="e.g. Downtown Dubai, Dubai UAE">
            </div>
        </div>

        <!-- ── Property Type (multi-select pills) ── -->
        <div class="section-title"><i class="fas fa-building"></i> Property Type <small style="font-size:.75rem;text-transform:none;letter-spacing:0;color:var(--gray);margin-left:.3rem">(select one or more)</small></div>
        <div class="form-group">
            <div class="pill-group" id="typeGroup">
                <?php foreach($allTypes as $t): 
                    $checked = in_array($t, $storedTypes) ? 'checked' : '';
                ?>
                <input type="checkbox" class="pill-option" name="type[]" id="type_<?php echo str_replace(' ','_',$t); ?>" value="<?php echo $t; ?>" <?php echo $checked; ?>>
                <label class="pill-label" for="type_<?php echo str_replace(' ','_',$t); ?>"><?php echo $t; ?></label>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- ══ STATUS & PRICING ══ -->
        <div class="section-title"><i class="fas fa-tag"></i> Category & Status</div>
        <div class="form-grid">
            <div class="form-group">
                <label for="category">Listing Category *</label>
                <select id="category" name="category" class="form-control" onchange="handleCategoryChange(this.value)">
                    <option value="Buy" <?php echo ($property['category'] ?? '') == 'Buy' ? 'selected' : ''; ?>>For Sale (Buy)</option>
                    <option value="Rent" <?php echo ($property['category'] ?? '') == 'Rent' ? 'selected' : ''; ?>>For Rent</option>
                </select>
            </div>
            <!-- Property Status: only for Sale -->
            <div class="form-group" id="propertyStatusGroup">
                <label>Property Status</label>
                <div class="pill-group" style="margin-top:.6rem">
                    <?php foreach(['Ready','Off-Plan'] as $ps): 
                        $checked = ($property['property_status'] ?? 'Ready') == $ps ? 'checked' : '';
                    ?>
                    <input type="radio" class="pill-option" name="property_status" id="ps_<?php echo $ps; ?>" value="<?php echo $ps; ?>" <?php echo $checked; ?>>
                    <label class="pill-label" for="ps_<?php echo $ps; ?>"><?php echo $ps; ?></label>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="form-group">
                <label for="price">Price (AED) *</label>
                <input type="number" id="price" name="price" class="form-control" required value="<?php echo $property['price'] ?? ''; ?>" step="0.01" placeholder="0.00" oninput="calcMortgage()">
            </div>
            <div class="form-group">
                <label for="status">Listing Visibility</label>
                <select id="status" name="status" class="form-control">
                    <option value="Active" <?php echo ($property['status'] ?? '') == 'Active' ? 'selected' : ''; ?>>Active</option>
                    <option value="Inactive" <?php echo ($property['status'] ?? '') == 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                </select>
            </div>
            <!-- Completion Date: useful for Off-Plan -->
            <div class="form-group" id="completionDateGroup">
                <label for="completion_date">Completion Date</label>
                <input type="date" id="completion_date" name="completion_date" class="form-control" value="<?php echo $property['completion_date'] ?? ''; ?>">
            </div>
        </div>

        <!-- ══ FEATURES & DETAILS ══ -->
        <div class="section-title"><i class="fas fa-list-ul"></i> Features & Details</div>
        <div class="form-grid">
            <!-- Bedrooms -->
            <div class="form-group">
                <label for="bedrooms">Bedrooms</label>
                <input type="text" id="bedrooms" name="bedrooms" class="form-control" value="<?php echo htmlspecialchars($property['bedrooms'] ?? ''); ?>" placeholder="e.g. Studio, 1, 2, 3+">
                <div class="pill-group" style="margin-top: 5px;">
                    <?php foreach(['Studio','1','2','3','4','5'] as $b): ?>
                    <span class="pill-label" onclick="document.getElementById('bedrooms').value='<?php echo $b; ?>'"><?php echo $b; ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
            <!-- Bathrooms -->
            <div class="form-group">
                <label for="bathrooms">Bathrooms</label>
                <input type="text" id="bathrooms" name="bathrooms" class="form-control" value="<?php echo htmlspecialchars($property['bathrooms'] ?? ''); ?>" placeholder="e.g. 1, 2, 3+">
                <div class="pill-group" style="margin-top: 5px;">
                    <?php foreach(['1','2','3','4','5'] as $b): ?>
                    <span class="pill-label" onclick="document.getElementById('bathrooms').value='<?php echo $b; ?>'"><?php echo $b; ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="form-group">
                <label for="area">Area</label>
                <input type="text" id="area" name="area" class="form-control" value="<?php echo htmlspecialchars($property['area'] ?? ''); ?>" placeholder="e.g. 2,500 sqft">
            </div>
            <div class="form-group">
                <label for="quantity">Units Available</label>
                <input type="number" id="quantity" name="quantity" class="form-control" value="<?php echo $property['quantity'] ?? 1; ?>">
            </div>
            <!-- View -->
            <div class="form-group full-width">
                <label for="view_type">View</label>
                <input type="text" id="view_type" name="view_type" class="form-control" value="<?php echo htmlspecialchars($property['view_type'] ?? ''); ?>" placeholder="e.g. Sea View, City View, Burj Khalifa View">
                <div class="pill-group" style="margin-top: 5px;">
                    <?php foreach(['Sea View','City View','Burj Khalifa View','Golf View','Pool View'] as $v): ?>
                    <span class="pill-label" onclick="const input=document.getElementById('view_type'); input.value = input.value ? input.value + ', ' + '<?php echo $v; ?>' : '<?php echo $v; ?>'"><?php echo $v; ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="form-group full-width">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control" rows="5" placeholder="Describe the property..."><?php echo htmlspecialchars($property['description'] ?? ''); ?></textarea>
            </div>
            <div class="form-group full-width">
                <label for="map_location">Google Map (Embed Code or URL)</label>
                <textarea id="map_location" name="map_location" class="form-control" rows="2" placeholder="Paste Google Maps embed iframe or URL"><?php echo htmlspecialchars($property['map_location'] ?? ''); ?></textarea>
            </div>
        </div>

        <!-- ══ AMENITIES ══ -->
        <div class="section-title"><i class="fas fa-spa"></i> Amenities</div>
        <div class="form-group">
            <div class="amenities-list" id="amenitiesList">
                <?php foreach($amenities as $a): ?>
                <div class="amenity-tag">
                    <span><?php echo htmlspecialchars($a); ?></span>
                    <input type="hidden" name="amenities[]" value="<?php echo htmlspecialchars($a); ?>">
                    <button type="button" onclick="removeAmenity(this)" title="Remove"><i class="fas fa-times"></i></button>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="amenity-input-row">
                <input type="text" id="amenityInput" class="form-control" placeholder="e.g. Swimming Pool, Gym, Parking…" onkeydown="if(event.key==='Enter'){event.preventDefault();addAmenity();}">
                <button type="button" class="add-amenity-btn" onclick="addAmenity()"><i class="fas fa-plus"></i> Add</button>
            </div>
            <small style="color:var(--gray);margin-top:.4rem;display:block">Press Enter or click Add after each amenity.</small>
        </div>

        <!-- ══ MORTGAGE CALCULATOR (Sale only) ══ -->
        <div id="mortgageSection">
            <div class="section-title"><i class="fas fa-calculator"></i> Mortgage Calculator <small style="font-size:.75rem;text-transform:none;letter-spacing:0;color:var(--gray);margin-left:.3rem">(for reference — not saved)</small></div>
            <div class="mortgage-card">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="mort_price">Property Price (AED)</label>
                        <input type="number" id="mort_price" name="mortgage_price" class="form-control" placeholder="Auto-filled from price above" value="<?php echo $property['price'] ?? ''; ?>" oninput="calcMortgage()">
                    </div>
                    <div class="form-group">
                        <label for="mort_down">Down Payment</label>
                        <div style="display: flex; gap: 10px;">
                            <input type="number" id="mort_down" name="mortgage_down_payment" class="form-control" value="<?php echo $property['mortgage_down_payment'] ?? '20'; ?>" oninput="calcMortgage()">
                            <select id="mort_down_type" name="mortgage_down_payment_type" class="form-control" style="width: 120px;" onchange="calcMortgage()">
                                <option value="percentage" <?php echo ($property['mortgage_down_payment_type'] ?? '') == 'percentage' ? 'selected' : ''; ?>>%</option>
                                <option value="amount" <?php echo ($property['mortgage_down_payment_type'] ?? '') == 'amount' ? 'selected' : ''; ?>>AED</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="mort_term">Loan Term (Years)</label>
                        <input type="number" id="mort_term" name="mortgage_loan_terms" class="form-control" value="<?php echo $property['mortgage_loan_terms'] ?? '25'; ?>" min="1" max="30" oninput="calcMortgage()">
                    </div>
                    <div class="form-group">
                        <label for="mort_rate">Interest Rate (% p.a.)</label>
                        <input type="number" id="mort_rate" name="mortgage_interest_rate" class="form-control" value="<?php echo $property['mortgage_interest_rate'] ?? '4.5'; ?>" step="0.1" oninput="calcMortgage()">
                    </div>
                </div>
                <div class="mortgage-result" id="mortgageResult">
                    <div class="mortgage-result-item">
                        <div class="val" id="res_monthly">AED 0</div>
                        <div class="lbl">Monthly Payment</div>
                    </div>
                    <div class="mortgage-result-item">
                        <div class="val" id="res_loan">AED 0</div>
                        <div class="lbl">Loan Amount</div>
                    </div>
                    <div class="mortgage-result-item">
                        <div class="val" id="res_total">AED 0</div>
                        <div class="lbl">Total Repayment</div>
                    </div>
                    <div class="mortgage-result-item">
                        <div class="val" id="res_interest">AED 0</div>
                        <div class="lbl">Total Interest</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ══ MEDIA ══ -->
        <div class="section-title"><i class="fas fa-images"></i> Media & Gallery <small style="font-size:.75rem;text-transform:none;letter-spacing:0;color:var(--gray);margin-left:.3rem">(drag to reorder, click to view)</small></div>
        <div class="form-group">
            <label for="media">Upload Images & Videos (multiple allowed)</label>
            <input type="file" id="media" name="media[]" class="form-control" multiple accept="image/*,video/*">
            <?php if ($id && !empty($media)): ?>
            <div class="media-preview" id="sortable-media">
                <?php foreach ($media as $item): ?>
                <div class="media-item" data-id="<?php echo $item['id']; ?>">
                    <?php if ($item['media_type'] == 'image'): ?>
                        <img src="uploads/<?php echo $item['file_path']; ?>" alt="" onclick="openLightbox('uploads/<?php echo $item['file_path']; ?>')">
                    <?php else: ?>
                        <video src="uploads/<?php echo $item['file_path']; ?>" controls></video>
                    <?php endif; ?>
                    <button type="button" class="delete-media" onclick="deleteMedia(<?php echo $item['id']; ?>)"><i class="fas fa-times"></i></button>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        
        <div id="lightbox" class="lightbox-modal" onclick="closeLightbox()">
            <span class="lightbox-close">&times;</span>
            <img id="lightbox-img" src="" alt="">
        </div>

        <!-- ══ HOMEPAGE & SALES ══ -->
        <div class="section-title"><i class="fas fa-home"></i> Homepage & Sales</div>
        <div class="form-grid">
            <div class="form-group">
                <label style="display:flex;align-items:center;gap:10px;cursor:pointer;">
                    <input type="checkbox" name="is_homepage" <?php echo ($property['is_homepage'] ?? 0) ? 'checked' : ''; ?> style="width:20px;height:20px;">
                    Show on Homepage
                </label>
            </div>
            <div class="form-group">
                <label for="homepage_position">Homepage Position</label>
                <input type="number" id="homepage_position" name="homepage_position" class="form-control" value="<?php echo $property['homepage_position'] ?? 0; ?>">
            </div>
            <div class="form-group">
                <label style="display:flex;align-items:center;gap:10px;cursor:pointer;">
                    <input type="checkbox" name="is_sold" id="is_sold_chk" <?php echo ($property['is_sold'] ?? 0) ? 'checked' : ''; ?> style="width:20px;height:20px;" onchange="toggleSoldName()">
                    Mark as Sold
                </label>
            </div>
            <div class="form-group" id="sold_name_group" style="display:<?php echo ($property['is_sold'] ?? 0) ? 'block' : 'none'; ?>;">
                <label for="sold_to">Sold To (Name)</label>
                <input type="text" id="sold_to" name="sold_to" class="form-control" value="<?php echo htmlspecialchars($property['sold_to'] ?? ''); ?>">
            </div>
        </div>

        <div style="margin-top:3rem;display:flex;gap:1rem;border-top:1px solid var(--bg);padding-top:2rem;">
            <button type="submit" class="btn btn-primary" style="padding:1rem 3rem;"><i class="fas fa-save"></i> Save Property</button>
            <a href="properties" class="btn" style="background:#f1f2f6;padding:1rem 2rem;">Cancel</a>
        </div>
    </form>

    <script>
    // ── Slug generator ──
    function generateSlug(text) {
        document.getElementById('slug').value = text.toLowerCase().trim()
            .replace(/[^\w\s-]/g,'').replace(/[\s_-]+/g,'-').replace(/^-+|-+$/g,'');
    }

    // ── Sold name toggle ──
    function toggleSoldName() {
        document.getElementById('sold_name_group').style.display = document.getElementById('is_sold_chk').checked ? 'block' : 'none';
    }

    // ── Category change: show/hide status & mortgage ──
    function handleCategoryChange(val) {
        const statusGroup = document.getElementById('propertyStatusGroup');
        const mortgageSection = document.getElementById('mortgageSection');
        const completionGroup = document.getElementById('completionDateGroup');
        if (val === 'Rent') {
            statusGroup.style.display = 'none';
            mortgageSection.style.display = 'none';
            completionGroup.style.display = 'none';
        } else {
            statusGroup.style.display = 'block';
            mortgageSection.style.display = 'block';
            completionGroup.style.display = 'block';
        }
    }

    // ── Amenities ──
    function addAmenity() {
        const input = document.getElementById('amenityInput');
        const val = input.value.trim();
        if (!val) return;

        const list = document.getElementById('amenitiesList');
        const tag = document.createElement('div');
        tag.className = 'amenity-tag';
        tag.innerHTML = `<span>${escHtml(val)}</span><input type="hidden" name="amenities[]" value="${escHtml(val)}"><button type="button" onclick="removeAmenity(this)" title="Remove"><i class="fas fa-times"></i></button>`;
        list.appendChild(tag);
        input.value = '';
        input.focus();
    }

    function removeAmenity(btn) {
        btn.closest('.amenity-tag').remove();
    }

    function escHtml(str) {
        return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    // ── Mortgage Calculator ──
    function calcMortgage() {
        const priceField = document.getElementById('price').value;
        const mortPriceField = document.getElementById('mort_price');
        if (priceField && !mortPriceField.value) mortPriceField.value = priceField;
        const price  = parseFloat(mortPriceField.value || priceField || 0);
        const downVal = parseFloat(document.getElementById('mort_down').value || 20);
        const downType = document.getElementById('mort_down_type').value;
        const term   = parseFloat(document.getElementById('mort_term').value || 25);
        const rate   = parseFloat(document.getElementById('mort_rate').value || 4.5);

        let loan = 0;
        if (downType === 'percent') {
            loan = price * (1 - downVal / 100);
        } else {
            loan = price - downVal;
        }

        if (loan < 0) loan = 0;

        const r      = rate / 100 / 12;
        const n      = term * 12;
        const monthly = r === 0 ? (n > 0 ? loan/n : 0) : loan * r * Math.pow(1+r,n) / (Math.pow(1+r,n)-1);
        const total  = monthly * n;
        const interest = total - loan;

        const fmt = v => 'AED ' + Math.round(v).toLocaleString();
        document.getElementById('res_monthly').textContent  = fmt(monthly);
        document.getElementById('res_loan').textContent     = fmt(loan);
        document.getElementById('res_total').textContent    = fmt(total);
        document.getElementById('res_interest').textContent = fmt(interest);
    }

    // ── Media delete ──
    function deleteMedia(mediaId) {
        if (confirm('Delete this media item?')) {
            fetch('actions/delete-media.php', {
                method:'POST',
                headers:{'Content-Type':'application/x-www-form-urlencoded'},
                body:'media_id='+mediaId
            }).then(r=>r.json()).then(d=>{ if(d.success) location.reload(); else alert('Failed to delete.'); });
        }
    }

    // ── Sync price to mortgage on load ──
    document.getElementById('price').addEventListener('input', function() {
        const mp = document.getElementById('mort_price');
        if (!mp.getAttribute('data-manual')) mp.value = this.value;
        calcMortgage();
    });
    document.getElementById('mort_price').addEventListener('input', function() {
        this.setAttribute('data-manual','1');
        calcMortgage();
    });

    // Init on page load
    (function(){
        const cat = document.getElementById('category').value;
        handleCategoryChange(cat);
        // pre-fill mortgage price
        const p = document.getElementById('price').value;
        if (p) { document.getElementById('mort_price').value = p; calcMortgage(); }
    })();
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>
    <script>
        // ── Drag and Drop Reorder ──
        const sortableMedia = document.getElementById('sortable-media');
        if (sortableMedia) {
            new Sortable(sortableMedia, {
                animation: 150,
                onEnd: function() {
                    const order = Array.from(sortableMedia.children).map(item => item.getAttribute('data-id'));
                    fetch('actions/reorder-media.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ order: order })
                    }).then(res => res.json()).then(data => {
                        if(!data.success) alert('Failed to save order.');
                    });
                }
            });
        }
        
        // ── Lightbox ──
        function openLightbox(src) {
            document.getElementById('lightbox-img').src = src;
            document.getElementById('lightbox').classList.add('active');
        }
        function closeLightbox() {
            document.getElementById('lightbox').classList.remove('active');
            document.getElementById('lightbox-img').src = '';
        }
    </script>

    <!-- TinyMCE Initialization -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.3/tinymce.min.js"></script>
    <script>
        tinymce.init({
            selector: '#description',
            height: 300,
            menubar: false,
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
    </script>
</div><!-- close main-content -->
</body>
</html>
