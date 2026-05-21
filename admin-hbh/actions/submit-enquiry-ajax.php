<?php
/**
 * Public AJAX Handler: Submit Property Enquiry
 */
require_once '../includes/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

// Support JSON input or Form POST
$input = json_decode(file_get_contents('php://input'), true);

$name = isset($_POST['name']) ? trim($_POST['name']) : (isset($input['name']) ? trim($input['name']) : '');
$email = isset($_POST['email']) ? trim($_POST['email']) : (isset($input['email']) ? trim($input['email']) : '');
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : (isset($input['phone']) ? trim($input['phone']) : '');
$message = isset($_POST['message']) ? trim($_POST['message']) : (isset($input['message']) ? trim($input['message']) : '');
$property_name = isset($_POST['property_name']) ? trim($_POST['property_name']) : (isset($input['property_name']) ? trim($input['property_name']) : 'General Apartment');

if (empty($name) || empty($email) || empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO contacts (name, email, phone, inquiry_type, subject, message, is_read) VALUES (?, ?, ?, ?, ?, ?, 0)");
    $stmt->execute([
        $name,
        $email,
        $phone,
        'property',
        'Enquiry for Property: ' . $property_name,
        $message
    ]);
    echo json_encode(['success' => true, 'message' => 'Your enquiry has been submitted successfully.']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Failed to submit enquiry. Please try again.']);
}
?>
