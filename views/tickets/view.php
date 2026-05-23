<?php
$token = $data['token'] ?? '';
$ticket = $data['ticket'] ?? null;
$error = $data['error'] ?? null;
$replies = $data['replies'] ?? [];
$formData = $data['formData'] ?? [];
?>

<link rel="stylesheet" href="/themes/aurora/assets/css/pages/ticket-view.css">

<div class="container-sm">
    <div class="section">
        <?php if (empty($token) && !$ticket && !$error): ?>
            <div class="form-card">
                <h1>Check Ticket Status</h1>
                <p class="text-muted">Enter your token to check the status of your ticket.</p>
                
                <form method="GET" action="/">
                    <input type="hidden" name="page" value="ticket-view">
                    <div class="form-group">
                        <label class="form-label">Ticket Token</label>
                        <input type="text" name="token" class="form-input" placeholder="Enter your token (e.g., TK-XXXXXX)" required>
                        <div class="form-hint">The token you received when creating the ticket</div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Check Status</button>
                </form>
            </div>
        
        <?php elseif ($error): ?>
            <div class="alert-error">
                <i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?>
            </div>
            <div class="form-card" style="margin-top: 20px;">
                <form method="GET" action="/">
                    <input type="hidden" name="page" value="ticket-view">
                    <div class="form-group">
                        <label class="form-label">Try again with your token</label>
                        <input type="text" name="token" class="form-input" placeholder="Enter your token" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Check Status</button>
                </form>
            </div>
        
        <?php elseif ($ticket): ?>
            <div class="status-header">
                <h1>Ticket #<?= $ticket['id'] ?> - <?= htmlspecialchars($ticket['subject']) ?></h1>
                <?php
                $badgeClass = '';
                if ($ticket['status'] == 'open') $badgeClass = 'badge-open';
                elseif ($ticket['status'] == 'in_progress') $badgeClass = 'badge-progress';
                else $badgeClass = 'badge-closed';
                ?>
                <span class="badge <?= $badgeClass ?>"><?= ucfirst(str_replace('_', ' ', $ticket['status'])) ?></span>
            </div>
            
            <div class="ticket-info">
                <div class="info-row">
                    <span class="info-label">Category:</span>
                    <span class="info-value"><?= htmlspecialchars($ticket['category_name'] ?? 'Unknown') ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Created By:</span>
                    <span class="info-value"><?= htmlspecialchars($ticket['name']) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Created At:</span>
                    <span class="info-value"><?= date('d M Y H:i', strtotime($ticket['created_at'])) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Expires At:</span>
                    <span class="info-value"><?= $ticket['expires_at'] ? date('d M Y H:i', strtotime($ticket['expires_at'])) : 'Never' ?></span>
                </div>
            </div>
            
            <?php if (!empty($formData)): ?>
                <div class="additional-info">
                    <h3>Additional Information</h3>
                    <?php foreach ($formData as $key => $value): ?>
                        <div class="info-row">
                            <span class="info-label"><?= ucfirst(str_replace('_', ' ', $key)) ?>:</span>
                            <span class="info-value"><?= nl2br(htmlspecialchars($value)) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <?php foreach ($replies as $reply): ?>
                <div class="message message-<?= $reply['is_admin'] ? 'admin' : 'user' ?>">
                    <div class="message-header">
                        <span class="message-author">
                            <?= htmlspecialchars($reply['user_name']) ?>
                            <?= $reply['is_admin'] ? '(Admin)' : '' ?>
                        </span>
                        <span class="message-date"><?= date('d M Y H:i', strtotime($reply['created_at'])) ?></span>
                    </div>
                    <div class="message-content">
                        <?= nl2br(htmlspecialchars($reply['message'])) ?>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <?php if ($ticket['status'] !== 'closed'): ?>
                <div class="reply-form">
                    <h3>Add a Reply</h3>
                    <form method="POST" action="/?page=ticket-reply">
                        <input type="hidden" name="ticket_token" value="<?= htmlspecialchars($ticket['token']) ?>">
                        <div class="form-group">
                            <textarea name="reply_message" class="form-textarea" rows="4" placeholder="Write your reply here..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Reply</button>
                    </form>
                </div>
            <?php else: ?>
                <div class="closed-ticket">
                    <i class="fas fa-lock"></i> This ticket is closed. No further replies can be added.
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>