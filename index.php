<?php

// Allowed Website Pages

$allowedPages = [
    'home',
    'about',
    'products',
    'customers',
    'contact',
    'product-details'
];

// Get Current Page

$page = $_GET['page'] ?? 'home';

if (!is_string($page) || !in_array($page, $allowedPages, true)) {
    $page = 'home';
}

$pageTitle = ucwords(str_replace('-', ' ', $page));

// Automatic CSS & JavaScript Version

function assetVersion($path)
{
    $file = __DIR__ . '/' . $path;

    if (is_file($file)) {
        return filemtime($file);
    }

    return 1;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($pageTitle) ?> | Fusion Engineering
    </title>

    <!-- Global CSS -->

    <link rel="stylesheet"
          href="assets/css/style.css?v=<?= assetVersion('assets/css/style.css') ?>">

    <!-- Header CSS -->

    <link rel="stylesheet"
          href="assets/css/header.css?v=<?= assetVersion('assets/css/header.css') ?>">

    <!-- Home CSS -->

    <link rel="stylesheet"
          href="assets/css/home.css?v=<?= assetVersion('assets/css/home.css') ?>">

    <!-- Footer CSS -->

    <link rel="stylesheet"
          href="assets/css/footer.css?v=<?= assetVersion('assets/css/footer.css') ?>">

</head>

<body>

    <!-- HEADER -->

    <?php include __DIR__ . '/includes/header.php'; ?>


    <!-- MAIN CONTENT -->

    <main id="main-content">

        <?php include __DIR__ . '/pages/' . $page . '.php'; ?>

    </main>


    <!-- FOOTER -->

    <?php include __DIR__ . '/includes/footer.php'; ?>


    <!-- JAVASCRIPT -->

    <script src="assets/js/main.js?v=<?= assetVersion('assets/js/main.js') ?>"
            defer>
    </script>

</body>

</html>