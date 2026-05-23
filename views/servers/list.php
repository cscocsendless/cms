<link rel="stylesheet" href="/themes/aurora/assets/css/pages/servers.css">

<?php
$servers = $data['servers'] ?? [];
?>

<div class="container">
    <div class="section">
        <h1 class="section-title">Game <span>Servers</span></h1>
        
        <div class="servers-grid">
            <?php if (empty($servers)): ?>
                <div class="alert-info">No servers available.</div>
            <?php else: ?>
                <?php foreach ($servers as $server): ?>
                    <div class="server-card <?= $server['online'] ? 'online' : 'offline' ?>">
                        <div class="server-header">
                            <h3><?= htmlspecialchars($server['name']) ?></h3>
                            <span class="status-badge <?= $server['online'] ? 'status-online' : 'status-offline' ?>">
                                <?= $server['online'] ? 'ONLINE' : 'OFFLINE' ?>
                            </span>
                        </div>
                        
                        <div class="server-details">
                            <div class="detail-row">
                                <span class="detail-label">Address:</span>
                                <span class="detail-value"><?= $server['ip'] ?>:<?= $server['port'] ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Map:</span>
                                <span class="detail-value"><?= htmlspecialchars($server['map']) ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Players:</span>
                                <span class="detail-value"><?= $server['players'] ?> / <?= $server['max_players'] ?></span>
                            </div>
                        </div>
                        
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?= $server['max_players'] > 0 ? ($server['players'] / $server['max_players']) * 100 : 0 ?>%"></div>
                        </div>
                        
                        <div class="server-actions">
                            <button class="btn-copy" data-ip="<?= $server['ip'] ?>" data-port="<?= $server['port'] ?>">
                                <i class="fas fa-copy"></i> Copy IP
                            </button>
                            <a href="steam://connect/<?= $server['ip'] ?>:<?= $server['port'] ?>" class="btn-connect">
                                <i class="fas fa-plug"></i> Connect
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.btn-copy').forEach(btn => {
    btn.addEventListener('click', function() {
        const ip = this.dataset.ip;
        const port = this.dataset.port;
        const text = ip + ':' + port;
        
        navigator.clipboard.writeText(text).then(() => {
            this.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => {
                this.innerHTML = '<i class="fas fa-copy"></i> Copy IP';
            }, 2000);
        });
    });
});
</script>