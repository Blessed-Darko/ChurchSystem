<?php
$pageTitle = 'Visitor Registration - Church System';
include __DIR__ . '/../layouts/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    <i class="bi bi-person-plus"></i> 
                    Register Visitor - <?php echo htmlspecialchars($event['title']); ?>
                </h4>
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo BASE_URL; ?>index.php?action=visitors&method=store">
                    <input type="hidden" name="event_id" value="<?php echo htmlspecialchars($event['id']); ?>">

                    <div class="mb-3">
                        <label for="full_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="full_name" name="full_name" 
                               value="<?php echo isset($_SESSION['form_data']['full_name']) ? htmlspecialchars($_SESSION['form_data']['full_name']) : ''; ?>"
                               required placeholder="Enter visitor's full name">
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Contact/Phone Number <span class="text-danger">*</span></label>
                        <input type="tel" class="form-control" id="phone" name="phone" 
                               value="<?php echo isset($_SESSION['form_data']['phone']) ? htmlspecialchars($_SESSION['form_data']['phone']) : ''; ?>"
                               required placeholder="e.g., +233 24 123 4567 or 0241234567">
                        <small class="form-text text-muted">Phone number must be at least 7 digits</small>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Location/Address <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="address" name="address" 
                               value="<?php echo isset($_SESSION['form_data']['address']) ? htmlspecialchars($_SESSION['form_data']['address']) : ''; ?>"
                               required placeholder="Enter visitor's address or location">
                    </div>

                    <div class="mb-3">
                        <label for="visit_status" class="form-label">Visit Status <span class="text-danger">*</span></label>
                        <select class="form-select" id="visit_status" name="visit_status" required>
                            <option value="">-- Select Visit Status --</option>
                            <option value="Staying/Member" <?php echo (isset($_SESSION['form_data']['visit_status']) && $_SESSION['form_data']['visit_status'] === 'Staying/Member') ? 'selected' : ''; ?>>
                                Staying/Member
                            </option>
                            <option value="Just Visiting/First Timer" <?php echo (isset($_SESSION['form_data']['visit_status']) && $_SESSION['form_data']['visit_status'] === 'Just Visiting/First Timer') ? 'selected' : ''; ?>>
                                Just Visiting/First Timer
                            </option>
                            <option value="Guest" <?php echo (isset($_SESSION['form_data']['visit_status']) && $_SESSION['form_data']['visit_status'] === 'Guest') ? 'selected' : ''; ?>>
                                Guest
                            </option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between gap-2">
                        <a href="<?php echo BASE_URL; ?>index.php?action=events&method=show&id=<?php echo htmlspecialchars($event['id']); ?>" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle"></i> Register Visitor
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php 
unset($_SESSION['form_data']);
include __DIR__ . '/../layouts/footer.php'; 
?>
