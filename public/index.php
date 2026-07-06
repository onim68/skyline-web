<?php
// Determine requested page
$page = $_GET['page'] ?? 'home';

// Allowed pages
$allowedPages = [
    'home',
    'about',
    'set-texts',
    'services',
    'gallery',
    'bookings',
    'contact'
];

// Security check – prevent loading random files
if (!in_array($page, $allowedPages, true)) {
    $page = 'home';
}

// Resolve file path
$viewPath = __DIR__ . "/../app/views/pages/{$page}.php";

// If page file does not exist, fallback to home
if (!file_exists($viewPath)) {
    $viewPath = __DIR__ . "/../app/views/pages/home.php";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skyline Theatre Production</title>
    <meta name="description" content="Skyline Theatre Production - Set Text Performances, Revision Workshops and Drama Clinics for Schools.">
    
    <!-- Styles -->
    <link rel="stylesheet"  href="/assets/css/style.css">
</head>
<body>

    <!-- Header / Navigation -->
    <?php include __DIR__ . '/../app/views/layout/header.php'; ?>

    <!-- Main Content Area -->
    <div class="page-wrap">
        <div class="container">
            <?php include $viewPath; ?>
        </div>
    </div>

</body>
</html>