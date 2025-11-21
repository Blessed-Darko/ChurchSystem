<?php
$pageTitle = 'Edit Event - Church System';
include __DIR__ . '/../layouts/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-pencil"></i> Edit Event</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo BASE_URL; ?>index.php?action=events&method=edit" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $event['id']; ?>">
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Event Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" 
                               value="<?php echo htmlspecialchars($event['title']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="5"><?php echo htmlspecialchars($event['description']); ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="event_date" class="form-label">Event Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="event_date" name="event_date" 
                                   value="<?php echo $event['event_date']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="event_time" class="form-label">Event Time</label>
                            <input type="time" class="form-control" id="event_time" name="event_time" 
                                   value="<?php echo date('H:i', strtotime($event['event_time'])); ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="location" class="form-label">Location</label>
                        <input type="text" class="form-control" id="location" name="location" 
                               value="<?php echo htmlspecialchars($event['location']); ?>">
                    </div>

                    <div class="mb-3">
                        <label for="flyer" class="form-label">Event Flyer</label>
                        <?php if (!empty($event['flyer_path'])): ?>
                            <div class="mb-2">
                                <img src="<?php echo UPLOAD_URL . htmlspecialchars($event['flyer_path']); ?>" 
                                     alt="Current Flyer" class="img-thumbnail" style="max-height: 200px;">
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" id="remove_flyer" name="remove_flyer" value="1">
                                    <label class="form-check-label" for="remove_flyer">
                                        Remove current flyer
                                    </label>
                                </div>
                            </div>
                        <?php endif; ?>
                        <input type="file" class="form-control" id="flyer" name="flyer" accept="image/jpeg,image/jpg,image/png,image/webp">
                        <small class="form-text text-muted">Accepted formats: JPG, PNG, WEBP (Max 5MB). Leave empty to keep current flyer.</small>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo BASE_URL; ?>index.php?action=events&method=show&id=<?php echo $event['id']; ?>" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Update Event
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>










