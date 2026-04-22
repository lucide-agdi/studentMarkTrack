<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
$username = $_SESSION['username'];
require_once '../includes/db.php';

// 1. Total Metrics & Pass/Fail Aggregation
$metrics_query = "SELECT 
    COUNT(grade_id) as total_grades,
    SUM(CASE WHEN grades > 50 THEN 1 ELSE 0 END) as passed_grades,
    SUM(CASE WHEN grades <= 50 THEN 1 ELSE 0 END) as failed_grades,
    AVG(grades) as overall_system_average
FROM grades";
$metrics_result = mysqli_query($con, $metrics_query);
$metrics = mysqli_fetch_assoc($metrics_result);

$total_grades = (int)$metrics['total_grades'];
$passed = (int)$metrics['passed_grades'];
$failed = (int)$metrics['failed_grades'];
$sys_avg = $total_grades > 0 ? number_format((float)$metrics['overall_system_average'], 1) : 'N/A';

$pass_percentage = $total_grades > 0 ? round(($passed / $total_grades) * 100) : 0;
$fail_percentage = $total_grades > 0 ? round(($failed / $total_grades) * 100) : 0;

// 2. Top Performers Leaderboard
$top_query = "SELECT s.student_id, s.firstname, s.lastname, AVG(g.grades) as overall_avg, COUNT(g.grade_id) as subjects_count
              FROM student s
              JOIN grades g ON s.student_id = g.student_id
              GROUP BY s.student_id
              HAVING subjects_count > 0
              ORDER BY overall_avg DESC
              LIMIT 10";
$top_result = mysqli_query($con, $top_query);

// 3. Course Average Performance
$course_query = "SELECT sub.subject_name, AVG(g.grades) as average_score, COUNT(g.grade_id) as enrolled_count
                 FROM subject sub
                 LEFT JOIN grades g ON sub.subject_id = g.subject_id
                 GROUP BY sub.subject_id
                 ORDER BY average_score DESC";
