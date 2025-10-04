<?php
session_start();

// Initialize product array with two default products
$products = [
    ['id' => 1, 'name' => 'Laptop', 'description' => 'High-performance laptop', 'price' => 899.99, 'category' => 'Electronics'],
    ['id' => 2, 'name' => 'Headphones', 'description' => 'Noise-cancelling', 'price' => 199.99, 'category' => 'Audio']
];

// Available categories
$categories = ['Electronics', 'Clothing', 'Home', 'Books', 'Audio'];

// Error and feedback handling
$errors = [];
$successMessage = '';
$submittedData = [
    'name' => '',
    'description' => '',
    'price' => '',
    'category' => ''
];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedData = [
        'name' => trim($_POST['name'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'price' => trim($_POST['price'] ?? ''),
        'category' => trim($_POST['category'] ?? '')
    ];

    // Validation
    if ($submittedData['name'] === '') {
        $errors['name'] = "Product name is required.";
    }

    if ($submittedData['description'] === '') {
        $errors['description'] = "Description is required.";
    }

    if (!is_numeric($submittedData['price']) || floatval($submittedData['price']) <= 0) {
        $errors['price'] = "Enter a valid price.";
    }

    if (!in_array($submittedData['category'], $categories)) {
        $errors['category'] = "Select a valid category.";
    }

    // If no errors, add new product
    if (empty($errors)) {
        $newId = count($products) + 1;
        $products[] = [
            'id' => $newId,
            'name' => htmlspecialchars($submittedData['name']),
            'description' => htmlspecialchars($submittedData['description']),
            'price' => floatval($submittedData['price']),
            'category' => htmlspecialchars($submittedData['category'])
        ];

        $successMessage = "Product added successfully!";
        $submittedData = ['name' => '', 'description' => '', 'price' => '', 'category' => ''];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">Product Inventory</h2>

    <!-- Success Message -->
    <?php if ($successMessage): ?>
        <div class="alert alert-success"><?php echo $successMessage; ?></div>
    <?php endif; ?>

    <!-- General Error Alert -->
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">Please fix the errors below.</div>
    <?php endif; ?>

    <!-- Product Table -->
    <table class="table table-striped mb-5">
        <thead>
        <tr>
            <th>ID</th><th>Name</th><th>Description</th><th>Price ($)</th><th>Category</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><?php echo htmlspecialchars($product['id']); ?></td>
                <td><?php echo htmlspecialchars($product['name']); ?></td>
                <td><?php echo htmlspecialchars($product['description']); ?></td>
                <td><?php echo number_format($product['price'], 2); ?></td>
                <td><?php echo htmlspecialchars($product['category']); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Product Form -->
    <form method="POST" class="card p-4 shadow-sm bg-white">
        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($submittedData['name']); ?>">
            <div class="invalid-feedback"><?php echo $errors['name'] ?? ''; ?></div>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control <?php echo isset($errors['description']) ? 'is-invalid' : ''; ?>"><?php echo htmlspecialchars($submittedData['description']); ?></textarea>
            <div class="invalid-feedback"><?php echo $errors['description'] ?? ''; ?></div>
        </div>

        <div class="mb-3">
            <label class="form-label">Price ($)</label>
            <input type="text" name="price" class="form-control <?php echo isset($errors['price']) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($submittedData['price']); ?>">
            <div class="invalid-feedback"><?php echo $errors['price'] ?? ''; ?></div>
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category" class="form-select <?php echo isset($errors['category']) ? 'is-invalid' : ''; ?>">
                <option value="">Select a category</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat; ?>" <?php echo $submittedData['category'] === $cat ? 'selected' : ''; ?>>
                        <?php echo $cat; ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <div class="invalid-feedback"><?php echo $errors['category'] ?? ''; ?></div>
        </div>

        <button type="submit" class="btn btn-primary">Add Product</button>
    </form>
</div>
</body>
</html>
