<section class="stats-section">
    <div class="container">
        <h2 class="section-title">Community <span>Stats</span></h2>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?= $stats['total'] ?? 0 ?></div>
                <div class="stat-label">Total Tickets</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= ($stats['open'] ?? 0) + ($stats['in_progress'] ?? 0) ?></div>
                <div class="stat-label">Open Tickets</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $stats['closed'] ?? 0 ?></div>
                <div class="stat-label">Resolved Tickets</div>
            </div>
        </div>
    </div>
</section>