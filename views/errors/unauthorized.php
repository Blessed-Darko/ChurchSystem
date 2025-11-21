<?php
$pageTitle = 'Unauthorized - Church System';
include __DIR__ . '/../layouts/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6 text-center">
        <div class="card shadow">
            <div class="card-body p-5">
                <i class="bi bi-shield-exclamation fs-1 text-warning"></i>
                <h2 class="mt-3">Access Denied</h2>
                <p class="text-muted">You don't have permission to access this page.</p>
                <a href="<?php echo BASE_URL; ?>index.php?action=dashboard" class="btn btn-primary">
                    <i class="bi bi-arrow-left"></i> Go to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>












