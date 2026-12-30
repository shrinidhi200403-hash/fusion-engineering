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

$products = $pdo->query(
    "SELECT * FROM products
     ORDER BY display_order ASC, id DESC"
)->fetchAll();

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Product Management | Fusion Engineering</title>

    <link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body class="dashboard-page">

<!-- SIDEBAR -->

<aside class="admin-sidebar">

    <div class="sidebar-brand">

        <img src="../assets/images/logo.png"
             alt="Fusion Engineering">

        <h2>FUSION ENGINEERING</h2>

        <p>Administration Portal</p>

    </div>

    <nav class="admin-menu">

        <a href="dashboard.php">Dashboard</a>

        <a href="products.php" class="selected">
            Products
        </a>

        <?php

        $modules = [
            'customers.php' => 'Customers',
            'reviews.php' => 'Reviews',
            'enquiries.php' => 'Enquiries'
        ];

        foreach ($modules as $file => $label):

        ?>

            <?php if (
                is_file(__DIR__ . '/' . $file) &&
                filesize(__DIR__ . '/' . $file) > 0
            ): ?>

                <a href="<?= e($file) ?>">
                    <?= e($label) ?>
                </a>

            <?php else: ?>

                <span><?= e($label) ?> — Soon</span>

            <?php endif; ?>

        <?php endforeach; ?>

        <a href="../index.php"
           target="_blank"
           rel="noopener">

            View Website

        </a>

    </nav>

    <!-- LOGOUT -->

    <form action="logout.php" method="POST">

        <input type="hidden"
               name="csrf_token"
               value="<?= e($_SESSION['csrf_token']) ?>">

        <button type="submit" class="logout-button">

            Logout

        </button>

    </form>

</aside>

<!-- MAIN CONTENT -->

<main class="admin-main">

    <header class="dashboard-header">

        <div>

            <h1>Product Management</h1>

            <p>Add, edit and manage your product catalogue.</p>

        </div>

        <a href="product-add.php" class="primary-button">

            + Add Product

        </a>

    </header>

    <!-- SUCCESS MESSAGES -->

    <?php if (isset($_GET['success'])): ?>

        <div class="success-message">

            Product saved successfully.

        </div>

    <?php endif; ?>

    <?php if (isset($_GET['deleted'])): ?>

        <div class="success-message">

            Product deleted successfully.

        </div>

    <?php endif; ?>

    <!-- PRODUCTS TABLE -->

    <div class="table-container">

        <table class="admin-table">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Image</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Actions</th>

                </tr>

            </thead>

            <tbody>

            <?php if (empty($products)): ?>

                <tr>

                    <td colspan="6" class="empty-message">

                        No products available.
                        Add your first product.

                    </td>

                </tr>

            <?php else: ?>

                <?php foreach ($products as $product): ?>

                    <tr>

                        <td>

                            <?= (int)$product['id'] ?>

                        </td>

                        <!-- PRODUCT IMAGE -->

                        <td>

                            <?php if (!empty($product['image'])): ?>

                                <img
                                    src="../<?= e($product['image']) ?>"
                                    class="product-thumbnail"
                                    alt="<?= e($product['name']) ?>">

                            <?php else: ?>

                                No Image

                            <?php endif; ?>

                        </td>

                        <!-- PRODUCT NAME -->

                        <td>

                            <?= e($product['name']) ?>

                        </td>

                        <!-- CATEGORY -->

                        <td>

                            <?= e($product['category']) ?>

                        </td>

                        <!-- STATUS -->

                        <td>

                            <?php if ($product['is_active']): ?>

                                <span class="status-active">

                                    Active

                                </span>

                            <?php else: ?>

                                <span class="status-inactive">

                                    Inactive

                                </span>

                            <?php endif; ?>

                        </td>

                        <!-- EDIT AND DELETE -->

                        <td>

                            <div class="action-buttons">

                                <a href="product-edit.php?id=<?= (int)$product['id'] ?>"
                                   class="edit-button">

                                    Edit

                                </a>

                                <form action="product-delete.php"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this product?');">

                                    <input type="hidden"
                                           name="id"
                                           value="<?= (int)$product['id'] ?>">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?= e($_SESSION['csrf_token']) ?>">

                                    <button type="submit"
                                            class="delete-button">

                                        Delete

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

    <footer class="dashboard-footer">

        &copy; <?= date('Y') ?> Fusion Engineering.
        Administration System.

    </footer>

</main>

</body>
</html>