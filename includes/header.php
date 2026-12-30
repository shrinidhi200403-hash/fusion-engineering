<?php

$menuItems = [
    'home'      => 'Home',
    'about'     => 'About',
    'products'  => 'Products',
    'customers' => 'Customers',
    'contact'   => 'Contact'
];

?>

<header class="site-header">

    <div class="header-container">

        <!-- Company Logo -->

        <a href="index.php?page=home" class="brand-logo">

            <img src="assets/images/logo.png"
                 alt="Fusion Engineering">

        </a>

        <!-- Navigation Menu -->

        <nav class="main-nav"
             id="mainNav"
             aria-label="Main navigation">

            <?php foreach ($menuItems as $key => $label): ?>

                <?php

                $active = $page === $key ||
                    ($key === 'products' &&
                     $page === 'product-details');

                ?>

                <a href="index.php?page=<?= $key ?>"
                   class="nav-link <?= $active ? 'active' : '' ?>"
                   <?= $active ? 'aria-current="page"' : '' ?>>

                    <?= htmlspecialchars($label) ?>

                </a>

            <?php endforeach; ?>

        </nav>

        <!-- Mobile Menu Button -->

        <button class="menu-toggle"
                id="menuToggle"
                type="button"
                aria-label="Toggle navigation"
                aria-controls="mainNav"
                aria-expanded="false">

            <span></span>
            <span></span>
            <span></span>

        </button>

    </div>

</header>