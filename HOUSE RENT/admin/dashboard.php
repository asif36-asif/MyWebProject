<?php
require_once 'admin_auth.php';
requireAdminAuth();
require_once __DIR__ . '/../config/config.php';

// Handle property actions
if (isset($_POST['action'])) {
    switch ($_POST['action']) {
        case 'add_property':
            // Add new property
            $stmt = $pdo->prepare("
                INSERT INTO properties (title, description, price, location, status, created_at)
                VALUES (?, ?, ?, ?, 'available', NOW())
            ");
            $stmt->execute([
                $_POST['title'],
                $_POST['description'],
                $_POST['price'],
                $_POST['location']
            ]);
            break;

        case 'update_property':
            // Update existing property
            $stmt = $pdo->prepare("
                UPDATE properties 
                SET title = ?, description = ?, price = ?, location = ?, status = ?
                WHERE id = ?
            ");
            $stmt->execute([
                $_POST['title'],
                $_POST['description'],
                $_POST['price'],
                $_POST['location'],
                $_POST['status'],
                $_POST['id']
            ]);
            break;

        case 'delete_property':
            // Delete property
            $stmt = $pdo->prepare("DELETE FROM properties WHERE id = ?");
            $stmt->execute([$_POST['id']]);
            break;
    }
    header("Location: dashboard.php");
    exit;
}

// Get all properties
$properties = $pdo->query("SELECT * FROM properties ORDER BY created_at DESC")->fetchAll();

// Get all users
$users = $pdo->query("SELECT id, name, email, created_at FROM users")->fetchAll();

// Get statistics
$stats = [
    'total_properties' => $pdo->query("SELECT COUNT(*) FROM properties")->fetchColumn(),
    'available_properties' => $pdo->query("SELECT COUNT(*) FROM properties WHERE status = 'available'")->fetchColumn(),
    'total_users' => count($users),
    'total_bookings' => $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn(),
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - House Rental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .sidebar {
            min-height: 100vh;
            background: #343a40;
            color: white;
        }
        .sidebar a {
            color: rgba(255,255,255,.8);
            text-decoration: none;
            padding: 10px 15px;
            display: block;
        }
        .sidebar a:hover {
            background: #495057;
            color: white;
        }
        .sidebar a.active {
            background: #007bff;
            color: white;
        }
        .main-content {
            padding: 20px;
        }
        .stat-card {
            border-radius: 10px;
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .action-btns .btn {
            margin: 0 2px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 p-0 sidebar">
                <div class="p-3">
                    <h4>Admin Panel</h4>
                </div>
                <nav class="nav flex-column">
                    <a href="dashboard.php" class="active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
                    <a href="#properties" data-bs-toggle="collapse" class="collapsed">
                        <i class="bi bi-house-door me-2"></i> Properties
                    </a>
                    <div class="collapse" id="properties">
                        <a href="#addProperty" data-bs-toggle="modal" class="ps-4"><i class="bi bi-plus-circle me-2"></i> Add New</a>
                    </div>
                    <a href="users.php"><i class="bi bi-people me-2"></i> Users</a>
                    <a href="bookings.php"><i class="bi bi-calendar-check me-2"></i> Bookings</a>
                    <a href="settings.php"><i class="bi bi-gear me-2"></i> Settings</a>
                    <a href="logout.php" class="mt-5"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
                </nav>
            </div>

            <!-- Main content -->
            <div class="col-md-10 main-content">
                <h2>Dashboard Overview</h2>
                
                <!-- Stats Cards -->
                <div class="row mt-4">
                    <div class="col-md-3 mb-4">
                        <div class="card bg-primary text-white p-3 stat-card">
                            <h5>Total Properties</h5>
                            <h2><?= $stats['total_properties'] ?></h2>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="card bg-success text-white p-3 stat-card">
                            <h5>Available</h5>
                            <h2><?= $stats['available_properties'] ?></h2>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="card bg-info text-white p-3 stat-card">
                            <h5>Total Users</h5>
                            <h2><?= $stats['total_users'] ?></h2>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="card bg-warning text-white p-3 stat-card">
                            <h5>Total Bookings</h5>
                            <h2><?= $stats['total_bookings'] ?></h2>
                        </div>
                    </div>
                </div>

                <!-- Properties Table -->
                <div class="card mt-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Properties</h5>
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addProperty">
                            <i class="bi bi-plus-lg"></i> Add Property
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>Location</th>
                                        <th>Price</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($properties as $property): ?>
                                    <tr>
                                        <td><?= $property['id'] ?></td>
                                        <td><?= htmlspecialchars($property['title']) ?></td>
                                        <td><?= htmlspecialchars($property['location']) ?></td>
                                        <td>$<?= number_format($property['price'], 2) ?></td>
                                        <td>
                                            <span class="badge bg-<?= $property['status'] === 'available' ? 'success' : 'danger' ?>">
                                                <?= ucfirst($property['status']) ?>
                                            </span>
                                        </td>
                                        <td class="action-btns">
                                            <button class="btn btn-sm btn-info" 
                                                    onclick="editProperty(<?= htmlspecialchars(json_encode($property)) ?>)">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-danger" 
                                                    onclick="deleteProperty(<?= $property['id'] ?>, '<?= htmlspecialchars($property['title']) ?>')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Recent Users -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">Recent Users</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Joined</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (array_slice($users, 0, 5) as $user): ?>
                                    <tr>
                                        <td><?= $user['id'] ?></td>
                                        <td><?= htmlspecialchars($user['name']) ?></td>
                                        <td><?= htmlspecialchars($user['email']) ?></td>
                                        <td><?= date('M d, Y', strtotime($user['created_at'])) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Edit Property Modal -->
    <div class="modal fade" id="propertyModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="propertyForm" method="POST">
                    <input type="hidden" name="action" id="formAction" value="add_property">
                    <input type="hidden" name="id" id="propertyId">
                    
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle">Add New Property</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" name="title" id="title" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" id="description" rows="3" required></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Price ($)</label>
                                <input type="number" class="form-control" name="price" id="price" step="0.01" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status" id="status">
                                    <option value="available">Available</option>
                                    <option value="rented">Rented</option>
                                    <option value="maintenance">Under Maintenance</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Location</label>
                            <input type="text" class="form-control" name="location" id="location" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete <strong id="propertyName"></strong>?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        <input type="hidden" name="action" value="delete_property">
                        <input type="hidden" name="id" id="deleteId">
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Property form handling
        const propertyModal = new bootstrap.Modal(document.getElementById('propertyModal'));
        
        function editProperty(property) {
            document.getElementById('formAction').value = 'update_property';
            document.getElementById('modalTitle').textContent = 'Edit Property';
            document.getElementById('propertyId').value = property.id;
            document.getElementById('title').value = property.title;
            document.getElementById('description').value = property.description;
            document.getElementById('price').value = property.price;
            document.getElementById('location').value = property.location;
            document.getElementById('status').value = property.status;
            propertyModal.show();
        }

        function deleteProperty(id, name) {
            document.getElementById('deleteId').value = id;
            document.getElementById('propertyName').textContent = name;
            const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
            deleteModal.show();
        }

        // Show add property modal
        document.querySelectorAll('[data-bs-target="#addProperty"]').forEach(btn => {
            btn.addEventListener('click', () => {
                document.getElementById('propertyForm').reset();
                document.getElementById('formAction').value = 'add_property';
                document.getElementById('modalTitle').textContent = 'Add New Property';
                propertyModal.show();
            });
        });
    </script>
</body>
</html>