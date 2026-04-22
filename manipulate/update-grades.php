<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
$username = $_SESSION['username'];
require_once '../includes/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: ../view/grades.php");
    exit();
}

$grade_id = (int)$_GET['id'];
$message = '';

if (isset($_POST['update_grade'])) {
    $student_id = (int)$_POST['student_id'];
    $subject_id = (int)$_POST['subject_id'];
    $score = (int)$_POST['grades'];

    if ($score < 0 || $score > 100) {
        $message = '<div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm"><i class="bi bi-exclamation-triangle-fill me-2"></i>Invalid Grade! Must be between 0 and 100.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    } else {
        $update_stmt = $con->prepare("UPDATE grades SET student_id = ?, subject_id = ?, grades = ? WHERE grade_id = ?");
        if ($update_stmt) {
            $update_stmt->bind_param("iiii", $student_id, $subject_id, $score, $grade_id);
            if ($update_stmt->execute()) {
                $update_stmt->close();
                header("Location: ../view/grades.php");
                exit();
            } else {
                $message = '<div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm"><i class="bi bi-exclamation-triangle-fill me-2"></i>Error overwriting grade details.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
            }
        }
    }
}

// Fetch current grade data
$stmt = $con->prepare("SELECT student_id, subject_id, grades FROM grades WHERE grade_id = ?");
$stmt->bind_param("i", $grade_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    header("Location: ../view/grades.php");
    exit();
}
$current_grade = $result->fetch_assoc();
$stmt->close();

// Fetch populating lists
$students_result = mysqli_query($con, "SELECT student_id, firstname, lastname FROM student ORDER BY firstname ASC");
$subjects_result = mysqli_query($con, "SELECT subject_id, subject_name FROM subject ORDER BY subject_name ASC");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>StudentTrack | Adjust Logged Grade</title>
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
                <li class="nav-item"><a class="nav-link px-3" href="../view/students.php"><i class="bi bi-people me-2"></i>Students</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="../view/courses.php"><i class="bi bi-book me-2"></i>Courses</a></li>
                <li class="nav-item"><a class="nav-link active px-3" href="../view/grades.php"><i class="bi bi-award me-2"></i>Grades</a></li>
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
            <li class="nav-item mb-2"><a class="nav-link text-body px-3 py-3 rounded" href="../view/students.php"><i class="bi bi-people me-3"></i> Students</a></li>
            <li class="nav-item mb-2"><a class="nav-link text-body px-3 py-3 rounded" href="../view/courses.php"><i class="bi bi-book me-3"></i> Courses</a></li>
            <li class="nav-item mb-2"><a class="nav-link active px-3 py-3 rounded text-success bg-success-subtle fw-bold" href="../view/grades.php"><i class="bi bi-award me-3"></i> Grades</a></li>
            <li class="nav-item mb-2"><a class="nav-link text-body px-3 py-3 rounded" href="../view/report.php"><i class="bi bi-file-earmark-bar-graph me-3"></i> Report</a></li>
        </ul>
        <div class="mt-auto border-top pt-4">
            <a href="../auth/logout.php" class="btn btn-outline-danger w-100 py-2 fw-bold"><i class="bi bi-box-arrow-left me-2"></i> Sign Out</a>
        </div>
    </div>
</div>

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-8">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
                <div>
                    <h1 class="h3 fw-bold mb-1 text-primary">Alter Existing Grade</h1>
                    <p class="text-muted mb-0">Modify the student's logged final grade or misassigned course details.</p>
                </div>
                <a href="../view/grades.php" class="btn btn-light border px-4 py-2 shadow-sm fw-medium align-items-center">
                    <i class="bi bi-arrow-left me-2"></i> Back to Ledger
                </a>
            </div>

            <?php echo $message; ?>

            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4 p-md-5">
                    <form action="" method="POST">
                        <h5 class="text-primary fw-bold border-bottom pb-3 mb-4"><i class="bi bi-pencil-square text-primary me-2"></i> Log Corrections</h5>
                        
                        <div class="mb-4">
                            <label for="studentAssignment" class="form-label fw-medium text-dark small text-uppercase tracking-wide">Target Student</label>
                            <select class="form-select form-select-lg bg-light border-0 px-3 py-2 fs-6 text-dark" id="studentAssignment" name="student_id" required>
                                <?php
                                if ($students_result && mysqli_num_rows($students_result) > 0) {
                                    while ($s = mysqli_fetch_assoc($students_result)) {
                                        $selected = ($current_grade['student_id'] == $s['student_id']) ? 'selected' : '';
                                        echo '<option value="' . $s['student_id'] . '" ' . $selected . '>' . htmlspecialchars($s['firstname'] . ' ' . $s['lastname']) . '</option>';
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label for="courseAssignment" class="form-label fw-medium text-dark small text-uppercase tracking-wide">Reassigned Course / Subject</label>
                            <select class="form-select form-select-lg bg-light border-0 px-3 py-2 fs-6 text-dark" id="courseAssignment" name="subject_id" required>
                                <?php
                                if ($subjects_result && mysqli_num_rows($subjects_result) > 0) {
                                    while ($sub = mysqli_fetch_assoc($subjects_result)) {
                                        $selected = ($current_grade['subject_id'] == $sub['subject_id']) ? 'selected' : '';
                                        echo '<option value="' . $sub['subject_id'] . '" ' . $selected . '>' . htmlspecialchars($sub['subject_name']) . '</option>';
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="mb-5">
                            <label for="recordedScore" class="form-label fw-medium text-dark small text-uppercase tracking-wide">Final Grade Value (%)</label>
                            <input type="number" min="0" max="100" class="form-control form-control-lg bg-light border-0 px-3 py-2 fs-6 fw-bold" id="recordedScore" name="grades" value="<?php echo htmlspecialchars($current_grade['grades']); ?>" required>
                        </div>

                        <div class="d-flex justify-content-end gap-3 pt-4 border-top">
                            <a href="../view/grades.php" class="btn btn-light border px-4 py-2 fw-medium">Cancel Changes</a>
                            <button type="submit" name="update_grade" class="btn btn-primary text-white px-5 py-2 shadow-sm fw-bold fs-6">
                                <i class="bi bi-save me-2"></i> Verify Update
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
