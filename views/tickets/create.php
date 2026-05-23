<?php
$categories = $data['categories'] ?? [];
$selectedCategoryId = $data['selectedCategoryId'] ?? 0;
$categoryFields = $data['categoryFields'] ?? [];
$num1 = $data['num1'] ?? 1;
$num2 = $data['num2'] ?? 1;
$mathAnswer = $data['mathAnswer'] ?? 2;
?>

<link rel="stylesheet" href="/themes/aurora/assets/css/pages/ticket-create.css">

<div class="container-sm">
    <div class="section">
        <h1>Create New Ticket</h1>
        <p class="text-muted">Select a category and fill in the details.</p>
        
        <div class="form-card">
            <?php if (empty($categories)): ?>
                <div class="alert-error">No categories available. Please check back later.</div>
            <?php else: ?>
            
            <form method="POST" action="/?page=ticket-submit" id="ticketForm">
                <!-- Honeypot field -->
                <div class="honeypot" style="display: none;">
                    <label>Website (leave empty)</label>
                    <input type="text" name="website" autocomplete="off">
                </div>
                
                <!-- Category Tabs -->
                <div class="category-tabs">
                    <?php foreach ($categories as $cat): ?>
                        <button type="button" class="category-btn <?= $selectedCategoryId == $cat['id'] ? 'active' : '' ?>" data-category="<?= $cat['id'] ?>">
                            <i class="fas <?= $cat['icon'] ?>"></i>
                            <?= htmlspecialchars($cat['name']) ?>
                        </button>
                    <?php endforeach; ?>
                </div>
                
                <input type="hidden" name="category_id" id="category_id" value="<?= $selectedCategoryId ?>">
                
                <div class="form-group">
                    <label class="form-label">Your Name <span class="required">*</span></label>
                    <input type="text" name="name" class="form-input" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Email Address <span class="required">*</span></label>
                    <input type="email" name="email" class="form-input" required>
                    <div class="form-hint">We'll send updates to this address</div>
                </div>
                
                <!-- Dynamic Fields Container -->
                <div id="dynamic-fields-container">
                    <?php
                    require_once 'modules/tickets/functions.php';
                    echo renderFormFields($categoryFields);
                    ?>
                </div>
                
                <!-- Anti-spam -->
                <div class="antispam-box">
                    <div class="form-group">
                        <label class="form-label">Anti-spam verification</label>
                        <div class="math-question">What is <?= $num1 ?> + <?= $num2 ?>?</div>
                        <input type="number" name="math_answer" class="form-input" style="margin-top: 8px;" required>
                        <input type="hidden" name="math_correct" value="<?= $mathAnswer ?>">
                        <div class="form-hint">Prevent automated spam</div>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-paper-plane"></i> Submit Ticket
                </button>
            </form>
            
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.category-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const categoryId = this.dataset.category;
        document.querySelectorAll('.category-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        document.getElementById('category_id').value = categoryId;
        
        fetch('/ajax/get-fields.php?category_id=' + categoryId)
            .then(response => response.text())
            .then(html => {
                document.getElementById('dynamic-fields-container').innerHTML = html;
            });
    });
});
</script>