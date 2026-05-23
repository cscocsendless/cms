<?php
$token = $data['token'] ?? '';
?>

<link rel="stylesheet" href="/themes/aurora/assets/css/pages/ticket-success.css">

<div class="container-sm">
    <div class="section">
        <div class="form-card" style="text-align: center;">
            <i class="fas fa-check-circle" style="font-size: 64px; color: #10b981; margin-bottom: 20px;"></i>
            <h1>Ticket Created Successfully!</h1>
            <p class="text-muted">Your ticket has been submitted. Here is your token:</p>
            
            <div class="token-box">
                <div class="token-code"><?= htmlspecialchars($token) ?></div>
                <p class="token-note">Save this token! You will need it to check your ticket status.</p>
            </div>
            
            <p class="text-muted">A confirmation email has been sent to your address.</p>
            
            <div class="button-group">
                <a href="/?page=ticket-view&token=<?= urlencode($token) ?>" class="btn btn-primary">Check Ticket Status</a>
                <a href="/?page=ticket-create" class="btn btn-secondary">Create Another Ticket</a>
            </div>
        </div>
    </div>
</div>