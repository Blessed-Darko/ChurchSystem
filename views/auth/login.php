<?php
$pageTitle = 'Login - The Church of Pentecost - Adjena Central';
include __DIR__ . '/../layouts/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
        <div class="card shadow">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <div class="mb-3">
                        <svg width="80" height="80" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg" style="border-radius: 50%; background: white; padding: 4px; border: 2px solid #0d6efd;">
                            <circle cx="100" cy="100" r="100" fill="#0d6efd"/>
                            <circle cx="100" cy="100" r="95" fill="white" stroke="#0d6efd" stroke-width="2"/>
                            <rect x="90" y="50" width="20" height="100" fill="#0d6efd"/>
                            <rect x="50" y="90" width="100" height="20" fill="#0d6efd"/>
                            <g transform="translate(100, 70)">
                                <ellipse cx="0" cy="0" rx="15" ry="18" fill="#ffc107"/>
                                <circle cx="12" cy="-8" r="10" fill="#ffc107"/>
                                <path d="M -5 5 Q -25 0 -20 -10" stroke="#ffc107" stroke-width="6" fill="none" stroke-linecap="round"/>
                            </g>
                        </svg>
                    </div>
                    <h3 class="mt-3" style="font-size: 1.3rem; font-weight: 600;">The Church of Pentecost</h3>
                    <p class="text-primary" style="font-size: 0.95rem; margin: 0.25rem 0;">Adjena Central</p>
                    <p class="text-muted mt-2">Sign in to your account</p>
                </div>

                <form method="POST" action="<?php echo BASE_URL; ?>index.php?action=login">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username or Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control" id="username" name="username" required autofocus>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-box-arrow-in-right"></i> Sign In
                        </button>
                    </div>
                </form>

                <div class="text-center mt-4">
                    <p class="mb-0">Don't have an account? 
                        <a href="<?php echo BASE_URL; ?>index.php?action=register">Register here</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>












