<?php
$pageTitle = 'Attendance Reports - Church System';
include __DIR__ . '/../layouts/header.php';
?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h1 class="h3"><i class="bi bi-graph-up"></i> Attendance Reports</h1>
        <a href="<?php echo BASE_URL; ?>index.php?action=attendance" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Records
        </a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="<?php echo BASE_URL; ?>index.php?action=attendance&method=reports" class="row g-3">
                    <div class="col-md-4">
                        <label for="start_date" class="form-label">Start Date</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" 
                               value="<?php echo htmlspecialchars($startDate); ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" 
                               value="<?php echo htmlspecialchars($endDate); ?>">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h6 class="card-subtitle mb-2">Total Records</h6>
                <h2 class="card-title mb-0"><?php echo $statistics['total_records'] ?? 0; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h6 class="card-subtitle mb-2">Total Attendance</h6>
                <h2 class="card-title mb-0"><?php echo number_format($statistics['total_attendance'] ?? 0); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h6 class="card-subtitle mb-2">Total Offering</h6>
                <h2 class="card-title mb-0">$<?php echo number_format($statistics['total_offering'] ?? 0, 2); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h6 class="card-subtitle mb-2">Total Tithe</h6>
                <h2 class="card-title mb-0">$<?php echo number_format($statistics['total_tithe'] ?? 0, 2); ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Attendance Breakdown</h5>
            </div>
            <div class="card-body">
                <p><strong>Total Males:</strong> <?php echo number_format($statistics['total_males'] ?? 0); ?></p>
                <p><strong>Total Females:</strong> <?php echo number_format($statistics['total_females'] ?? 0); ?></p>
                <p><strong>Total Children:</strong> <?php echo number_format($statistics['total_children'] ?? 0); ?></p>
                <p><strong>Average Attendance:</strong> <?php echo number_format($statistics['avg_attendance'] ?? 0, 1); ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Financial Summary</h5>
            </div>
            <div class="card-body">
                <p><strong>Total Offering:</strong> $<?php echo number_format($statistics['total_offering'] ?? 0, 2); ?></p>
                <p><strong>Total Tithe:</strong> $<?php echo number_format($statistics['total_tithe'] ?? 0, 2); ?></p>
                <p><strong>Grand Total:</strong> $<?php echo number_format(($statistics['total_offering'] ?? 0) + ($statistics['total_tithe'] ?? 0), 2); ?></p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header">
                <h5 class="mb-0">Records in Date Range</h5>
            </div>
            <div class="card-body">
                <?php if (empty($records)): ?>
                    <p class="text-muted text-center py-4">No records found for the selected date range.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Event</th>
                                    <th>Males</th>
                                    <th>Females</th>
                                    <th>Children</th>
                                    <th>Total</th>
                                    <th>Offering</th>
                                    <th>Tithe</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($records as $record): ?>
                                <tr>
                                    <td><?php echo date('M d, Y', strtotime($record['attendance_date'])); ?></td>
                                    <td><?php echo date('g:i A', strtotime($record['attendance_time'])); ?></td>
                                    <td><?php echo htmlspecialchars($record['event_title'] ?? 'N/A'); ?></td>
                                    <td><?php echo $record['males']; ?></td>
                                    <td><?php echo $record['females']; ?></td>
                                    <td><?php echo $record['children']; ?></td>
                                    <td><strong><?php echo $record['total_attendance']; ?></strong></td>
                                    <td>$<?php echo number_format($record['offering_amount'], 2); ?></td>
                                    <td>$<?php echo number_format($record['tithe_amount'], 2); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>



