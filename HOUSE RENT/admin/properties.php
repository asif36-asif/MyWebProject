<?php
require_once __DIR__ . '/includes/header.php';

// Handle property deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $property_id = (int)$_GET['delete'];
    
    try {
        // Delete property images first
        $stmt = $pdo->prepare("SELECT image_url FROM property_images WHERE property_id = ?");
        $stmt->execute([$property_id]);
        $images = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        // Delete from database
        $pdo->beginTransaction();
        
        // Delete from property_images
        $pdo->prepare("DELETE FROM property_images WHERE property_id = ?")->execute([$property_id]);
        
        // Delete from properties
        $pdo->prepare("DELETE FROM properties WHERE id = ?")->execute([$property_id]);
        
        $pdo->commit();
        
        // Delete image files
        foreach ($images as $image) {
            $image_path = __DIR__ . '/../' . $image;
            if (file_exists($image_path)) {
                @unlink($image_path);
            }
        }
        
        $_SESSION['success'] = 'Property deleted successfully';
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error'] = 'Error deleting property: ' . $e->getMessage();
    }
    
    redirect('properties.php');
}

// Get all properties with owner information
$query = "SELECT p.*, u.name as owner_name, u.email as owner_email 
          FROM properties p 
          LEFT JOIN users u ON p.user_id = u.id 
          ORDER BY p.created_at DESC";
$properties = $pdo->query($query)->fetchAll();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Manage Properties</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="property-edit.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Property
        </a>
    </div>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']) ?></div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error']) ?></div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold">All Properties</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover datatable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Owner</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($properties as $property): ?>
                    <tr>
                        <td><?= $property['id'] ?></td>
                        <td>
                            <a href="property-edit.php?id=<?= $property['id'] ?>">
                                <?= htmlspecialchars($property['title']) ?>
                            </a>
                        </td>
                        <td><?= ucfirst($property['type']) ?></td>
                        <td>$<?= number_format($property['price']) ?></td>
                        <td>
                            <span class="badge bg-<?= $property['status'] === 'available' ? 'success' : 'secondary' ?>">
                                <?= ucfirst($property['status']) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($property['user_id']): ?>
                                <a href="user-edit.php?id=<?= $property['user_id'] ?>">
                                    <?= htmlspecialchars($property['owner_name']) ?>
                                </a>
                            <?php else: ?>
                                <span class="text-muted">System</span>
                            <?php endif; ?>
                        </td>
                        <td><?= date('M j, Y', strtotime($property['created_at'])) ?></td>
                        <td>
                            <a href="property-edit.php?id=<?= $property['id'] ?>" class="btn btn-sm btn-primary" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="property-view.php?id=<?= $property['id'] ?>" class="btn btn-sm btn-info" title="View" target="_blank">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="properties.php?delete=<?= $property['id'] ?>" class="btn btn-sm btn-danger" title="Delete" 
                               onclick="return confirm('Are you sure you want to delete this property? This action cannot be undone.')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
