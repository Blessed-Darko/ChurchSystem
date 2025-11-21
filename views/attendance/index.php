<?php
$pageTitle = 'Attendance Records - Church System';
include __DIR__ . '/../layouts/header.php';
?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h1 class="h3"><i class="bi bi-clipboard-check"></i> Attendance Records</h1>
        <div>
            <a href="<?php echo BASE_URL; ?>index.php?action=attendance&method=reports" class="btn btn-info">
                <i class="bi bi-graph-up"></i> Reports
            </a>
            <a href="<?php echo BASE_URL; ?>index.php?action=attendance&method=create" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> New Record
            </a>
        </div>
    </div>
</div>

<div class="row mb-3">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="<?php echo BASE_URL; ?>index.php?action=attendance" class="row g-3">
                    <div class="col-md-4">
                        <label for="event_id" class="form-label">Filter by Event</label>
                        <select class="form-select" id="event_id" name="event_id">
                            <option value="">All Events</option>
                            <?php foreach ($events as $event): ?>
                                <option value="<?php echo $event['id']; ?>" <?php echo (isset($_GET['event_id']) && $_GET['event_id'] == $event['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($event['title']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-secondary">
                            <i class="bi bi-funnel"></i> Filter
                        </button>
                        <a href="<?php echo BASE_URL; ?>index.php?action=attendance" class="btn btn-outline-secondary ms-2">
                            <i class="bi bi-x-circle"></i> Clear
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <?php 
    // Check if attendance_records table exists
    $tableExists = true;
    try {
        require_once __DIR__ . '/../../config/database.php';
        $db = new Database();
        $conn = $db->getConnection();
        $checkQuery = "SHOW TABLES LIKE 'attendance_records'";
        $checkStmt = $conn->prepare($checkQuery);
        $checkStmt->execute();
        $tableExists = $checkStmt->rowCount() > 0;
    } catch (Exception $e) {
        $tableExists = false;
    }
    
    if (!$tableExists): ?>
        <div class="col-12">
            <div class="alert alert-warning">
                <h5><i class="bi bi-exclamation-triangle"></i> Database Migration Required</h5>
                <p>The attendance_records table has not been created yet. Please run the database migration to enable attendance tracking.</p>
                <p><a href="<?php echo BASE_URL; ?>database/run_migrations.php" class="btn btn-primary">
                    <i class="bi bi-database"></i> Run Database Migrations
                </a></p>
            </div>
        </div>
    <?php elseif (empty($attendanceRecords)): ?>
        <div class="col-12">
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> No attendance records found.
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
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Event</th>
                                    <th>Males</th>
                                    <th>Females</th>
                                    <th>Children</th>
                                    <th>Total</th>
                                    <th>Offering</th>
                                    <th>Tithe</th>
                                    <th>Recorded By</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($attendanceRecords as $record): ?>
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
                                    <td><?php echo htmlspecialchars(($record['recorder_first_name'] ?? '') . ' ' . ($record['recorder_last_name'] ?? 'Unknown')); ?></td>
                                    <td>
                                        <a href="<?php echo BASE_URL; ?>index.php?action=attendance&method=show&id=<?php echo $record['id']; ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> View
                                        </a>
                                        <a href="<?php echo BASE_URL; ?>index.php?action=attendance&method=edit&id=<?php echo $record['id']; ?>" class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <a href="<?php echo BASE_URL; ?>index.php?action=attendance&method=delete&id=<?php echo $record['id']; ?>" 
                                           class="btn btn-sm btn-outline-danger"
                                           onclick="return confirm('Are you sure you want to delete this attendance record?');">
                                            <i class="bi bi-trash"></i> Delete
                                        </a>
                                    </td>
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

