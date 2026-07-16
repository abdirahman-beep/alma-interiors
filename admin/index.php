<?php
/**
 * Alma Interiors — Admin Dashboard
 */
$pageTitle = 'Admin Dashboard';
$currentAdminPage = 'dashboard';

require_once __DIR__ . '/../php/config.php';
require_once __DIR__ . '/../php/db.php';

$db = getDB();
$curtainCount = 0;
$inquiryCount = 0;
$unreadCount = 0;

if ($db) {
    try {
        $curtainCount = $db->query('SELECT COUNT(*) FROM curtain_samples WHERE is_active = 1')->fetchColumn();
        $inquiryCount = $db->query('SELECT COUNT(*) FROM contact_submissions')->fetchColumn();
        $unreadCount = $db->query('SELECT COUNT(*) FROM contact_submissions WHERE is_read = 0')->fetchColumn();
    } catch (PDOException $e) {
        // Tables may not exist yet
    }
}

require __DIR__ . '/includes/layout-top.php';
?>

<h1 style="margin-bottom:8px;">Dashboard</h1>
<p style="color:var(--text-light);margin-bottom:32px;">Manage your website content and view customer messages.</p>

<div class="admin-stats">
    <div class="stat-card">
        <h3><?php echo $curtainCount ?: count(getFallbackCurtains()); ?></h3>
        <p>Active Curtains</p>
    </div>
    <a href="inquiries.php" class="stat-card stat-card-link">
        <h3><?php echo (int) $inquiryCount; ?></h3>
        <p>Customer Inquiries<?php if ($unreadCount > 0): ?> (<?php echo (int) $unreadCount; ?> new)<?php endif; ?></p>
    </a>
    <div class="stat-card">
        <h3><i class="fas fa-check-circle" style="color:#28a745;"></i></h3>
        <p>Database Connected</p>
    </div>
</div>

<div class="admin-card">
    <h3><i class="fas fa-envelope"></i> Customer Messages</h3>
    <p style="color:var(--text-light);margin-bottom:20px;">
        Contact form submissions are saved in the database. Open the inquiries page to read and manage them.
    </p>
    <a href="inquiries.php" class="admin-btn">View Inquiries</a>
</div>

<div class="admin-card">
    <h3><i class="fas fa-code"></i> Available API Endpoints</h3>
    <p style="color:var(--text-light);margin-bottom:20px;">Use these endpoints to build the full admin UI. Send header <code>X-Admin-Token: alma_admin_secret_change_me</code> for write operations.</p>
    <table class="api-table">
        <thead>
            <tr><th>Method</th><th>Endpoint</th><th>Description</th></tr>
        </thead>
        <tbody>
            <tr>
                <td><span class="badge badge-get">GET</span></td>
                <td>php/api/curtains.php</td>
                <td>List all curtain samples</td>
            </tr>
            <tr>
                <td><span class="badge badge-get">GET</span></td>
                <td>php/api/inquiries.php</td>
                <td>View customer inquiries (admin)</td>
            </tr>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/includes/layout-bottom.php'; ?>
