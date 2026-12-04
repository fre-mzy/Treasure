<?php

require_once __DIR__ . '/config.php';

$currentPage = basename($_SERVER['PHP_SELF']);

$navigation = [
    'index.php'      => 'Home',
    'about.php'      => 'About',
    'experience.php' => 'Experience',
    'projects.php'   => 'Projects',
    'ventures.php'   => 'Ventures',
    'contact.php'    => 'Contact'
];

$pageTitle = $pageTitle ?? SITE_NAME;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#080d18">

    <meta name="description"
          content="<?= htmlspecialchars(SITE_DESCRIPTION) ?>">

    <title>
        <?= htmlspecialchars($pageTitle) ?> | <?= SITE_NAME ?>
    </title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Manrope:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<a href="#main-content" class="skip-link">
    Skip to content
</a>

<header class="site-header">

    <div class="container header-inner">

        <a href="index.php" class="brand"
           aria-label="Fremzy Tech homepage">

            <span class="brand-mark">F<span>.</span></span>

            <span class="brand-name">FREMZY TECH</span>

        </a>

        <button
            class="menu-toggle"
            type="button"
            aria-label="Open navigation menu"
            aria-expanded="false"
            aria-controls="primary-navigation"
            data-menu-toggle
        >
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav
            class="primary-nav"
            id="primary-navigation"
            aria-label="Main navigation"
            data-navigation
        >

            <?php foreach ($navigation as $file => $label): ?>

                <a
                    href="<?= htmlspecialchars($file) ?>"
                    class="nav-link <?= $currentPage === $file ? 'is-active' : '' ?>"
                    <?= $currentPage === $file ? 'aria-current="page"' : '' ?>
                >
                    <?= htmlspecialchars($label) ?>
                </a>

            <?php endforeach; ?>

        </nav>

    </div>

</header>
