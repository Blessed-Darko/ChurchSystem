<?php
$pageTitle = 'Event Visitors - Church System';
include __DIR__ . '/../layouts/header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3>
                    <i class="bi bi-people"></i> Visitors for: <?php echo htmlspecialchars($event['title']); ?>
                </h3>
                <p class="text-muted">
                    <i class="bi bi-calendar-event"></i> 
                    <?php echo date('M d, Y', strtotime($event['event_date'])); ?>
                </p>
            </div>
            <div>
                <a href="<?php echo BASE_URL; ?>index.php?action=events&method=show&id=<?php echo htmlspecialchars($event['id']); ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Event
                </a>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card text-center bg-primary text-white">
                    <div class="card-body">
                        <h5 class="card-title">Total Visitors</h5>
                        <h2 class="card-text"><?php echo $statistics['total']; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-center bg-success text-white">
                    <div class="card-body">
                        <h5 class="card-title">Members</h5>
                        <h2 class="card-text"><?php echo $statistics['members']; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-center bg-warning text-dark">
                    <div class="card-body">
                        <h5 class="card-title">First Timers</h5>
                        <h2 class="card-text"><?php echo $statistics['first_timers']; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-center bg-info text-white">
                    <div class="card-body">
                        <h5 class="card-title">Guests</h5>
                        <h2 class="card-text"><?php echo $statistics['guests']; ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="bi bi-list-ul"></i> Visitor List
                </h4>
                <div>
                    <a href="<?php echo BASE_URL; ?>index.php?action=visitors&method=exportCsv&event_id=<?php echo htmlspecialchars($event['id']); ?>" class="btn btn-light btn-sm">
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
                                            <span class="badge 
                                                <?php 
                                                    if ($visitor['visit_status'] === 'Staying/Member') {
                                                        echo 'bg-success';
                                                    } elseif ($visitor['visit_status'] === 'Just Visiting/First Timer') {
                                                        echo 'bg-warning text-dark';
                                                    } else {
                                                        echo 'bg-info';
                                                    }
                                                ?>">
                                                <?php echo htmlspecialchars($visitor['visit_status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y H:i', strtotime($visitor['created_at'])); ?></td>
                                        <td>
                                            <a href="<?php echo BASE_URL; ?>index.php?action=visitors&method=show&id=<?php echo htmlspecialchars($visitor['id']); ?>" class="btn btn-info btn-sm">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="<?php echo BASE_URL; ?>index.php?action=visitors&method=edit&id=<?php echo htmlspecialchars($visitor['id']); ?>" class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> No visitors registered for this event yet.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
