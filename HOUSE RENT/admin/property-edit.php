<?php
require_once __DIR__ . '/includes/header.php';

$property = [
    'id' => '',
    'title' => '',
    'description' => '',
    'type' => 'apartment',
    'price' => '',
    'address' => '',
    'city' => '',
    'state' => '',
    'zip_code' => '',
    'bedrooms' => 1,
    'bathrooms' => 1,
    'area' => '',
    'status' => 'available',
    'is_featured' => 0,
    'user_id' => ''
];

$images = [];
$is_edit = false;

// Check if editing existing property
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $is_edit = true;
    $property_id = (int)$_GET['id'];
    
    // Get property data
    $stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ?");
    $stmt->execute([$property_id]);
    $property = $stmt->fetch();
    
    if (!$property) {
        $_SESSION['error'] = 'Property not found';
        redirect('properties.php');
    }
    
    // Get property images
    $stmt = $pdo->prepare("SELECT * FROM property_images WHERE property_id = ?");
    $stmt->execute([$property_id]);
    $images = $stmt->fetchAll();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize input
    $property = array_merge($property, [
        'title' => trim($_POST['title'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'type' => $_POST['type'] ?? 'apartment',
        'price' => (float)($_POST['price'] ?? 0),
        'address' => trim($_POST['address'] ?? ''),
        'city' => trim($_POST['city'] ?? ''),
        'state' => trim($_POST['state'] ?? ''),
        'zip_code' => trim($_POST['zip_code'] ?? ''),
        'bedrooms' => (int)($_POST['bedrooms'] ?? 1),
        'bathrooms' => (int)($_POST['bathrooms'] ?? 1),
        'area' => (int)($_POST['area'] ?? 0),
        'status' => $_POST['status'] ?? 'available',
        'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
        'user_id' => $_POST['user_id'] ?? null
    ]);
    
    // Basic validation
    $errors = [];
    if (empty($property['title'])) {
        $errors[] = 'Title is required';
    }
    if (empty($property['address'])) {
        $errors[] = 'Address is required';
    }
    if ($property['price'] <= 0) {
        $errors[] = 'Price must be greater than 0';
    }
    
    if (empty($errors)) {
        try {
            $pdo->beginTransaction();
            
            if ($is_edit) {
                // Update existing property
                $stmt = $pdo->prepare("
                    UPDATE properties SET 
                        title = ?, description = ?, type = ?, price = ?, 
                        address = ?, city = ?, state = ?, zip_code = ?,
                        bedrooms = ?, bathrooms = ?, area = ?, status = ?,
                        is_featured = ?, user_id = ?, updated_at = NOW()
                    WHERE id = ?
                ");
                
                $stmt->execute([
                    $property['title'], $property['description'], $property['type'], $property['price'],
                    $property['address'], $property['city'], $property['state'], $property['zip_code'],
                    $property['bedrooms'], $property['bathrooms'], $property['area'], $property['status'],
                    $property['is_featured'], $property['user_id'], $property_id
                ]);
                
                $message = 'Property updated successfully';
            } else {
                // Insert new property
                $stmt = $pdo->prepare("
                    INSERT INTO properties (
                        title, description, type, price, address, city, state, zip_code,
                        bedrooms, bathrooms, area, status, is_featured, user_id, created_at, updated_at
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
                </tr>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
