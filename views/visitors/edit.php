<?php
$pageTitle = 'Edit Visitor - Church System';
include __DIR__ . '/../layouts/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    <i class="bi bi-pencil-square"></i> Edit Visitor
                </h4>
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo BASE_URL; ?>index.php?action=visitors&method=update">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($visitor['id']); ?>">

                    <div class="mb-3">
                        <label for="full_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="full_name" name="full_name" 
                               value="<?php echo htmlspecialchars($visitor['full_name']); ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Contact/Phone Number <span class="text-danger">*</span></label>
                        <input type="tel" class="form-control" id="phone" name="phone" 
                               value="<?php echo htmlspecialchars($visitor['phone']); ?>"
                               required>
                        <small class="form-text text-muted">Phone number must be at least 7 digits</small>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Location/Address <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="address" name="address" 
                               value="<?php echo htmlspecialchars($visitor['address']); ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="visit_status" class="form-label">Visit Status <span class="text-danger">*</span></label>
                        <select class="form-select" id="visit_status" name="visit_status" required>
                            <option value="">-- Select Visit Status --</option>
                            <option value="Staying/Member" <?php echo $visitor['visit_status'] === 'Staying/Member' ? 'selected' : ''; ?>>
                                Staying/Member
                            </option>
                            <option value="Just Visiting/First Timer" <?php echo $visitor['visit_status'] === 'Just Visiting/First Timer' ? 'selected' : ''; ?>>
                                Just Visiting/First Timer
                            </option>
                            <option value="Guest" <?php echo $visitor['visit_status'] === 'Guest' ? 'selected' : ''; ?>>
                                Guest
                            </option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between gap-2">
                        <a href="<?php echo BASE_URL; ?>index.php?action=visitors&method=show&id=<?php echo htmlspecialchars($visitor['id']); ?>" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Update Visitor
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
