<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>studentTRACK || HOME</title>
	<!-- Bootstrap CSS -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<!-- Bootstrap Icons -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
	<!-- Custom CSS -->
	<link rel="stylesheet" href="assets/styles.css">
</head>
<body>
	<nav class="navbar navbar-expand-lg sticky-top">
		<div class="container">
			<a class="navbar-brand fw-bold" href="#">
				<i class="bi bi-mortarboard-fill me-2"></i>student<span class="text-success">TRACK</span>
			</a>
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
				<span class="navbar-toggler-icon"></span>
			</button>
		</div>
	</nav>

	<!-- Hero -->
	<section class="hero-section py-5">
		<div class="container py-4">
			<div class="row align-items-center g-5">

				<!-- Left: Info -->
				<div class="col-lg-6">
					<h1 class="display-4 fw-bold mb-4">
						Track Every <br>Student's <span class="text-success">Journey</span>
					</h1>
					<!-- Stats -->
					<div class="row g-3 mb-4">
					</div>

					<!-- Image -->
					<div class="img-wrapper">
						<img src="images/student.png" alt="Students" class="img-fluid rounded-4 shadow">
					</div>
				</div>

				<!-- Right: Login Card -->
				<div class="col-lg-5 offset-lg-1">
					<div class="card login-card border-0 shadow-lg rounded-4 overflow-hidden">

						<!-- Card Header -->
						<div class="card-header login-card-header py-4 px-4 border-0">
							<div class="d-flex align-items-center gap-3">
								<div class="header-icon rounded-3 p-2">
									<i class="bi bi-person-circle fs-4 text-success-subtle"></i>
								</div>
								<div>
									<h5 class="mb-0 text-white fw-bold">LOGIN HERE</h5>
								</div>
							</div>
						</div>

						<!-- Card Body -->
						<div class="card-body p-4">
							<?php if (isset($_GET['error'])): ?>
						        <div class="alert alert-danger d-flex align-items-center py-2" role="alert">
						            <i class="bi bi-exclamation-triangle-fill me-2"></i>
						            <div class="small">Invalid username or password.</div>
						        </div>
						    <?php endif; ?>
							<form method="POST" action="auth/login.php">

								<div class="mb-3">
									<label for="uname" class="form-label small fw-semibold text-uppercase">Username</label>
									<div class="input-group">
										<span class="input-group-text bg-light border-end-0">
											<i class="bi bi-person text-muted"></i>
										</span>
										<input type="text" class="form-control border-start-0 ps-0" id="uname" name="uname" placeholder="Enter your username" required>
									</div>
								</div>
								<div class="mb-3">
									<label for="psw" class="form-label small fw-semibold text-uppercase">Password</label>
									<div class="input-group">
										<span class="input-group-text bg-light border-end-0">
											<i class="bi bi-lock text-muted"></i>
										</span>
										<input type="password" class="form-control border-start-0 ps-0" id="psw" name="psw" placeholder="Enter your password" required>
									</div>
								</div>
								<div class="d-flex justify-content-between align-items-center mb-4">
									<div class="form-check">
										<input class="form-check-input" type="checkbox" id="remember">
										<label class="form-check-label small text-muted" for="remember">Remember me</label>
									</div>
									<a href="#" class="small text-success text-decoration-none">Forgot password?</a>
								</div>

								<button type="submit" name="login" class="btn btn-login w-100 py-2 fw-bold">
									Sign In <i class="bi bi-arrow-right ms-1"></i>
								</button>

							</form>

							<hr class="my-3 text-muted">

							<p class="text-center small text-muted mb-0">
								New student? <a href="#" class="text-success fw-semibold text-decoration-none">Request access</a>
							</p>
						</div>
					</div>
				</div>

			</div>
		</div>
	</section>

	<!-- Footer -->
	<footer class="text-center py-4">
		<small class="text-muted">© 2025 studentTRACK — Academic Tracking System</small>
	</footer>

	<!-- Bootstrap JS -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>