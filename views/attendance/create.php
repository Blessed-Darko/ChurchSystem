<?php
$pageTitle = 'Create Attendance Record - Church System';
include __DIR__ . '/../layouts/header.php';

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
?>

<?php if (!$tableExists): ?>
<div class="row">
    <div class="col-12">
        <div class="alert alert-warning">
            <h5><i class="bi bi-exclamation-triangle"></i> Database Migration Required</h5>
            <p>The attendance_records table has not been created yet. Please run the database migration first.</p>
            <p><a href="<?php echo BASE_URL; ?>database/run_migrations.php" class="btn btn-primary">
                <i class="bi bi-database"></i> Run Database Migrations
            </a></p>
        </div>
    </div>
</div>
<?php else: ?>
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-clipboard-plus"></i> Create Attendance Record</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo BASE_URL; ?>index.php?action=attendance&method=create" id="attendanceForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="event_id" class="form-label">Event <span class="text-danger">*</span></label>
                            <select class="form-select" id="event_id" name="event_id" required>
                                <option value="">Select an event</option>
                                <?php foreach ($events as $event): ?>
                                    <option value="<?php echo $event['id']; ?>" <?php echo (isset($_GET['event_id']) && $_GET['event_id'] == $event['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($event['title'] . ' - ' . date('M d, Y', strtotime($event['event_date']))); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label for="attendance_date" class="form-label">Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="attendance_date" name="attendance_date" 
                                   value="<?php echo date('Y-m-d'); ?>" required>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label for="attendance_time" class="form-label">Time <span class="text-danger">*</span></label>
                            <input type="time" class="form-control" id="attendance_time" name="attendance_time" 
                                   value="<?php echo date('H:i'); ?>" required>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h5 class="mb-3">Attendance Counts</h5>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="males" class="form-label">Number of Males</label>
                            <input type="number" class="form-control" id="males" name="males" 
                                   value="0" min="0" onchange="calculateTotal()">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="females" class="form-label">Number of Females</label>
                            <input type="number" class="form-control" id="females" name="females" 
                                   value="0" min="0" onchange="calculateTotal()">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="children" class="form-label">Number of Children</label>
                            <input type="number" class="form-control" id="children" name="children" 
                                   value="0" min="0" onchange="calculateTotal()">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">Total Attendance</h6>
                                    <h3 class="mb-0" id="total_attendance">0</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h5 class="mb-3">Financial Records</h5>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="offering_amount" class="form-label">Offering Amount ($)</label>
                            <input type="number" class="form-control" id="offering_amount" name="offering_amount" 
                                   value="0.00" min="0" step="0.01">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="tithe_amount" class="form-label">Tithe Amount ($)</label>
                            <input type="number" class="form-control" id="tithe_amount" name="tithe_amount" 
                                   value="0.00" min="0" step="0.01">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo BASE_URL; ?>index.php?action=attendance" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Create Record
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
function calculateTotal() {
    const males = parseInt(document.getElementById('males').value) || 0;
    const females = parseInt(document.getElementById('females').value) || 0;
    const children = parseInt(document.getElementById('children').value) || 0;
    const total = males + females + children;
    document.getElementById('total_attendance').textContent = total;
}
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

