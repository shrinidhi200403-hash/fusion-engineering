<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../config/db.php';

$error = "";

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $specification = trim($_POST['specification'] ?? '');

    $displayOrder = max(0, (int)($_POST['display_order'] ?? 0));

    $isActive = isset($_POST['is_active']) ? 1 : 0;

    $imagePath = null;
    $uploadedFile = null;

    if (!hash_equals(
        $_SESSION['csrf_token'],
        $_POST['csrf_token'] ?? ''
    )) {

        $error = "Invalid request.";

    } elseif ($name === '' || $category === '') {

        $error = "Product name and category are required.";

    } elseif (
        mb_strlen($name) > 150 ||
        mb_strlen($category) > 100
    ) {

        $error = "Product name or category is too long.";

    } else {

        if (
            isset($_FILES['image']) &&
            $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE
        ) {

            $file = $_FILES['image'];

            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if ($file['error'] !== UPLOAD_ERR_OK) {

                $error = "Image upload failed.";

            } elseif ($file['size'] > 5 * 1024 * 1024) {

                $error = "Image size must be below 5 MB.";

            } else {

                $finfo = new finfo(FILEINFO_MIME_TYPE);

                $mimeType = $finfo->file($file['tmp_name']);

                if (
                    !isset($allowedTypes[$mimeType]) ||
                    !getimagesize($file['tmp_name'])
                ) {

                    $error = "Only valid JPG, PNG and WEBP images are allowed.";

                } else {

                    $fileName = bin2hex(random_bytes(16))
                        . '.' . $allowedTypes[$mimeType];

                    $uploadDirectory =
                        __DIR__ . '/../assets/images/products/';

                    if (!is_dir($uploadDirectory)) {
                        mkdir($uploadDirectory, 0755, true);
                    }

                    $destination = $uploadDirectory . $fileName;

                    if (move_uploaded_file(
                        $file['tmp_name'],
                        $destination
                    )) {

                        $uploadedFile = $destination;

                        $imagePath =
                            'assets/images/products/' . $fileName;

                    } else {

                        $error = "Unable to save image.";

                    }
                }
            }
        }

        if ($error === '') {

            try {

                $stmt = $pdo->prepare(
                    "INSERT INTO products
                    (
                        name,
                        category,
                        description,
                        specification,
                        image,
                        display_order,
                        is_active
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?)"
                );

                $stmt->execute([
                    $name,
                    $category,
                    $description,
                    $specification,
                    $imagePath,
                    $displayOrder,
                    $isActive
                ]);

                header("Location: products.php?success=1");
                exit;

            } catch (PDOException $e) {

                if ($uploadedFile && is_file($uploadedFile)) {
                    unlink($uploadedFile);
                }

                error_log($e->getMessage());

                $error = "Unable to save product.";

            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Add Product | Fusion Engineering</title>

    <link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body class="dashboard-page">

<aside class="admin-sidebar">

    <div class="sidebar-brand">

        <img src="../assets/images/logo.png" alt="Fusion Engineering">

        <h2>FUSION ENGINEERING</h2>

        <p>Admin Portal</p>

    </div>

    <nav class="admin-menu">

        <a href="dashboard.php">Dashboard</a>

        <a href="products.php" class="selected">Products</a>

    </nav>

</aside>

<main class="admin-main">

    <header class="dashboard-header">

        <div>
            <h1>Add New Product</h1>
            <p>Enter product information and upload an image.</p>
        </div>

        <a href="products.php" class="secondary-button">
            Back to Products
        </a>

    </header>

    <div class="admin-form-card">

        <?php if ($error): ?>

            <div class="error-message">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data"
              class="admin-form">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= htmlspecialchars(
                       $_SESSION['csrf_token']
                   ) ?>">

            <label>Product Name</label>

            <input type="text"
                   name="name"
                   maxlength="150"
                   placeholder="Enter product name"
                   required>

            <label>Category</label>

            <input type="text"
                   name="category"
                   maxlength="100"
                   placeholder="Enter product category"
                   required>

            <label>Product Description</label>

            <textarea name="description"
                      rows="5"
                      placeholder="Enter product description"></textarea>

            <label>Technical Specification</label>

            <textarea name="specification"
                      rows="5"
                      placeholder="Enter technical specifications"></textarea>

            <label>Product Image</label>

            <input type="file"
                   name="image"
                   accept="image/jpeg,image/png,image/webp">

            <small>JPG, PNG, WEBP — Maximum 5 MB</small>

            <label>Display Order</label>

            <input type="number"
                   name="display_order"
                   min="0"
                   value="0">

            <label class="checkbox-label">

                <input type="checkbox"
                       name="is_active"
                       value="1"
                       checked>

                Active — Display on website

            </label>

            <div class="form-actions">

                <button type="submit" class="primary-button">
                    Save Product
                </button>

                <a href="products.php" class="secondary-button">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</main>

</body>
</html>