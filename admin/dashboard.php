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

// Dashboard counts

$products = $pdo->query(
    "SELECT COUNT(*) FROM products"
)->fetchColumn();

$activeProducts = $pdo->query(
    "SELECT COUNT(*) FROM products WHERE is_active = 1"
)->fetchColumn();

$customers = $pdo->query(
    "SELECT COUNT(*) FROM customers"
)->fetchColumn();

$reviews = $pdo->query(
    "SELECT COUNT(*) FROM reviews"
)->fetchColumn();

$pendingReviews = $pdo->query(
    "SELECT COUNT(*) FROM reviews WHERE is_approved = 0"
)->fetchColumn();

$enquiries = $pdo->query(
    "SELECT COUNT(*) FROM enquiries"
)->fetchColumn();

$newEnquiries = $pdo->query(
    "SELECT COUNT(*) FROM enquiries WHERE is_read = 0"
)->fetchColumn();

// Recent enquiries

$recentEnquiries = $pdo->query(
    "SELECT * FROM enquiries
     ORDER BY created_at DESC, id DESC LIMIT 5"
)->fetchAll();

// Recent reviews

$recentReviews = $pdo->query(
    "SELECT * FROM reviews
     ORDER BY created_at DESC, id DESC LIMIT 5"
)->fetchAll();

function e($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

// Navigation links

function moduleLink($file, $label) {

    if (
        is_file(__DIR__ . '/' . $file) &&
        filesize(__DIR__ . '/' . $file) > 0
    ) {
        return '<a href="' . e($file) . '">' .
               e($label) . '</a>';
    }

    return '<span title="Module under development">' .
           e($label) . ' — Soon</span>';
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | Fusion Engineering</title>

    <link rel="stylesheet"
          href="../assets/css/admin.css">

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

        <a href="dashboard.php" class="selected">
            Dashboard
        </a>

        <?= moduleLink('products.php', 'Products') ?>

        <?= moduleLink('customers.php', 'Customers') ?>

        <?= moduleLink('reviews.php', 'Reviews') ?>

        <?= moduleLink('enquiries.php', 'Enquiries') ?>

        <a href="../index.php"
           target="_blank"
           rel="noopener">

            View Website

        </a>

    </nav>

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

            <h1>Dashboard Overview</h1>

            <p>
                Manage your website content and
                business activities.
            </p>

        </div>

        <div class="admin-profile">

            <strong>
                Welcome, <?= e($_SESSION['admin_username']) ?>
            </strong>

            <small>Administrator</small>

        </div>

    </header>

    <!-- STATISTICS -->

    <section class="dashboard-grid">

        <div class="stat-card">

            <h3>Total Products</h3>

            <h2><?= (int)$products ?></h2>

            <p><?= (int)$activeProducts ?> active products</p>

            <div class="stat-link">
                <?= moduleLink('products.php', 'Manage Products') ?>
            </div>

        </div>

        <div class="stat-card">

            <h3>Total Customers</h3>

            <h2><?= (int)$customers ?></h2>

            <p>Customer portfolio</p>

            <div class="stat-link">
                <?= moduleLink('customers.php', 'Manage Customers') ?>
            </div>

        </div>

        <div class="stat-card">

            <h3>Customer Reviews</h3>

            <h2><?= (int)$reviews ?></h2>

            <p><?= (int)$pendingReviews ?> pending approval</p>

            <div class="stat-link">
                <?= moduleLink('reviews.php', 'Manage Reviews') ?>
            </div>

        </div>

        <div class="stat-card">

            <h3>Total Enquiries</h3>

            <h2><?= (int)$enquiries ?></h2>

            <p><?= (int)$newEnquiries ?> unread enquiries</p>

            <div class="stat-link">
                <?= moduleLink('enquiries.php', 'View Enquiries') ?>
            </div>

        </div>

    </section>

    <!-- QUICK ACTIONS -->

    <section class="dashboard-section">

        <h2>Quick Actions</h2>

        <p class="section-description">
            Quickly manage your website content.
        </p>

        <div class="quick-actions">

            <?= moduleLink('product-add.php', '+ Add Product') ?>

            <?= moduleLink('customer-add.php', '+ Add Customer') ?>

            <?= moduleLink('reviews.php', 'Manage Reviews') ?>

            <?= moduleLink('enquiries.php', 'View Enquiries') ?>

        </div>

    </section>

    <!-- RECENT ENQUIRIES -->

    <section class="dashboard-section">

        <div class="section-heading">

            <h2>Recent Enquiries</h2>

            <?= moduleLink('enquiries.php', 'View All') ?>

        </div>

        <div class="table-container">

            <table class="admin-table">

                <thead>

                    <tr>
                        <th>Name</th>
                        <th>Company</th>
                        <th>Service</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>

                </thead>

                <tbody>

                <?php if (empty($recentEnquiries)): ?>

                    <tr>

                        <td colspan="5" class="empty-message">

                            No enquiries received yet.

                        </td>

                    </tr>

                <?php else: ?>

                    <?php foreach ($recentEnquiries as $item): ?>

                        <tr>

                            <td><?= e($item['name']) ?></td>

                            <td><?= e($item['company_name'] ?: '-') ?></td>

                            <td><?= e($item['service'] ?: '-') ?></td>

                            <td>
                                <?= e(date(
                                    'd M Y',
                                    strtotime($item['created_at'])
                                )) ?>
                            </td>

                            <td>

                                <?php if ($item['is_read']): ?>

                                    <span class="status-active">
                                        Read
                                    </span>

                                <?php else: ?>

                                    <span class="status-pending">
                                        New
                                    </span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

    <!-- RECENT REVIEWS -->

    <section class="dashboard-section">

        <div class="section-heading">

            <h2>Recent Customer Reviews</h2>

            <?= moduleLink('reviews.php', 'View All') ?>

        </div>

        <div class="table-container">

            <table class="admin-table">

                <thead>

                    <tr>
                        <th>Customer</th>
                        <th>Company</th>
                        <th>Rating</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>

                </thead>

                <tbody>

                <?php if (empty($recentReviews)): ?>

                    <tr>

                        <td colspan="5" class="empty-message">

                            No customer reviews received yet.

                        </td>

                    </tr>

                <?php else: ?>

                    <?php foreach ($recentReviews as $item): ?>

                        <tr>

                            <td><?= e($item['name']) ?></td>

                            <td><?= e($item['company_name'] ?: '-') ?></td>

                            <td class="review-stars">

                                <?= str_repeat(
                                    '★',
                                    max(0, min(5, (int)$item['rating']))
                                ) ?>

                                <?= (int)$item['rating'] ?>/5

                            </td>

                            <td>

                                <?= e(date(
                                    'd M Y',
                                    strtotime($item['created_at'])
                                )) ?>

                            </td>

                            <td>

                                <?php if ($item['is_approved']): ?>

                                    <span class="status-active">

                                        Approved

                                    </span>

                                <?php else: ?>

                                    <span class="status-pending">

                                        Pending

                                    </span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

    <footer class="dashboard-footer">

        &copy; <?= date('Y') ?> Fusion Engineering.
        Administration System.

    </footer>

</main>

</body>
</html>