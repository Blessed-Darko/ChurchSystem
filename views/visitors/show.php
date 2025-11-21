<?php
$pageTitle = 'Visitor Details - Church System';
include __DIR__ . '/../layouts/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    <i class="bi bi-person"></i> Visitor Details
                </h4>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label text-muted">Full Name</label>
                    <p class="h5"><?php echo htmlspecialchars($visitor['full_name']); ?></p>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted">Phone Number</label>
                    <p class="h5"><?php echo htmlspecialchars($visitor['phone']); ?></p>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted">Address/Location</label>
                    <p class="h5"><?php echo htmlspecialchars($visitor['address']); ?></p>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted">Visit Status</label>
                    <p class="h5">
                        <span class="badge bg-info">
                            <?php echo htmlspecialchars($visitor['visit_status']); ?>
                        </span>
                    </p>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted">Event</label>
                    <p class="h5">
                        <a href="<?php echo BASE_URL; ?>index.php?action=events&method=show&id=<?php echo htmlspecialchars($event['id']); ?>">
                            <?php echo htmlspecialchars($event['title']); ?>
                        </a>
                    </p>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted">Event Date</label>
                    <p class="h5"><?php echo date('M d, Y g:i A', strtotime($event['event_date'] . ' ' . $event['event_time'])); ?></p>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted">Registration Date</label>
                    <p class="h5"><?php echo date('M d, Y g:i A', strtotime($visitor['created_at'])); ?></p>
                </div>

                <hr>

                <div class="d-flex justify-content-between gap-2">
                    <a href="<?php echo BASE_URL; ?>index.php?action=visitors" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Visitors
                    </a>
                    <div>
                        <a href="<?php echo BASE_URL; ?>index.php?action=visitors&method=edit&id=<?php echo htmlspecialchars($visitor['id']); ?>" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <form method="POST" action="<?php echo BASE_URL; ?>index.php?action=visitors&method=delete" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($visitor['id']); ?>">
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
