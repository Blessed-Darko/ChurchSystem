<?php
$pageTitle = 'Event Details - Church System';
include __DIR__ . '/../layouts/header.php';

// Get visitor statistics
require_once __DIR__ . '/../../models/Visitor.php';
$visitorModel = new Visitor();
$visitorStats = $visitorModel->getEventStatistics($event['id']);
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="<?php echo BASE_URL; ?>index.php?action=events" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back to Events
            </a>
            <?php if (AuthMiddleware::hasRole(['admin', 'pastor'])): ?>
            <div>
                <a href="<?php echo BASE_URL; ?>index.php?action=events&method=edit&id=<?php echo $event['id']; ?>" class="btn btn-primary">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <a href="<?php echo BASE_URL; ?>index.php?action=events&method=delete&id=<?php echo $event['id']; ?>" 
                   class="btn btn-danger"
                   onclick="return confirm('Are you sure you want to delete this event?');">
                    <i class="bi bi-trash"></i> Delete
                </a>
            </div>
            <?php endif; ?>
        </div>

        <div class="card shadow mb-4">
            <div class="card-body p-4">
                <h1 class="card-title mb-4"><?php echo htmlspecialchars($event['title']); ?></h1>
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p><strong><i class="bi bi-calendar"></i> Date:</strong> <?php echo date('F d, Y', strtotime($event['event_date'])); ?></p>
                        <p><strong><i class="bi bi-clock"></i> Time:</strong> <?php echo date('g:i A', strtotime($event['event_time'])); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong><i class="bi bi-geo-alt"></i> Location:</strong> <?php echo htmlspecialchars($event['location']); ?></p>
                        <p><strong><i class="bi bi-person"></i> Created by:</strong> <?php echo htmlspecialchars($event['first_name'] . ' ' . $event['last_name']); ?></p>
                    </div>
                </div>

                <hr>

                <div>
                    <h5>Description</h5>
                    <p class="text-muted"><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
                </div>
            </div>
        </div>

        <!-- Visitor Statistics -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card text-center border-primary">
                    <div class="card-body">
                        <h5 class="card-title text-muted">Total Visitors</h5>
                        <h2 class="text-primary"><?php echo $visitorStats['total']; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-center border-success">
                    <div class="card-body">
                        <h5 class="card-title text-muted">Members</h5>
                        <h2 class="text-success"><?php echo $visitorStats['members']; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-center border-warning">
                    <div class="card-body">
                        <h5 class="card-title text-muted">First Timers</h5>
                        <h2 class="text-warning"><?php echo $visitorStats['first_timers']; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-center border-info">
                    <div class="card-body">
                        <h5 class="card-title text-muted">Guests</h5>
                        <h2 class="text-info"><?php echo $visitorStats['guests']; ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Visitor Actions -->
        <div class="card shadow">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-people"></i> Visitor Management
                </h5>
                <div class="gap-2 d-flex">
                    <a href="<?php echo BASE_URL; ?>index.php?action=visitors&method=create&event_id=<?php echo htmlspecialchars($event['id']); ?>" class="btn btn-success btn-sm">
                        <i class="bi bi-person-plus"></i> Register Visitor
                    </a>
                    <a href="<?php echo BASE_URL; ?>index.php?action=visitors&method=eventVisitors&event_id=<?php echo htmlspecialchars($event['id']); ?>" class="btn btn-info btn-sm">
                        <i class="bi bi-eye"></i> View All Visitors
                    </a>
                    <?php if (AuthMiddleware::hasRole(['admin', 'pastor'])): ?>
                    <a href="<?php echo BASE_URL; ?>index.php?action=visitors&method=exportCsv&event_id=<?php echo htmlspecialchars($event['id']); ?>" class="btn btn-secondary btn-sm">
                        <i class="bi bi-download"></i> Export CSV
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body">
                <p class="text-muted mb-0">
                    <i class="bi bi-info-circle"></i> 
                    Click "Register Visitor" to add a new visitor to this event, or "View All Visitors" to see the complete visitor list and statistics.
                </p>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>












