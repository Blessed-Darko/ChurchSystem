<?php
$pageTitle = 'User Profile - Church System';
include __DIR__ . '/../layouts/header.php';
?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card shadow">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="bi bi-person"></i> User Profile</h4>
                <?php if ($user['id'] == $_SESSION['user_id'] || AuthMiddleware::hasRole(['admin'])): ?>
                <a href="<?php echo BASE_URL; ?>index.php?action=users&method=edit&id=<?php echo $user['id']; ?>" class="btn btn-sm btn-primary">
                    <i class="bi bi-pencil"></i> Edit Profile
                </a>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-4 text-center">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" 
                             style="width: 100px; height: 100px; font-size: 2.5rem;">
                            <?php echo strtoupper(substr($user['first_name'], 0, 1) . substr($user['last_name'], 0, 1)); ?>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <h3><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h3>
                        <p class="text-muted mb-2">
                            <i class="bi bi-person-badge"></i> 
                            <span class="badge bg-<?php 
                                echo $user['role'] === 'admin' ? 'danger' : 
                                    ($user['role'] === 'pastor' ? 'primary' : 'secondary'); 
                            ?>">
                                <?php echo ucfirst($user['role']); ?>
                            </span>
                        </p>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong><i class="bi bi-person"></i> Username:</strong>
                        <p><?php echo htmlspecialchars($user['username']); ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong><i class="bi bi-envelope"></i> Email:</strong>
                        <p><?php echo htmlspecialchars($user['email']); ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong><i class="bi bi-calendar"></i> Member Since:</strong>
                        <p><?php echo date('F d, Y', strtotime($user['created_at'])); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>












