<?php
$pageTitle = 'Members - Church System';
include __DIR__ . '/../layouts/header.php';
?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h1 class="h3"><i class="bi bi-people"></i> Members</h1>
        <?php if (AuthMiddleware::hasRole(['admin', 'pastor'])): ?>
        <a href="<?php echo BASE_URL; ?>index.php?action=members&method=create" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> New Member
        </a>
        <?php endif; ?>
    </div>
</div>

<div class="row">
    <?php if (empty($members)): ?>
        <div class="col-12">
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> No members found.
            </div>
        </div>
    <?php else: ?>
        <div class="col-12">
            <div class="card shadow">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <?php if (AuthMiddleware::hasRole(['admin', 'pastor'])): ?>
                                    <th>Date of Birth</th>
                                    <th>Hometown</th>
                                    <th>Father</th>
                                    <th>Mother</th>
                                    <?php endif; ?>
                                    <?php if (AuthMiddleware::hasRole(['admin', 'pastor'])): ?>
                                    <th>Actions</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($members as $member): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($member['first_name'] . ' ' . $member['last_name']); ?></strong>
                                    </td>
                                    <?php if (AuthMiddleware::hasRole(['admin', 'pastor'])): ?>
                                    <td>
                                        <?php echo $member['date_of_birth'] ? date('M d, Y', strtotime($member['date_of_birth'])) : 'N/A'; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($member['hometown'] ?: 'N/A'); ?></td>
                                    <td>
                                        <?php if ($member['father_name']): ?>
                                            <?php echo htmlspecialchars($member['father_name']); ?>
                                            <?php if ($member['father_location']): ?>
                                                <br><small class="text-muted"><?php echo htmlspecialchars($member['father_location']); ?></small>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            N/A
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($member['mother_name']): ?>
                                            <?php echo htmlspecialchars($member['mother_name']); ?>
                                            <?php if ($member['mother_location']): ?>
                                                <br><small class="text-muted"><?php echo htmlspecialchars($member['mother_location']); ?></small>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            N/A
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="<?php echo BASE_URL; ?>index.php?action=members&method=show&id=<?php echo $member['id']; ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> View
                                        </a>
                                        <a href="<?php echo BASE_URL; ?>index.php?action=members&method=edit&id=<?php echo $member['id']; ?>" class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <a href="<?php echo BASE_URL; ?>index.php?action=members&method=delete&id=<?php echo $member['id']; ?>" 
                                           class="btn btn-sm btn-outline-danger"
                                           onclick="return confirm('Are you sure you want to delete this member?');">
                                            <i class="bi bi-trash"></i> Delete
                                        </a>
                                    </td>
                                    <?php endif; ?>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>


