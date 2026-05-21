<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
check_login();
$page_title = "Manage Properties";
$page_subtitle = "View and manage your real estate listings";

// Handle Deletion
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM properties WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: properties?msg=deleted");
    exit;
}

// Fetch Properties
$stmt = $pdo->query("SELECT * FROM properties ORDER BY created_at DESC");
$properties = $stmt->fetchAll();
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
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="table-container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h2 style="font-size: 1.2rem; font-weight: 600;">All Listings (<?php echo count($properties); ?>)</h2>
            <a href="manage-property" class="btn btn-primary"><i class="fas fa-plus"></i> Add New Property</a>
        </div>

        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
            <div class="alert alert-success">Property deleted successfully.</div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>Property Name</th>
                    <th>Category</th>
                    <th>Type</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Homepage</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($properties)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 3rem; color: #b2bec3;">No properties found. <a href="manage-property.php">Add your first listing</a>.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($properties as $prop): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($prop['name']); ?></strong><br>
                                <small style="color: #636e72;"><?php echo htmlspecialchars($prop['building_name']); ?></small>
                            </td>
                            <td><span class="badge badge-gold"><?php echo $prop['category']; ?></span></td>
                            <td><?php echo $prop['type']; ?></td>
                            <td>AED <?php echo number_format($prop['price']); ?></td>
                            <td>
                                <span class="badge <?php echo $prop['status'] == 'Active' ? 'badge-active' : 'badge-inactive'; ?>">
                                    <?php echo $prop['status']; ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($prop['is_homepage']): ?>
                                    <span style="color: var(--accent);"><i class="fas fa-star"></i> Pos: <?php echo $prop['homepage_position']; ?></span>
                                <?php else: ?>
                                    <span style="color: #dfe6e9;"><i class="far fa-star"></i></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="display: flex; gap: 0.5rem;">
                                    <a href="manage-property?id=<?php echo $prop['id']; ?>" class="btn" style="padding: 0.5rem; background: #f1f2f6; color: var(--text);" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="properties?delete=<?php echo $prop['id']; ?>" class="btn" style="padding: 0.5rem; background: #fff5f5; color: var(--danger);" onclick="return confirm('Are you sure you want to delete this property?')" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    </div> <!-- Close main-content from header.php -->
</body>
</html>
