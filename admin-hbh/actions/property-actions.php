<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
check_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;

    // Property types stored as JSON array
    $types = $_POST['type'] ?? [];
    $typeJson = json_encode(array_values($types));

    // View type is now a text input
    $view_type = $_POST['view_type'] ?? null;

    // Bedrooms & bathrooms come as radio (string value)
    $bedrooms  = $_POST['bedrooms'] ?? null;
    $bathrooms = $_POST['bathrooms'] ?? null;

    // Category drives property_status
    $category = $_POST['category'] ?? 'Buy';
    $property_status = ($category === 'Rent') ? null : ($_POST['property_status'] ?? 'Ready');
    $completion_date = ($category === 'Rent') ? null : (($_POST['completion_date'] ?? '') ?: null);

    $data = [
        'name'              => $_POST['name'],
        'slug'              => $_POST['slug'],
        'address'           => $_POST['address'],
        'category'          => $category,
        'property_status'   => $property_status,
        'status'            => $_POST['status'],
        'building_name'     => $_POST['building_name'] ?? null,
        'quantity'          => $_POST['quantity'] ?? 1,
        'type'              => $typeJson,
        'bedrooms'          => $bedrooms,
        'bathrooms'         => $bathrooms,
        'price'             => $_POST['price'],
        'area'              => $_POST['area'] ?? null,
        'description'       => $_POST['description'] ?? null,
        'map_location'      => $_POST['map_location'] ?? null,
        'developer'         => $_POST['developer'] ?? null,
        'ref_no'            => $_POST['ref_no'] ?? null,
        'view_type'         => $view_type,
        'completion_date'   => $completion_date,
        'is_sold'           => isset($_POST['is_sold']) ? 1 : 0,
        'sold_to'           => $_POST['sold_to'] ?? null,
        'is_homepage'       => isset($_POST['is_homepage']) ? 1 : 0,
        'homepage_position' => $_POST['homepage_position'] ?? 0,
        'mortgage_down_payment'      => $_POST['mortgage_down_payment'] ?? 20,
        'mortgage_loan_terms'        => $_POST['mortgage_loan_terms'] ?? 25,
        'mortgage_interest_rate'     => $_POST['mortgage_interest_rate'] ?? 4.5,
        'mortgage_down_payment_type' => $_POST['mortgage_down_payment_type'] ?? 'percentage',
    ];

    if ($id) {
        $fields = "";
        foreach ($data as $key => $value) $fields .= "`$key` = :$key, ";
        $fields = rtrim($fields, ", ");
        $stmt = $pdo->prepare("UPDATE properties SET $fields WHERE id = :id");
        $data['id'] = $id;
        $stmt->execute($data);
        $property_id = $id;
    } else {
        $keys = implode("`, `", array_keys($data));
        $placeholders = ":" . implode(", :", array_keys($data));
        $stmt = $pdo->prepare("INSERT INTO properties (`$keys`) VALUES ($placeholders)");
        $stmt->execute($data);
        $property_id = $pdo->lastInsertId();
    }

    // ── Save Amenities ──
    // Delete old amenities first
    try {
        $pdo->prepare("DELETE FROM property_amenities WHERE property_id = ?")->execute([$property_id]);
        $amenities = $_POST['amenities'] ?? [];
        $stmtA = $pdo->prepare("INSERT INTO property_amenities (property_id, amenity) VALUES (?, ?)");
        foreach ($amenities as $amenity) {
            $a = trim($amenity);
            if ($a !== '') $stmtA->execute([$property_id, $a]);
        }
    } catch(Exception $e) {
        // Table may not exist yet; silently skip
    }

    // ── Handle Media Uploads ──
    if (!empty($_FILES['media']['name'][0])) {
        $upload_dir = '../uploads/';
        foreach ($_FILES['media']['name'] as $key => $name) {
            $tmp_name = $_FILES['media']['tmp_name'][$key];
            $ext = pathinfo($name, PATHINFO_EXTENSION);
            $new_name = uniqid() . '.' . $ext;
            $target = $upload_dir . $new_name;
            if (move_uploaded_file($tmp_name, $target)) {
                $type = in_array(strtolower($ext), ['mp4','mov','avi']) ? 'video' : 'image';
                $stmt = $pdo->prepare("INSERT INTO property_media (property_id, file_path, media_type) VALUES (?, ?, ?)");
                $stmt->execute([$property_id, $new_name, $type]);
            }
        }
    }

    header("Location: ../properties?msg=" . ($id ? "updated" : "added"));
    exit;
}
?>
