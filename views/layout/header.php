<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Gaming CMS' ?> - Aurora</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=IBM+Plex+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/themes/aurora/assets/css/variables.css">
    <link rel="stylesheet" href="/themes/aurora/assets/css/reset.css">
    <link rel="stylesheet" href="/themes/aurora/assets/css/layout.css">
    <link rel="stylesheet" href="/themes/aurora/assets/css/components.css">
    <link rel="stylesheet" href="/themes/aurora/assets/css/pages/home.css">
    <?= $extraCss ?? '' ?>
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-inner">
                <a href="/" class="logo">Gaming<span>CMS</span></a>
                <nav class="nav-links">
                    <a href="/">Home</a>
                    <div class="dropdown">
                        <span class="dropdown-btn">Tickets <i class="fas fa-chevron-down"></i></span>
                        <div class="dropdown-menu">
                            <a href="/?page=ticket-create">Create Ticket</a>
                            <a href="/?page=ticket-view">Check Status</a>
                        </div>
                    </div>
                    <?php if (function_exists('isAdminLoggedIn') && isAdminLoggedIn()): ?>
                        <a href="/admin/">Admin</a>
                    <?php endif; ?>
                </nav>
            </div>
        </div>
    </header>
    
    <main class="main">