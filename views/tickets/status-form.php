<link rel="stylesheet" href="/themes/aurora/assets/css/pages/ticket-status.css">

<div class="container-sm">
    <div class="section">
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
    </div>
</div>