$course_result = mysqli_query($con, $course_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>StudentTrack | Analytics Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/styles.css">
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
                <li class="nav-item"><a class="nav-link px-3" href="students.php"><i class="bi bi-people me-2"></i>Students</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="courses.php"><i class="bi bi-book me-2"></i>Courses</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="grades.php"><i class="bi bi-award me-2"></i>Grades</a></li>
                <li class="nav-item"><a class="nav-link active px-3" href="report.php"><i class="bi bi-file-earmark-bar-graph me-2"></i>Report</a></li>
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
            <li class="nav-item mb-2"><a class="nav-link text-body px-3 py-3 rounded" href="students.php"><i class="bi bi-people me-3"></i> Students</a></li>
            <li class="nav-item mb-2"><a class="nav-link text-body px-3 py-3 rounded" href="courses.php"><i class="bi bi-book me-3"></i> Courses</a></li>
            <li class="nav-item mb-2"><a class="nav-link text-body px-3 py-3 rounded" href="grades.php"><i class="bi bi-award me-3"></i> Grades</a></li>
            <li class="nav-item mb-2"><a class="nav-link active px-3 py-3 rounded text-success bg-success-subtle fw-bold" href="report.php"><i class="bi bi-file-earmark-bar-graph me-3"></i> Report</a></li>
        </ul>
        <div class="mt-auto border-top pt-4">
            <a href="../auth/logout.php" class="btn btn-outline-danger w-100 py-2 fw-bold"><i class="bi bi-box-arrow-left me-2"></i> Sign Out</a>
        </div>
    </div>
</div>

<main class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-5 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Analytical Report</h1>
            <p class="text-muted mb-0 fs-6">Comprehensive insights regarding student performance metrics</p>
        </div>
        <button onclick="window.print()" class="btn btn-outline-secondary px-4 py-2 rounded shadow-sm fw-bold fs-6 d-flex align-items-center">
            <i class="bi bi-printer me-2 fs-5"></i> Print Report
        </button>
    </div>

    <!-- Top Statistical Overview Cards -->
    <div class="row g-4 mb-5">
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm p-4 stat-card h-100 position-relative overflow-hidden">
                <div class="position-absolute end-0 top-0 mt-4 me-4 text-warning opacity-25">
                    <i class="bi bi-trophy-fill" style="font-size: 3rem;"></i>
                </div>
                <div class="text-muted fw-bold text-uppercase tracking-wide small mb-3">Overall System Average</div>
                <div class="h1 mb-0 fw-bold <?php echo ($total_grades > 0 && floatval($sys_avg) >= 50) ? 'text-success' : 'text-danger'; ?>"><?php echo $sys_avg; ?><?php echo $total_grades > 0 ? '%' : ''; ?></div>
                <div class="text-muted small mt-2">Calculated from <?php echo $total_grades; ?> recorded grades</div>
            </div>
        </div>
        
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm p-4 stat-card h-100 position-relative overflow-hidden">
                <div class="position-absolute end-0 top-0 mt-4 me-4 text-success opacity-25">
                    <i class="bi bi-check-circle-fill" style="font-size: 3rem;"></i>
                </div>
                <div class="text-muted fw-bold text-uppercase tracking-wide small mb-3">Pass Volume (>50%)</div>
                <div class="h1 mb-0 fw-bold text-success"><?php echo $pass_percentage; ?>%</div>
                <div class="text-muted small mt-2"><?php echo $passed; ?> total passing assignments</div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm p-4 stat-card h-100 position-relative overflow-hidden">
                <div class="position-absolute end-0 top-0 mt-4 me-4 text-danger opacity-25">
                    <i class="bi bi-x-circle-fill" style="font-size: 3rem;"></i>
                </div>
                <div class="text-muted fw-bold text-uppercase tracking-wide small mb-3">Fail Volume (<50%)</div>
                <div class="h1 mb-0 fw-bold text-danger"><?php echo $fail_percentage; ?>%</div>
                <div class="text-muted small mt-2"><?php echo $failed; ?> assignments failing to reach baseline</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Top Performing Students Module -->
        <div class="col-12 col-lg-7">
            <div class="card border-0 shadow-sm h-100 rounded-3 overflow-hidden">
                <div class="card-header bg-white py-3 px-4 border-bottom d-flex align-items-center justify-content-between">
                    <h5 class="mb-0 fw-bold fs-6 text-dark"><i class="bi bi-award text-warning me-2"></i> Top Performers (Leaderboard)</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="py-3 px-4 text-muted fw-bold border-bottom" style="font-size: 0.8rem; letter-spacing: 0.5px;">RANK</th>
                                <th class="py-3 px-4 text-muted fw-bold border-bottom" style="font-size: 0.8rem; letter-spacing: 0.5px;">STUDENT</th>
                                <th class="py-3 px-4 text-muted fw-bold border-bottom text-center" style="font-size: 0.8rem; letter-spacing: 0.5px;">COURSES EXAMINED</th>
                                <th class="py-3 px-4 text-muted fw-bold border-bottom text-end" style="font-size: 0.8rem; letter-spacing: 0.5px;">CUMULATIVE GPA</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($top_result && mysqli_num_rows($top_result) > 0) {
                                $rank = 1;
                                while ($row = mysqli_fetch_assoc($top_result)) {
                                    $studentName = htmlspecialchars($row['firstname'] . ' ' . $row['lastname']);
                                    $avg = number_format((float)$row['overall_avg'], 1);
                                    
                                    // Visual stylings for leaders
                                    $rankIcon = $rank;
                                    if ($rank === 1) $rankIcon = '<i class="bi bi-1-circle-fill text-warning fs-5"></i>';
                                    elseif ($rank === 2) $rankIcon = '<i class="bi bi-2-circle-fill text-secondary fs-5"></i>';
                                    elseif ($rank === 3) $rankIcon = '<i class="bi bi-3-circle-fill" style="color: #cd7f32; font-size: 1.25rem;"></i>';
                            ?>
                            <tr>
                                <td class="py-3 px-4 fw-bold text-muted"><?php echo $rankIcon; ?></td>
                                <td class="py-3 px-4 fw-bold text-dark">
                                    <a href="student_grades.php?id=<?php echo $row['student_id']; ?>" class="text-decoration-none text-primary d-flex align-items-center table-header-link" title="View Full Report">
                                        <div class="bg-primary-subtle border rounded-circle p-1 me-2 d-flex align-items-center justify-content-center text-primary" style="width:28px; height:28px;">
                                            <i class="bi bi-person" style="font-size: 0.8rem;"></i>
                                        </div>    
                                        <?php echo $studentName; ?>
                                    </a>
                                </td>
                                <td class="py-3 px-4 text-center fw-medium text-body"><?php echo $row['subjects_count']; ?></td>
                                <td class="py-3 px-4 text-end">
                                    <span class="badge <?php echo $avg >= 50 ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle'; ?> fs-6 px-3 py-2">
                                        <?php echo $avg; ?>%
                                    </span>
                                </td>
                            </tr>
                            <?php
                                    $rank++;
                                }
                            } else {
                                echo '<tr><td colspan="4" class="py-5 text-center text-muted"><i class="bi bi-inbox fs-3 d-block mb-2 text-secondary"></i>Insufficient grade data available.</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Course Performance Module -->
        <div class="col-12 col-lg-5">
            <div class="card border-0 shadow-sm h-100 rounded-3">
                <div class="card-header bg-white py-3 px-4 border-bottom d-flex align-items-center justify-content-between">
                    <h5 class="mb-0 fw-bold fs-6 text-dark"><i class="bi bi-clipboard-data text-primary me-2"></i> Subject Curriculum Variance</h5>
                </div>
                <div class="card-body p-4 pt-4">
                    <?php
                    if ($course_result && mysqli_num_rows($course_result) > 0) {
                        while ($course = mysqli_fetch_assoc($course_result)) {
                            $cName = htmlspecialchars($course['subject_name']);
                            $enrolled = (int)$course['enrolled_count'];
                            
                            if ($enrolled > 0) {
                                $avg_score = number_format((float)$course['average_score'], 1);
                                
                                $barColor = 'bg-danger';
                                if ($avg_score >= 90) $barColor = 'bg-success';
                                elseif ($avg_score >= 80) $barColor = 'bg-primary';
                                elseif ($avg_score >= 70) $barColor = 'bg-warning';
                                elseif ($avg_score >= 60) $barColor = 'bg-secondary';
                                
                                $statusIcon = $avg_score > 50 ? '<i class="bi bi-arrow-up-right text-success ms-2 fs-6"></i>' : '<i class="bi bi-arrow-down-right text-danger ms-2 fs-6"></i>';
                            } else {
                                $avg_score = 'N/A';
                                $barColor = 'bg-light';
                                $statusIcon = '';
                            }
                    ?>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2 align-items-center">
                            <div>
                                <span class="fw-bold text-dark fs-6 d-block"><?php echo $cName; ?></span>
                                <span class="text-muted fw-medium" style="font-size: 0.75rem;"><i class="bi bi-person me-1"></i><?php echo $enrolled; ?> Enrolled</span>
                            </div>
                            <div class="text-end">
                                <span class="fw-bold fs-6 <?php echo $enrolled > 0 && $avg_score > 50 ? 'text-success' : ($enrolled > 0 ? 'text-danger' : 'text-muted'); ?>"><?php echo $enrolled > 0 ? $avg_score . '%' : 'Unattempted'; ?></span>
                                <?php echo $statusIcon; ?>
                            </div>
                        </div>
                        <?php if ($enrolled > 0): ?>
                        <div class="progress shadow-none" style="height: 10px; background-color: #e9ecef; border-radius: 8px;">
                            <div class="progress-bar <?php echo $barColor; ?>" role="progressbar" style="width: <?php echo $avg_score; ?>%; border-radius: 8px;" aria-valuenow="<?php echo $avg_score; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <?php else: ?>
                        <div class="progress shadow-none" style="height: 10px; background-color: #f8f9fa; border-radius: 8px;">
                            <div class="progress-bar bg-light" role="progressbar" style="width: 100%; border-radius: 8px;"></div>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php
                        }
                    } else {
                        echo '<div class="py-5 text-center text-muted"><i class="bi bi-book fs-3 d-block mb-3 text-secondary"></i>No curriculum mapped on system.</div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
