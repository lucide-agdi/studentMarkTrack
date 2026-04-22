<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

$username = $_SESSION['username'];
require_once '../includes/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: ../view/students.php");
    exit();
}

$student_id = (int)$_GET['id'];
$message = '';

if (isset($_POST['update_student'])) {
    $firstname = trim($_POST['first_name']);
    $lastname = trim($_POST['last_name']);
    $gender = $_POST['gender'];
    $birthdate = $_POST['dob'];

    $update_stmt = $con->prepare("UPDATE student SET firstname = ?, lastname = ?, gender = ?, birthdate = ? WHERE student_id = ?");
    if ($update_stmt) {
        $update_stmt->bind_param("ssssi", $firstname, $lastname, $gender, $birthdate, $student_id);
        if ($update_stmt->execute()) {
            $update_stmt->close();
            header("Location: ../view/students.php");
            exit();
        } else {
            $message = '<div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert"><i class="bi bi-exclamation-triangle-fill me-2"></i>Error updating student details.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
        }
        $update_stmt->close();
    } else {
        $message = '<div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert"><i class="bi bi-exclamation-triangle-fill me-2"></i>Database error.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
    }
}

// Fetch current student data to prepopulate form
$stmt = $con->prepare("SELECT firstname, lastname, gender, birthdate FROM student WHERE student_id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    header("Location: ../view/students.php");
    exit();
}
$student = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>StudentTrack | Update Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/styles.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-md navbar-light bg-white border-bottom sticky-top py-2 shadow-sm">
    <div class="container">
        <a class="navbar-brand text-success fw-bold d-flex align-items-center" href="../view/dashboard.php">
            <i class="bi bi-mortarboard-fill me-2 fs-4"></i> StudentTrack
        </a>
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse d-none d-md-flex align-items-center justify-content-between" id="desktopNav">
            <ul class="navbar-nav me-auto mb-2 mb-md-0 ms-4">
                <li class="nav-item"><a class="nav-link px-3" href="../view/dashboard.php"><i class="bi bi-house-door me-2"></i>Dashboard</a></li>
                <li class="nav-item"><a class="nav-link active px-3" href="../view/students.php"><i class="bi bi-people me-2"></i>Students</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="../view/courses.php"><i class="bi bi-book me-2"></i>Courses</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="../view/grades.php"><i class="bi bi-award me-2"></i>Grades</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="../view/report.php"><i class="bi bi-file-earmark-bar-graph me-2"></i>Report</a></li>
            </ul>
            
            <div class="d-flex align-items-center">
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none text-dark dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="../images/avatar3.png" alt="Avatar" width="36" height="36" class="rounded-circle me-2 border">
                        <span class="fw-medium"><?php echo htmlspecialchars($username); ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2" aria-labelledby="dropdownUser">
                        <li><a class="dropdown-item py-2" href="#"><i class="bi bi-person me-2 text-muted"></i> Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item py-2 text-danger" href="../auth/logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- Mobile Sidebar (Offcanvas) -->
<div class="offcanvas offcanvas-start d-md-none border-0" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
    <div class="offcanvas-header border-bottom bg-light">
        <h5 class="offcanvas-title text-success fw-bold d-flex align-items-center" id="mobileSidebarLabel"><i class="bi bi-mortarboard-fill me-2"></i> StudentTrack</h5>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column">
        <div class="d-flex align-items-center mb-4 pb-4 border-bottom">
            <img src="../images/avatar3.png" alt="Avatar" width="56" height="56" class="rounded-circle me-3 border">
            <div>
                <h6 class="mb-1 fw-bold fs-5"><?php echo htmlspecialchars($username); ?></h6>
                <span class="badge bg-success-subtle text-success">Admin</span>
            </div>
        </div>
        
        <ul class="nav flex-column mb-auto fs-5">
            <li class="nav-item mb-2"><a class="nav-link text-body px-3 py-3 rounded" href="../view/dashboard.php"><i class="bi bi-house-door me-3"></i> Dashboard</a></li>
            <li class="nav-item mb-2"><a class="nav-link active px-3 py-3 rounded text-success bg-success-subtle fw-bold" href="../view/students.php"><i class="bi bi-people me-3"></i> Students</a></li>
            <li class="nav-item mb-2"><a class="nav-link text-body px-3 py-3 rounded" href="../view/courses.php"><i class="bi bi-book me-3"></i> Courses</a></li>
            <li class="nav-item mb-2"><a class="nav-link text-body px-3 py-3 rounded" href="../view/grades.php"><i class="bi bi-award me-3"></i> Grades</a></li>
            <li class="nav-item mb-2"><a class="nav-link text-body px-3 py-3 rounded" href="../view/report.php"><i class="bi bi-file-earmark-bar-graph me-3"></i> Report</a></li>
        </ul>
        <div class="mt-auto border-top pt-4">
            <a href="../auth/logout.php" class="btn btn-outline-danger w-100 py-2 fw-bold"><i class="bi bi-box-arrow-left me-2"></i> Sign Out</a>
        </div>
    </div>
</div>

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
                <div>
                    <h1 class="h3 fw-bold mb-1 text-primary">Update Student</h1>
                    <p class="text-muted mb-0">Modify the student's personal details below.</p>
                </div>
                <a href="../view/students.php" class="btn btn-light border px-4 py-2 shadow-sm fw-medium align-items-center">
                    <i class="bi bi-arrow-left me-2"></i> Back to Directory
                </a>
            </div>

            <?php echo $message; ?>

            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4 p-md-5">
                    <form action="" method="POST">
                        <h5 class="text-primary fw-bold border-bottom pb-3 mb-4"><i class="bi bi-pencil-square text-primary me-2"></i> Edit Information</h5>
                        
                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label for="firstName" class="form-label fw-medium text-dark small text-uppercase tracking-wide">First Name</label>
                                <input type="text" class="form-control form-control-lg bg-light border-0 px-3 py-2 fs-6" id="firstName" name="first_name" value="<?php echo htmlspecialchars($student['firstname']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="lastName" class="form-label fw-medium text-dark small text-uppercase tracking-wide">Last Name</label>
                                <input type="text" class="form-control form-control-lg bg-light border-0 px-3 py-2 fs-6" id="lastName" name="last_name" value="<?php echo htmlspecialchars($student['lastname']); ?>" required>
                            </div>
                        </div>

                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label for="dob" class="form-label fw-medium text-dark small text-uppercase tracking-wide">Date of Birth</label>
                                <input type="date" class="form-control form-control-lg bg-light border-0 px-3 py-2 fs-6 text-muted" id="dob" name="dob" value="<?php echo htmlspecialchars($student['birthdate']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="gender" class="form-label fw-medium text-dark small text-uppercase tracking-wide">Gender</label>
                                <select class="form-select form-select-lg bg-light border-0 px-3 py-2 fs-6 text-muted" id="gender" name="gender" required>
                                    <option value="" disabled>Select Gender...</option>
                                    <option value="M" <?php echo ($student['gender'] === 'M') ? 'selected' : ''; ?>>Male</option>
                                    <option value="F" <?php echo ($student['gender'] === 'F') ? 'selected' : ''; ?>>Female</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-3 pt-4 border-top">
                            <a href="../view/students.php" class="btn btn-light border px-4 py-2 fw-medium">Cancel</a>
                            <button type="submit" name="update_student" class="btn btn-primary text-white px-5 py-2 shadow-sm fw-bold fs-6">
                                <i class="bi bi-save me-2"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
