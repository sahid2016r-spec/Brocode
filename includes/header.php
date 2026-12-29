<?php
$titles = [
    'home' => 'Custom Websites & POS Systems',
    'websites' => 'Custom Website Development',
    'pos' => 'Custom POS Systems',
    'work' => 'Explore Our Design Concepts',
    'about' => 'A Little About Bro Code',
    'contact' => 'Let’s Build Something Together',
    'privacy' => 'Privacy Policy',
];
$descriptions = [
    'home' => 'Bro Code creates custom websites and POS systems built around your business. Explore thoughtful design, practical features, and a personal development process.',
    'websites' => 'Explore custom business websites, online stores, and web applications from Bro Code. Plan a website that fits your business.',
    'pos' => 'Explore a custom POS solution for your store, restaurant, or business. Try the interactive sample checkout and discuss your workflow with Bro Code.',
    'work' => 'Explore Bro Code website and POS design concepts for retail, hospitality, and service businesses.',
    'about' => 'Learn how Bro Code approaches custom website and POS development, from the first conversation to launch and support.',
    'contact' => 'Tell Bro Code about your custom website or POS project. Send a project enquiry with your requirements and preferred budget.',
    'privacy' => 'How Bro Code handles information submitted through the website enquiry form.',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($titles[$page]) ?> | Bro Code</title>
<meta name="description" content="<?= e($descriptions[$page]) ?>">
<meta name="theme-color" content="#f4f6fb">
<meta property="og:title" content="<?= e($titles[$page]) ?> | Bro Code"><meta property="og:description" content="<?= e($descriptions[$page]) ?>"><meta property="og:type" content="website">
<?php if ($config['site_url']): $canonical = $config['site_url'] . '/' . ($page === 'home' ? '' : $page . '.php'); ?>
<link rel="canonical" href="<?= e($canonical) ?>"><meta property="og:url" content="<?= e($canonical) ?>"><meta property="og:image" content="<?= e($config['site_url']) ?>/assets/logo.png">
<?php endif; ?>
<link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
<script src="assets/theme.js?v=1"></script>
<link rel="stylesheet" href="assets/style.css?v=1"><link rel="stylesheet" href="assets/theme.css?v=1"><script src="assets/app.js?v=1" defer></script>
</head>
<body class="page-<?= e($page) ?>">
<a href="#main" class="skip-link">Skip to content</a>
<header class="site-header"><div class="container nav-wrap">
<a class="brand" href="index.php" aria-label="Bro Code home"><img src="assets/logo.png" width="290" height="80" alt="Bro Code — Website Development"></a>
<button class="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false" aria-controls="main-nav"><?= icon('menu') ?></button>
<nav id="main-nav" aria-label="Main navigation">
<?php foreach (['home' => 'Home', 'websites' => 'Websites', 'pos' => 'POS systems', 'work' => 'Our concepts', 'about' => 'About us'] as $key => $label): ?>
<a href="<?= $key === 'home' ? 'index' : $key ?>.php" <?= $page === $key ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
<?php endforeach; ?>
<a href="contact.php" class="button button-small">Let’s talk <?= icon('diagonal') ?></a>
</nav><button class="theme-toggle" type="button" aria-label="Switch to night mode" aria-pressed="false" hidden><svg class="icon theme-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M20.5 14.5A9 9 0 0 1 9.5 3.5a9 9 0 1 0 11 11Z"/></svg><svg class="icon theme-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5m11 11L19 19M5 19l1.5-1.5m11-11L19 5"/></svg><span class="theme-label">Night</span></button></div></header>
<main id="main">
