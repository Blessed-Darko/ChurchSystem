<?php
$pageTitle = 'All Visitors - Church System';
include __DIR__ . '/../layouts/header.php';
?>

<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="bi bi-people"></i> All Visitors
                </h4>
                <div>
                    <a href="<?php echo BASE_URL; ?>index.php?action=visitors&method=exportCsv" class="btn btn-light btn-sm">
                        <i class="bi bi-download"></i> Export CSV
                    </a>
                </div>
            </div>
            <div class="card-body">
                <?php if (!empty($visitors)): ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Full Name</th>
                                    <th>Phone</th>
                                    <th>Address</th>
                                    <th>Visit Status</th>
                                    <th>Event</th>
                                    <th>Registration Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($visitors as $visitor): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($visitor['id']); ?></td>
                                        <td><?php echo htmlspecialchars($visitor['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($visitor['phone']); ?></td>
                                        <td><?php echo htmlspecialchars($visitor['address']); ?></td>
                                        <td>
                                            <span class="badge bg-info">
                                                <?php echo htmlspecialchars($visitor['visit_status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($visitor['event_title'] ?? 'N/A'); ?></td>
                                        <td><?php echo date('M d, Y H:i', strtotime($visitor['created_at'])); ?></td>
                                        <td>
                                            <a href="<?php echo BASE_URL; ?>index.php?action=visitors&method=show&id=<?php echo htmlspecialchars($visitor['id']); ?>" class="btn btn-info btn-sm">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="<?php echo BASE_URL; ?>index.php?action=visitors&method=edit&id=<?php echo htmlspecialchars($visitor['id']); ?>" class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form method="POST" action="<?php echo BASE_URL; ?>index.php?action=visitors&method=delete" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($visitor['id']); ?>">
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> No visitors registered yet.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
