<?php
$pageTitle = 'Attendance Record Details - Church System';
include __DIR__ . '/../layouts/header.php';
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="<?php echo BASE_URL; ?>index.php?action=attendance" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back to Records
            </a>
            <div>
                <a href="<?php echo BASE_URL; ?>index.php?action=attendance&method=edit&id=<?php echo $record['id']; ?>" class="btn btn-primary">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <a href="<?php echo BASE_URL; ?>index.php?action=attendance&method=delete&id=<?php echo $record['id']; ?>" 
                   class="btn btn-danger"
                   onclick="return confirm('Are you sure you want to delete this attendance record?');">
                    <i class="bi bi-trash"></i> Delete
                </a>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-body p-4">
                <h1 class="card-title mb-4">
                    <i class="bi bi-clipboard-check"></i> Attendance Record Details
                </h1>
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5 class="mb-3">Event Information</h5>
                        <p><strong><i class="bi bi-calendar-event"></i> Event:</strong> 
                            <?php echo htmlspecialchars($record['event_title'] ?? 'N/A'); ?>
                        </p>
                        <p><strong><i class="bi bi-calendar"></i> Event Date:</strong> 
                            <?php echo $record['event_date'] ? date('F d, Y', strtotime($record['event_date'])) : 'N/A'; ?>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h5 class="mb-3">Record Information</h5>
                        <p><strong><i class="bi bi-calendar"></i> Attendance Date:</strong> 
                            <?php echo date('F d, Y', strtotime($record['attendance_date'])); ?>
                        </p>
                        <p><strong><i class="bi bi-clock"></i> Attendance Time:</strong> 
                            <?php echo date('g:i A', strtotime($record['attendance_time'])); ?>
                        </p>
                        <p><strong><i class="bi bi-person"></i> Recorded By:</strong> 
                            <?php echo htmlspecialchars(($record['recorder_first_name'] ?? '') . ' ' . ($record['recorder_last_name'] ?? 'Unknown')); ?>
                        </p>
                        <p><strong><i class="bi bi-clock-history"></i> Created:</strong> 
                            <?php echo date('F d, Y g:i A', strtotime($record['created_at'])); ?>
                        </p>
                    </div>
                </div>

                <hr>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5 class="mb-3"><i class="bi bi-people"></i> Attendance Counts</h5>
                        <div class="row">
                            <div class="col-4">
                                <div class="card bg-primary text-white">
                                    <div class="card-body text-center">
                                        <h6>Males</h6>
                                        <h3><?php echo $record['males']; ?></h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <h6>Females</h6>
                                        <h3><?php echo $record['females']; ?></h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="card bg-info text-white">
                                    <div class="card-body text-center">
                                        <h6>Children</h6>
                                        <h3><?php echo $record['children']; ?></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="card bg-dark text-white">
                                <div class="card-body text-center">
                                    <h5>Total Attendance</h5>
                                    <h2><?php echo $record['total_attendance']; ?></h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h5 class="mb-3"><i class="bi bi-cash-coin"></i> Financial Records</h5>
                        <div class="card bg-warning text-dark mb-3">
                            <div class="card-body">
                                <h6><i class="bi bi-wallet2"></i> Offering Amount</h6>
                                <h3>$<?php echo number_format($record['offering_amount'], 2); ?></h3>
                            </div>
                        </div>
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <h6><i class="bi bi-wallet"></i> Tithe Amount</h6>
                                <h3>$<?php echo number_format($record['tithe_amount'], 2); ?></h3>
                            </div>
                        </div>
                        <div class="card bg-success text-white mt-3">
                            <div class="card-body">
                                <h6><i class="bi bi-cash-stack"></i> Total Financial</h6>
                                <h3>$<?php echo number_format($record['offering_amount'] + $record['tithe_amount'], 2); ?></h3>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (!empty($record['notes'])): ?>
                <hr>
                <div class="mb-3">
                    <h5 class="mb-3"><i class="bi bi-sticky"></i> Notes</h5>
                    <p class="text-muted"><?php echo nl2br(htmlspecialchars($record['notes'])); ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>



