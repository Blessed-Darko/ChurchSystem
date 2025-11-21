<?php
$pageTitle = 'Events - Church System';
include __DIR__ . '/../layouts/header.php';
?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h1 class="h3"><i class="bi bi-calendar-event"></i> Events</h1>
        <?php if (AuthMiddleware::hasRole(['admin', 'pastor'])): ?>
        <a href="<?php echo BASE_URL; ?>index.php?action=events&method=create" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> New Event
        </a>
        <?php endif; ?>
    </div>
</div>

<div class="row mb-3">
    <div class="col-12">
        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a class="nav-link <?php echo ($filter === 'upcoming') ? 'active' : ''; ?>" 
                   href="<?php echo BASE_URL; ?>index.php?action=events&filter=upcoming">
                    Upcoming
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($filter === 'past') ? 'active' : ''; ?>" 
                   href="<?php echo BASE_URL; ?>index.php?action=events&filter=past">
                    Past Events
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($filter === 'all') ? 'active' : ''; ?>" 
                   href="<?php echo BASE_URL; ?>index.php?action=events&filter=all">
                    All Events
                </a>
            </li>
        </ul>
    </div>
</div>

<div class="row">
    <?php if (empty($events)): ?>
        <div class="col-12">
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> No events found.
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($events as $event): ?>
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($event['title']); ?></h5>
                    <p class="card-text text-muted">
                        <?php echo htmlspecialchars(substr($event['description'], 0, 100)); ?>
                        <?php echo strlen($event['description']) > 100 ? '...' : ''; ?>
                    </p>
                    <ul class="list-unstyled mb-3">
                        <li><i class="bi bi-calendar"></i> <?php echo date('M d, Y', strtotime($event['event_date'])); ?></li>
                        <li><i class="bi bi-clock"></i> <?php echo date('g:i A', strtotime($event['event_time'])); ?></li>
                        <li><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($event['location']); ?></li>
                    </ul>
                </div>
                <div class="card-footer bg-transparent">
                    <div class="d-flex justify-content-between">
                        <a href="<?php echo BASE_URL; ?>index.php?action=events&method=show&id=<?php echo $event['id']; ?>" class="btn btn-sm btn-primary">
                            <i class="bi bi-eye"></i> View Details
                        </a>
                        <?php if (AuthMiddleware::hasRole(['admin', 'pastor'])): ?>
                        <div>
                            <a href="<?php echo BASE_URL; ?>index.php?action=events&method=edit&id=<?php echo $event['id']; ?>" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="<?php echo BASE_URL; ?>index.php?action=events&method=delete&id=<?php echo $event['id']; ?>" 
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Are you sure you want to delete this event?');">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>












