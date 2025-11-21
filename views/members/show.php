<?php
$pageTitle = 'Member Details - Church System';
include __DIR__ . '/../layouts/header.php';
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="<?php echo BASE_URL; ?>index.php?action=members" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back to Members
            </a>
            <?php if (AuthMiddleware::hasRole(['admin', 'pastor'])): ?>
            <div>
                <a href="<?php echo BASE_URL; ?>index.php?action=members&method=edit&id=<?php echo $member['id']; ?>" class="btn btn-primary">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <a href="<?php echo BASE_URL; ?>index.php?action=members&method=delete&id=<?php echo $member['id']; ?>" 
                   class="btn btn-danger"
                   onclick="return confirm('Are you sure you want to delete this member?');">
                    <i class="bi bi-trash"></i> Delete
                </a>
            </div>
            <?php endif; ?>
        </div>

        <div class="card shadow">
            <div class="card-body p-4">
                <h1 class="card-title mb-4">
                    <i class="bi bi-person-circle"></i> 
                    <?php echo htmlspecialchars($member['first_name'] . ' ' . $member['last_name']); ?>
                </h1>
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5 class="mb-3">Personal Information</h5>
                        <p><strong><i class="bi bi-calendar"></i> Date of Birth:</strong> 
                            <?php echo $member['date_of_birth'] ? date('F d, Y', strtotime($member['date_of_birth'])) : 'Not provided'; ?>
                        </p>
                        <p><strong><i class="bi bi-geo-alt"></i> Hometown:</strong> 
                            <?php echo htmlspecialchars($member['hometown'] ?: 'Not provided'); ?>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h5 class="mb-3">Record Information</h5>
                        <p><strong><i class="bi bi-person"></i> Created by:</strong> 
                            <?php echo htmlspecialchars(($member['creator_first_name'] ?? '') . ' ' . ($member['creator_last_name'] ?? 'Unknown')); ?>
                        </p>
                        <p><strong><i class="bi bi-clock"></i> Created:</strong> 
                            <?php echo date('F d, Y', strtotime($member['created_at'])); ?>
                        </p>
                        <?php if ($member['updated_at'] != $member['created_at']): ?>
                        <p><strong><i class="bi bi-clock-history"></i> Last Updated:</strong> 
                            <?php echo date('F d, Y', strtotime($member['updated_at'])); ?>
                        </p>
                        <?php endif; ?>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <h5 class="mb-3"><i class="bi bi-person-badge"></i> Father's Information</h5>
                        <?php if ($member['father_name']): ?>
                            <p><strong>Name:</strong> <?php echo htmlspecialchars($member['father_name']); ?></p>
                            <p><strong>Location:</strong> 
                                <?php echo htmlspecialchars($member['father_location'] ?: 'Not provided'); ?>
                            </p>
                        <?php else: ?>
                            <p class="text-muted">No information provided</p>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <h5 class="mb-3"><i class="bi bi-person-badge"></i> Mother's Information</h5>
                        <?php if ($member['mother_name']): ?>
                            <p><strong>Name:</strong> <?php echo htmlspecialchars($member['mother_name']); ?></p>
                            <p><strong>Location:</strong> 
                                <?php echo htmlspecialchars($member['mother_location'] ?: 'Not provided'); ?>
                            </p>
                        <?php else: ?>
                            <p class="text-muted">No information provided</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>




