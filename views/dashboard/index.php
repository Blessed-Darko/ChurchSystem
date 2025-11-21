<?php
$pageTitle = 'Dashboard - The Church of Pentecost - Adjena Central';
include __DIR__ . '/../layouts/header.php';

// Get visitor statistics
require_once __DIR__ . '/../../models/Visitor.php';
$visitorModel = new Visitor();
$allVisitors = $visitorModel->getAll();
$totalVisitors = count($allVisitors);
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="h3">Welcome, <?php echo htmlspecialchars($_SESSION['first_name']); ?>!</h1>
        <p class="text-muted">The Church of Pentecost - Adjena Central</p>
    </div>
</div>

<?php if (!empty($eventsWithFlyers)): ?>
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-images"></i> Event Flyers</h5>
            </div>
            <div class="card-body p-0">
                <div id="flyerSlideshow" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
                    <div class="carousel-indicators">
                        <?php foreach ($eventsWithFlyers as $index => $event): ?>
                            <button type="button" data-bs-target="#flyerSlideshow" data-bs-slide-to="<?php echo $index; ?>" 
                                    <?php echo $index === 0 ? 'class="active" aria-current="true"' : ''; ?> 
                                    aria-label="Slide <?php echo $index + 1; ?>"></button>
                        <?php endforeach; ?>
                    </div>
                    <div class="carousel-inner">
                        <?php foreach ($eventsWithFlyers as $index => $event): ?>
                            <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                                <div class="position-relative" style="height: 400px; overflow: hidden;">
                                    <img src="<?php echo UPLOAD_URL . htmlspecialchars($event['flyer_path']); ?>" 
                                         class="d-block w-100 h-100" 
                                         style="object-fit: cover;" 
                                         alt="<?php echo htmlspecialchars($event['title']); ?>">
                                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 rounded p-3">
                                        <h5><?php echo htmlspecialchars($event['title']); ?></h5>
                                        <p class="mb-1">
                                            <i class="bi bi-calendar"></i> <?php echo date('F d, Y', strtotime($event['event_date'])); ?>
                                            <?php if (!empty($event['event_time'])): ?>
                                                <i class="bi bi-clock ms-2"></i> <?php echo date('g:i A', strtotime($event['event_time'])); ?>
                                            <?php endif; ?>
                                        </p>
                                        <?php if (!empty($event['location'])): ?>
                                            <p class="mb-0"><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($event['location']); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#flyerSlideshow" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#flyerSlideshow" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Total Membership</h6>
                        <h2 class="card-title mb-0"><?php echo $totalMembers; ?></h2>
                    </div>
                    <i class="bi bi-people fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Total Events</h6>
                        <h2 class="card-title mb-0"><?php echo $totalEvents; ?></h2>
                    </div>
                    <i class="bi bi-calendar-event fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Upcoming Events</h6>
                        <h2 class="card-title mb-0"><?php echo count($upcomingEvents); ?></h2>
                    </div>
                    <i class="bi bi-calendar-check fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Event Visitors</h6>
                        <h2 class="card-title mb-0"><?php echo $totalVisitors; ?></h2>
                    </div>
                    <i class="bi bi-person-check fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-calendar-event"></i> Upcoming Events</h5>
                <?php if (AuthMiddleware::hasRole(['admin', 'pastor'])): ?>
                <a href="<?php echo BASE_URL; ?>index.php?action=events&method=create" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-circle"></i> New Event
                </a>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <?php if (empty($upcomingEvents)): ?>
                    <p class="text-muted text-center py-4">No upcoming events scheduled.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Location</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($upcomingEvents as $event): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($event['title']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($event['event_date'])); ?></td>
                                    <td><?php echo date('g:i A', strtotime($event['event_time'])); ?></td>
                                    <td><?php echo htmlspecialchars($event['location']); ?></td>
                                    <td>
                                        <a href="<?php echo BASE_URL; ?>index.php?action=events&method=show&id=<?php echo $event['id']; ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> View
                                        </a>
                                    </td>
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



