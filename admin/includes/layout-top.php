<?php
$currentAdminPage = $currentAdminPage ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle ?? 'Admin'); ?> | <?php echo SITE_NAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<div class="admin-layout">
    <aside class="admin-sidebar">
        <h2><i class="fas fa-cog"></i> Admin Panel</h2>
        <nav class="admin-nav">
            <a href="index.php" class="<?php echo $currentAdminPage === 'dashboard' ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="#"><i class="fas fa-images"></i> Curtains (Coming Soon)</a>
            <a href="inquiries.php" class="<?php echo $currentAdminPage === 'inquiries' ? 'active' : ''; ?>">
                <i class="fas fa-envelope"></i> Inquiries
            </a>
            <a href="#"><i class="fas fa-upload"></i> Upload (Coming Soon)</a>
            <a href="../index.php"><i class="fas fa-globe"></i> View Website</a>
        </nav>
    </aside>

    <main class="admin-main">
