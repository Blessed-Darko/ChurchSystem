<?php
$pageTitle = 'Edit Member - Church System';
include __DIR__ . '/../layouts/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-pencil"></i> Edit Member</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo BASE_URL; ?>index.php?action=members&method=edit">
                    <input type="hidden" name="id" value="<?php echo $member['id']; ?>">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="first_name" name="first_name" 
                                   value="<?php echo htmlspecialchars($member['first_name']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="last_name" name="last_name" 
                                   value="<?php echo htmlspecialchars($member['last_name']); ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="date_of_birth" class="form-label">Date of Birth</label>
                            <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" 
                                   value="<?php echo $member['date_of_birth'] ? $member['date_of_birth'] : ''; ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="hometown" class="form-label">Hometown</label>
                            <input type="text" class="form-control" id="hometown" name="hometown" 
                                   value="<?php echo htmlspecialchars($member['hometown']); ?>" placeholder="City, State/Province">
                        </div>
                    </div>

                    <hr class="my-4">
                    <h5 class="mb-3"><i class="bi bi-person-badge"></i> Father's Information</h5>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="father_name" class="form-label">Father's Name</label>
                            <input type="text" class="form-control" id="father_name" name="father_name" 
                                   value="<?php echo htmlspecialchars($member['father_name']); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="father_location" class="form-label">Father's Location</label>
                            <input type="text" class="form-control" id="father_location" name="father_location" 
                                   value="<?php echo htmlspecialchars($member['father_location']); ?>" placeholder="City, State/Province">
                        </div>
                    </div>

                    <hr class="my-4">
                    <h5 class="mb-3"><i class="bi bi-person-badge"></i> Mother's Information</h5>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="mother_name" class="form-label">Mother's Name</label>
                            <input type="text" class="form-control" id="mother_name" name="mother_name" 
                                   value="<?php echo htmlspecialchars($member['mother_name']); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="mother_location" class="form-label">Mother's Location</label>
                            <input type="text" class="form-control" id="mother_location" name="mother_location" 
                                   value="<?php echo htmlspecialchars($member['mother_location']); ?>" placeholder="City, State/Province">
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="<?php echo BASE_URL; ?>index.php?action=members&method=show&id=<?php echo $member['id']; ?>" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Update Member
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>




