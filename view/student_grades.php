<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
$username = $_SESSION['username'];
require_once '../includes/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: students.php");
    exit();
}
$student_id = (int)$_GET['id'];

// Retrieve requested student information
$stmt = $con->prepare("SELECT student_id, firstname, lastname, gender FROM student WHERE student_id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$stu_result = $stmt->get_result();
if ($stu_result->num_rows === 0) {
    header("Location: students.php");
    exit();
}
$studentInfo = $stu_result->fetch_assoc();
$fullname = htmlspecialchars($studentInfo['firstname'] . ' ' . $studentInfo['lastname']);
$stmt->close();

// Query isolating exact course assignments
$query = "SELECT g.grade_id, sub.subject_name, g.grades 
          FROM grades g
          JOIN subject sub ON g.subject_id = sub.subject_id
          WHERE g.student_id = $student_id
          ORDER BY sub.subject_name ASC";
$result = mysqli_query($con, $query);

$totalScore = 0;
$courseCount = 0;
$gradesList = [];

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $gradesList[] = $row;
        $totalScore += (int)$row['grades'];
        $courseCount++;
    }
}

$average = $courseCount > 0 ? round($totalScore / $courseCount, 1) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>StudentTrack | <?php echo $fullname; ?>'s Transcript</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/styles.css">
    <style>
        .grade-badge { width: 50px; display: inline-block; text-align: center; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-md navbar-light bg-white border-bottom sticky-top py-2 shadow-sm">
    <div class="container">
        <a class="navbar-brand text-success fw-bold d-flex align-items-center" href="dashboard.php">
            <i class="bi bi-mortarboard-fill me-2 fs-4"></i> StudentTrack
        </a>
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse d-none d-md-flex align-items-center justify-content-between" id="desktopNav">
            <ul class="navbar-nav me-auto mb-2 mb-md-0 ms-4">
                <li class="nav-item"><a class="nav-link px-3" href="dashboard.php"><i class="bi bi-house-door me-2"></i>Dashboard</a></li>
                <li class="nav-item"><a class="nav-link active px-3" href="students.php"><i class="bi bi-people me-2"></i>Students</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="courses.php"><i class="bi bi-book me-2"></i>Courses</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="grades.php"><i class="bi bi-award me-2"></i>Grades</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="report.php"><i class="bi bi-file-earmark-bar-graph me-2"></i>Report</a></li>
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
            <li class="nav-item mb-2"><a class="nav-link text-body px-3 py-3 rounded" href="dashboard.php"><i class="bi bi-house-door me-3"></i> Dashboard</a></li>
            <li class="nav-item mb-2"><a class="nav-link active px-3 py-3 rounded text-success bg-success-subtle fw-bold" href="students.php"><i class="bi bi-people me-3"></i> Students</a></li>
            <li class="nav-item mb-2"><a class="nav-link text-body px-3 py-3 rounded" href="courses.php"><i class="bi bi-book me-3"></i> Courses</a></li>
            <li class="nav-item mb-2"><a class="nav-link text-body px-3 py-3 rounded" href="grades.php"><i class="bi bi-award me-3"></i> Grades</a></li>
            <li class="nav-item mb-2"><a class="nav-link text-body px-3 py-3 rounded" href="report.php"><i class="bi bi-file-earmark-bar-graph me-3"></i> Report</a></li>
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
                    <h1 class="h3 fw-bold mb-1">Academic Transcript</h1>
                    <p class="text-muted mb-0">Reviewing detailed academic record.</p>
                </div>
                <a href="students.php" class="btn btn-light border px-4 py-2 shadow-sm fw-medium align-items-center">
                    <i class="bi bi-arrow-left me-2"></i> Back to Directory
                </a>
            </div>

            <!-- Student Profile Summary -->
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden mb-4 bg-white">
                <div class="card-body p-4 p-md-5 d-flex flex-column flex-md-row align-items-center justify-content-between">
                    <div class="d-flex align-items-center mb-4 mb-md-0">
                        <div class="bg-primary-subtle rounded-circle p-4 me-4 d-flex align-items-center justify-content-center text-primary" style="width:80px; height:80px;">
                            <i class="bi bi-person-badge fs-1"></i>
                        </div>
                        <div>
                            <h2 class="h4 fw-bold mb-1"><?php echo $fullname; ?></h2>
                            <p class="text-muted mb-0 d-flex align-items-center gap-3">
                                <span><i class="bi bi-fingerprint"></i> ID: <?php echo str_pad($studentInfo['student_id'], 3, '0', STR_PAD_LEFT); ?></span>
                                <span>
                                    <?php if ($studentInfo['gender'] == 'M'): ?>
                                        <i class="bi bi-gender-male text-primary"></i> Male
                                    <?php elseif ($studentInfo['gender'] == 'F'): ?>
                                        <i class="bi bi-gender-female" style="color: #d81b60;"></i> Female
                                    <?php else: ?>
                                        <i class="bi bi-gender-ambiguous"></i> Other
                                    <?php endif; ?>
                                </span>
                            </p>
                        </div>
                    </div>
                    
                    <div class="text-center text-md-end">
                        <p class="text-uppercase tracking-wide text-muted fw-bold small mb-1">Overall Average</p>
                        <?php 
                            $avgColor = 'text-danger';
                            if ($average >= 90) $avgColor = 'text-success';
                            elseif ($average >= 80) $avgColor = 'text-primary';
                            elseif ($average >= 70) $avgColor = 'text-warning';
                            elseif ($average >= 60) $avgColor = 'text-secondary';
                        ?>
                        <div class="display-5 fw-bold <?php echo $avgColor; ?>"><?php echo $courseCount > 0 ? $average . '%' : 'N/A'; ?></div>
                        <p class="text-muted small mb-0 mt-1">Based on <?php echo $courseCount; ?> enrolled courses</p>
                    </div>
                </div>
            </div>

            <!-- Transcript Table -->
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 bg-white">
                        <thead class="bg-light">
                            <tr>
                                <th class="py-3 px-4 border-bottom text-muted fw-bold" style="font-size: 0.85rem; letter-spacing: 0.5px;">COURSE NAME</th>
                                <th class="py-3 px-4 border-bottom text-muted fw-bold" style="font-size: 0.85rem; letter-spacing: 0.5px;">FINAL SCORE</th>
                                <th class="py-3 px-4 border-bottom text-muted fw-bold" style="font-size: 0.85rem; letter-spacing: 0.5px;">REMARKS</th>
                                <th class="py-3 px-4 border-bottom text-end text-muted fw-bold" style="font-size: 0.85rem; letter-spacing: 0.5px;">MANAGEMENT</th>
                            </tr>
                        </thead>
                        <tbody id="transcriptTableBody">
                            <?php
                            if ($courseCount > 0) {
                                foreach ($gradesList as $row) {
                                    $subjectName = htmlspecialchars($row['subject_name']);
                                    $score = (int)$row['grades'];
                                    
                                    // Visual styling based on grade percentage
                                    $badgeClass = 'bg-danger-subtle text-danger border-danger-subtle'; // F range
                                    if ($score >= 90) $badgeClass = 'bg-success-subtle text-success border-success-subtle'; // A range
                                    elseif ($score >= 80) $badgeClass = 'bg-primary-subtle text-primary border-primary-subtle'; // B range
                                    elseif ($score >= 70) $badgeClass = 'bg-warning-subtle text-warning border-warning-subtle'; // C range
                                    elseif ($score >= 60) $badgeClass = 'bg-secondary-subtle text-secondary border-secondary-subtle'; // D range
                                    
                                    $remarks = ($score > 50) ? '<span class="fw-bold text-success"><i class="bi bi-check-circle me-1"></i>PASSED</span>' : '<span class="fw-bold text-danger"><i class="bi bi-x-circle me-1"></i>FAILED</span>';
                            ?>
                            <tr>
                                <td class="py-3 px-4 fw-medium text-dark" style="font-size: 0.95rem;">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-book text-muted me-3"></i>
                                        <?php echo $subjectName; ?>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="badge border px-2 py-1 grade-badge fs-6 <?php echo $badgeClass; ?>"><?php echo $score; ?></span>
                                </td>
                                <td class="py-3 px-4" style="font-size: 0.9rem;">
                                    <?php echo $remarks; ?>
                                </td>
                                <td class="py-3 px-4 text-end text-nowrap">
                                    <a href="../manipulate/update-grades.php?id=<?php echo $row['grade_id']; ?>" class="btn btn-sm btn-light border text-primary py-1 px-2" title="Adjust Grade">
                                        <i class="bi bi-pencil-square"></i> Adjust
                                    </a>
                                </td>
                            </tr>
                            <?php
                                }
                            } else {
                                echo '<tr><td colspan="4" class="py-5 text-center text-muted"><i class="bi bi-inbox fs-2 d-block mb-3 text-secondary"></i>No assessments found for this student.</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
