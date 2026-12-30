<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../config/db.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$id = (int)($_GET['id'] ?? 0);
$error = "";

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    http_response_code(404);
    exit("Product not found.");
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $specification = trim($_POST['specification'] ?? '');
    $displayOrder = max(0, (int)($_POST['display_order'] ?? 0));
    $isActive = isset($_POST['is_active']) ? 1 : 0;

    $imagePath = $product['image'];
    $uploadedFile = null;

    if (!hash_equals(
        $_SESSION['csrf_token'],
        $_POST['csrf_token'] ?? ''
    )) {
        $error = "Invalid request.";

    } elseif ($name === '' || $category === '') {
        $error = "Name and category are required.";

    } elseif (mb_strlen($name) > 150 ||
              mb_strlen($category) > 100) {
        $error = "Name or category is too long.";

    } else {

        if (isset($_FILES['image']) &&
            $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {

            $file = $_FILES['image'];

            $allowed = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if ($file['error'] !== UPLOAD_ERR_OK ||
                $file['size'] > 5 * 1024 * 1024) {

                $error = "Invalid upload or image exceeds 5 MB.";

            } else {

                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($file['tmp_name']);

                if (!isset($allowed[$mime]) ||
                    !getimagesize($file['tmp_name'])) {

                    $error = "Only valid JPG, PNG and WEBP images are allowed.";

                } else {

                    $filename = bin2hex(random_bytes(16))
                        . '.' . $allowed[$mime];

                    $directory =
                        __DIR__ . '/../assets/images/products/';

                    if (!is_dir($directory)) {
                        mkdir($directory, 0755, true);
                    }

                    $destination = $directory . $filename;

                    if (move_uploaded_file(
                        $file['tmp_name'],
                        $destination
                    )) {
                        $uploadedFile = $destination;
                        $imagePath =
                            'assets/images/products/' . $filename;
                    } else {
                        $error = "Unable to upload image.";
                    }
                }
            }
        }

        if ($error === '') {

            try {

                $stmt = $pdo->prepare(
                    "UPDATE products SET
                        name = ?,
                        category = ?,
                        description = ?,
                        specification = ?,
                        image = ?,
                        display_order = ?,
                        is_active = ?
                     WHERE id = ?"
                );

                $stmt->execute([
                    $name,
                    $category,
                    $description,
                    $specification,
                    $imagePath,
                    $displayOrder,
                    $isActive,
                    $id
                ]);

                header("Location: products.php?success=1");
                exit;

            } catch (PDOException $ex) {

                if ($uploadedFile && is_file($uploadedFile)) {
                    unlink($uploadedFile);
                }

                error_log($ex->getMessage());
                $error = "Unable to update product.";
            }
        }
    }

    $product['name'] = $name;
    $product['category'] = $category;
    $product['description'] = $description;
    $product['specification'] = $specification;
    $product['display_order'] = $displayOrder;
    $product['is_active'] = $isActive;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Product | Fusion Engineering</title>

    <link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body class="dashboard-page">

<aside class="admin-sidebar">

    <div class="sidebar-brand">
        <img src="../assets/images/logo.png"
             alt="Fusion Engineering">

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
            <h1>Edit Product</h1>
            <p>Update product information and image.</p>
        </div>

        <a href="products.php" class="secondary-button">
            Back to Products
        </a>

    </header>

    <div class="admin-form-card">

        <?php if ($error): ?>
            <div class="error-message">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST"
              enctype="multipart/form-data"
              class="admin-form">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e($_SESSION['csrf_token']) ?>">

            <label>Product Name</label>

            <input type="text"
                   name="name"
                   maxlength="150"
                   value="<?= e($product['name']) ?>"
                   required>

            <label>Category</label>

            <input type="text"
                   name="category"
                   maxlength="100"
                   value="<?= e($product['category']) ?>"
                   required>

            <label>Product Description</label>

            <textarea name="description"
                      rows="5"><?= e($product['description']) ?></textarea>

            <label>Technical Specification</label>

            <textarea name="specification"
                      rows="5"><?= e($product['specification']) ?></textarea>

            <label>Current Image</label>

            <?php if (!empty($product['image'])): ?>

                <img src="../<?= e($product['image']) ?>"
                     alt="Current product image"
                     class="product-thumbnail">

            <?php else: ?>

                <small>No image uploaded.</small>

            <?php endif; ?>

            <label>Change Image</label>

            <input type="file"
                   name="image"
                   accept="image/jpeg,image/png,image/webp">

            <small>
                Leave empty to keep the existing image.
                Maximum 5 MB.
            </small>

            <label>Display Order</label>

            <input type="number"
                   name="display_order"
                   min="0"
                   value="<?= (int)$product['display_order'] ?>">

            <label class="checkbox-label">

                <input type="checkbox"
                       name="is_active"
                       value="1"
                       <?= $product['is_active'] ? 'checked' : '' ?>>

                Active — Display on website

            </label>

            <div class="form-actions">

                <button type="submit" class="primary-button">
                    Update Product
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