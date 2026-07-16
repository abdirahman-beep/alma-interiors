<?php
/**
 * Alma Interiors — Admin Inquiries
 */
$pageTitle = 'Customer Inquiries';
$currentAdminPage = 'inquiries';

require_once __DIR__ . '/../php/config.php';
require_once __DIR__ . '/../php/db.php';

$db = getDB();
$inquiries = [];
$dbError = null;
$notice = null;

if (!$db) {
    $dbError = 'Database is not connected. Start the database with start-database.bat, then refresh this page.';
} else {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_read'])) {
        $inquiryId = (int) ($_POST['inquiry_id'] ?? 0);
        if ($inquiryId > 0) {
            try {
                $stmt = $db->prepare('UPDATE contact_submissions SET is_read = 1 WHERE id = :id');
                $stmt->execute([':id' => $inquiryId]);
                $notice = 'Inquiry marked as read.';
            } catch (PDOException $e) {
                $dbError = 'Could not update inquiry.';
            }
        }
    }

    try {
        $stmt = $db->query(
            'SELECT id, full_name, phone, email, location, service_needed, visit_time, message, created_at, is_read
             FROM contact_submissions
             ORDER BY created_at DESC'
        );
        $inquiries = $stmt->fetchAll();
    } catch (PDOException $e) {
        $dbError = 'Could not load inquiries.';
    }
}

$unreadCount = count(array_filter($inquiries, fn($row) => !(int) $row['is_read']));

require __DIR__ . '/includes/layout-top.php';
?>

<h1 style="margin-bottom:8px;">Customer Inquiries</h1>
<p style="color:var(--text-light);margin-bottom:32px;">
    Messages sent through the contact form appear here.
    <?php if ($unreadCount > 0): ?>
        <strong><?php echo $unreadCount; ?> unread</strong>
    <?php endif; ?>
</p>

<?php if ($notice): ?>
<div class="admin-alert admin-alert-success"><?php echo htmlspecialchars($notice); ?></div>
<?php endif; ?>

<?php if ($dbError): ?>
<div class="admin-alert admin-alert-error"><?php echo htmlspecialchars($dbError); ?></div>
<?php elseif (empty($inquiries)): ?>
<div class="admin-card">
    <p style="color:var(--text-light);margin:0;">No inquiries yet. When someone submits the contact form, their message will show up here.</p>
</div>
<?php else: ?>
<div class="inquiry-list">
    <?php foreach ($inquiries as $inquiry): ?>
    <article class="inquiry-card <?php echo (int) $inquiry['is_read'] ? 'is-read' : 'is-unread'; ?>">
        <div class="inquiry-card-header">
            <div>
                <h3><?php echo htmlspecialchars($inquiry['full_name']); ?></h3>
                <p class="inquiry-meta">
                    <?php echo date('M j, Y \a\t g:i A', strtotime($inquiry['created_at'])); ?>
                    · <?php echo htmlspecialchars($inquiry['service_needed']); ?>
                </p>
            </div>
            <?php if (!(int) $inquiry['is_read']): ?>
            <span class="inquiry-badge">New</span>
            <?php else: ?>
            <span class="inquiry-badge inquiry-badge-read">Read</span>
            <?php endif; ?>
        </div>

        <div class="inquiry-details">
            <div class="inquiry-detail">
                <span>Phone</span>
                <a href="tel:<?php echo htmlspecialchars($inquiry['phone']); ?>"><?php echo htmlspecialchars($inquiry['phone']); ?></a>
            </div>
            <div class="inquiry-detail">
                <span>Email</span>
                <a href="mailto:<?php echo htmlspecialchars($inquiry['email']); ?>"><?php echo htmlspecialchars($inquiry['email']); ?></a>
            </div>
            <div class="inquiry-detail">
                <span>Location</span>
                <strong><?php echo htmlspecialchars($inquiry['location']); ?></strong>
            </div>
            <div class="inquiry-detail">
                <span>Site Visit Time</span>
                <strong><?php echo htmlspecialchars($inquiry['visit_time'] ?? 'Not specified'); ?></strong>
            </div>
        </div>

        <div class="inquiry-message">
            <span>Message</span>
            <p><?php echo nl2br(htmlspecialchars($inquiry['message'])); ?></p>
        </div>

        <?php if (!(int) $inquiry['is_read']): ?>
        <form method="post" class="inquiry-actions">
            <input type="hidden" name="inquiry_id" value="<?php echo (int) $inquiry['id']; ?>">
            <button type="submit" name="mark_read" value="1" class="admin-btn">Mark as Read</button>
        </form>
        <?php endif; ?>
    </article>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php require __DIR__ . '/includes/layout-bottom.php'; ?>
