<?php

session_start();

if (isset($_SESSION['user_id'])) {

    $username = $_SESSION['username'];

    require_once '../includes/db.php';



    // Fetch dashboard statistics

    $totalStudentsQuery = mysqli_query($con, "SELECT COUNT(*) as count FROM student");

    $totalStudents = mysqli_fetch_assoc($totalStudentsQuery)['count'] ?? 0;



    $totalSubjectsQuery = mysqli_query($con, "SELECT COUNT(*) as count FROM subject");

    $totalSubjects = mysqli_fetch_assoc($totalSubjectsQuery)['count'] ?? 0;



    $totalGradesQuery = mysqli_query($con, "SELECT COUNT(*) as count FROM grades");

    $totalGrades = mysqli_fetch_assoc($totalGradesQuery)['count'] ?? 0;



    $averageGradeQuery = mysqli_query($con, "SELECT AVG(grades) as average FROM grades");

    $averageRow = mysqli_fetch_assoc($averageGradeQuery);

    $averageGrade = $averageRow['average'] ? number_format($averageRow['average'], 1) : '0.0';

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>StudentTrack | Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <link rel="stylesheet" href="../assets/styles.css">

</head>

<body>



<nav class="navbar navbar-expand-md navbar-light bg-white border-bottom sticky-top py-2 shadow-sm">

    <div class="container">

        <a class="navbar-brand text-success fw-bold d-flex align-items-center" href="#">

            <i class="bi bi-mortarboard-fill me-2 fs-4"></i> StudentTrack

        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">

            <span class="navbar-toggler-icon"></span>

        </button>



        <div class="collapse navbar-collapse d-none d-md-flex align-items-center justify-content-between" id="desktopNav">

            <ul class="navbar-nav me-auto mb-2 mb-md-0 ms-4">

                <li class="nav-item"><a class="nav-link active px-3" href="dashboard.php"><i class="bi bi-house-door me-2"></i>Dashboard</a></li>

                <li class="nav-item"><a class="nav-link px-3" href="students.php"><i class="bi bi-people me-2"></i>Students</a></li>

                <li class="nav-item"><a class="nav-link px-3" href="courses.php"><i class="bi bi-book me-2"></i>Courses</a></li>

                <li class="nav-item"><a class="nav-link px-3" href="grades.php"><i class="bi bi-award me-2"></i>Grades</a></li>

                <li class="nav-item"><a class="nav-link px-3" href="report.php"><i class="bi bi-file-earmark-bar-graph me-2"></i>Report</a></li>

            </ul>

            

            <div class="d-flex align-items-center">

                <div class="dropdown">

                    <a href="#" class="d-flex align-items-center text-decoration-none text-dark dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">

                        <img src="../images/avatar3.png" alt="Avatar" width="36" height="36" class="rounded-circle me-2 border">

                        <span class="fw-medium"><?php echo $username; ?></span>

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

                <h6 class="mb-1 fw-bold fs-5"><?php echo $username; ?></h6>

                <span class="badge bg-success-subtle text-success">Admin</span>

            </div>

        </div>

        

        <ul class="nav flex-column mb-auto fs-5">

            <li class="nav-item mb-2"><a class="nav-link active px-3 py-3 rounded text-success bg-success-subtle fw-bold" href="dashboard.php"><i class="bi bi-house-door me-3"></i> Dashboard</a></li>

            <li class="nav-item mb-2"><a class="nav-link text-body px-3 py-3 rounded" href="students.php"><i class="bi bi-people me-3"></i> Students</a></li>

            <li class="nav-item mb-2"><a class="nav-link text-body px-3 py-3 rounded" href="courses.php"><i class="bi bi-book me-3"></i> Courses</a></li>

            <li class="nav-item mb-2"><a class="nav-link text-body px-3 py-3 rounded" href="grades.php"><i class="bi bi-award me-3"></i> Grades</a></li>

            <li class="nav-item mb-2"><a class="nav-link text-body px-3 py-3 rounded" href="report.php"><i class="bi bi-file-earmark-bar-graph me-3"></i> Report</a></li>

        </ul>

        <div class="mt-auto border-top pt-4">

            <a href="logout.php" class="btn btn-outline-danger w-100 py-2 fw-bold"><i class="bi bi-box-arrow-left me-2"></i> Sign Out</a>

        </div>

    </div>

</div>



<main class="container py-5">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-5 gap-3">

        <div>

            <h1 class="h2 fw-bold mb-2">Dashboard</h1>

            <p class="text-muted mb-0 fs-5">Overview of your student management system</p>

        </div>

        <a href="../manipulate/register_student.php" class="btn btn-success text-white px-4 py-2 rounded shadow-sm fw-bold fs-6 d-flex align-items-center">

            <i class="bi bi-plus me-1 fs-5"></i> Add Student

        </a>

    </div>



    <div class="row g-4 mb-5">

        <div class="col-12 col-sm-6 col-xl-3">

            <div class="card border-0 shadow-sm p-4 stat-card h-100" >

                <div class="text-muted fw-bold text-uppercase tracking-wide small mb-3">Total Students</div>

                <div class="h1 mb-0 fw-bold" style="color: #f39c12;"><?php echo $totalStudents; ?></div>

                <div class="text-muted small mt-2">Currently registered</div>

            </div>

        </div>

        <div class="col-12 col-sm-6 col-xl-3">

            <div class="card border-0 shadow-sm p-4 stat-card h-100">

                <div class="text-muted fw-bold text-uppercase tracking-wide small mb-3">Subjects Offered</div>

                <div class="h1 mb-0 fw-bold text-primary"><?php echo $totalSubjects; ?></div>

                <div class="text-muted small mt-2">Across all departments</div>

            </div>

        </div>

        <div class="col-12 col-sm-6 col-xl-3">

            <div class="card border-0 shadow-sm p-4 stat-card h-100">

                <div class="text-muted fw-bold text-uppercase tracking-wide small mb-3">Grade Records</div>

                <div class="h1 mb-0 fw-bold text-success"><?php echo $totalGrades; ?></div>

                <div class="text-muted small mt-2">Total enrolled grades</div>

            </div>

        </div>

        <div class="col-12 col-sm-6 col-xl-3">

            <div class="card border-0 shadow-sm p-4 stat-card h-100">

                <div class="text-muted fw-bold text-uppercase tracking-wide small mb-3">Average Grade</div>

                <div class="h1 mb-0 fw-bold" style="color: #f39c12;"><?php echo $averageGrade; ?></div>

                <div class="text-muted small mt-2">Across all subjects</div>

            </div>

        </div>

    </div>



    <div class="row g-4">

        <!-- Recent Students -->

        <div class="col-12 col-lg-7">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white py-3 px-4 border-bottom d-flex align-items-center justify-content-between">

                    <h5 class="mb-0 fw-bold fs-6">Recent Students</h5>

                    <a href="students.php" class="btn btn-sm btn-outline-secondary fw-medium bg-white text-dark border">View All</a>

                </div>

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="bg-transparent">

                            <tr>

                                <th class="py-3 px-4 text-muted fw-bold border-bottom align-middle">STUDENT NO.</th>

                                <th class="py-3 px-4 text-muted fw-bold border-bottom align-middle">NAME</th>

                                <th class="py-3 px-4 text-muted fw-bold border-bottom align-middle">COURSE</th>

                                <th class="py-3 px-4 text-muted fw-bold border-bottom align-middle">STATUS</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php

                            $query = "SELECT * FROM student ORDER BY student_id DESC LIMIT 10";

                            $result = mysqli_query($con, $query);

                            if ($result && mysqli_num_rows($result) > 0) {

                                while ($row = mysqli_fetch_assoc($result)) {

                                    $studentNo = str_pad($row['student_id'], 3, '0', STR_PAD_LEFT);

                                    $fullName = htmlspecialchars($row['firstname'] . ' ' . $row['lastname']);

                                    // Default values for fields not in current DB schema

                                    $course = 'Registered Student'; 

                                    $status = 'ACTIVE';

                            ?>

                            <tr>

                                <td class="py-3 px-4 fw-medium" style="font-size: 0.9rem;"><?php echo $studentNo; ?></td>

                                <td class="py-3 px-4 fw-bold text-dark" style="font-size: 0.9rem;"><?php echo $fullName; ?></td>

                                <td class="py-3 px-4 text-body" style="font-size: 0.9rem;"><?php echo $course; ?></td>

                                <td class="py-3 px-4"><span class="text-success fw-bold" style="font-size: 0.8rem;"><?php echo $status; ?></span></td>

                            </tr>

                            <?php

                                }

                            } else {

                                echo '<tr><td colspan="4" class="py-4 text-center text-muted">No students registered yet.</td></tr>';

                            }

                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>



        <!-- Grade overview (DYNAMIC FROM DATABASE) -->

        <div class="col-12 col-lg-5">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white py-3 px-4 border-bottom d-flex align-items-center justify-content-between">

                    <h5 class="mb-0 fw-bold fs-6">Grade Overview</h5>

                    <a href="grades.php" class="btn btn-sm btn-outline-secondary fw-medium bg-white text-dark border">View Grades</a>

                </div>

                <div class="card-body p-4 pt-4">

                    <?php

                    // Fetch grade distribution for overview

                    $gradeDistributionQuery = "SELECT 

                        SUM(CASE WHEN grades BETWEEN 90 AND 100 THEN 1 ELSE 0 END) as count_a,

                        SUM(CASE WHEN grades BETWEEN 80 AND 89 THEN 1 ELSE 0 END) as count_b,

                        SUM(CASE WHEN grades BETWEEN 70 AND 79 THEN 1 ELSE 0 END) as count_c,

                        SUM(CASE WHEN grades < 70 THEN 1 ELSE 0 END) as count_d

                    FROM grades";

                    

                    $gradeDistributionResult = mysqli_query($con, $gradeDistributionQuery);

                    $distData = mysqli_fetch_assoc($gradeDistributionResult);

                    

                    $countA = (int)($distData['count_a'] ?? 0);

                    $countB = (int)($distData['count_b'] ?? 0);

                    $countC = (int)($distData['count_c'] ?? 0);

                    $countD = (int)($distData['count_d'] ?? 0);

                    

                    $totalGradesDist = $countA + $countB + $countC + $countD;

                    

                    if ($totalGradesDist > 0) {

                        $percentA = round(($countA / $totalGradesDist) * 100);

                        $percentB = round(($countB / $totalGradesDist) * 100);

                        $percentC = round(($countC / $totalGradesDist) * 100);

                        $percentD = round(($countD / $totalGradesDist) * 100);

                    } else {

                        $percentA = $percentB = $percentC = $percentD = 0;

                    }

                    ?>

                    

                    <div class="mb-4">

                        <div class="d-flex justify-content-between mb-2">

                            <span class="fw-bold text-dark fs-6">A (90-100)</span>

                            <span class="text-muted fw-medium" style="font-size: 0.9rem;"><?php echo $countA . ' (' . $percentA . '%)'; ?></span>

                        </div>

                        <div class="progress shadow-none" style="height: 10px; background-color: #e9ecef; border-radius: 8px;">

                            <div class="progress-bar" role="progressbar" style="width: <?php echo $percentA; ?>%;" aria-valuenow="<?php echo $percentA; ?>" aria-valuemin="0" aria-valuemax="100"></div>

                        </div>

                    </div>

                    

                    <div class="mb-4">

                        <div class="d-flex justify-content-between mb-2">

                            <span class="fw-bold text-dark fs-6">B (80-89)</span>

                            <span class="text-muted fw-medium" style="font-size: 0.9rem;"><?php echo $countB . ' (' . $percentB . '%)'; ?></span>

                        </div>

                        <div class="progress shadow-none" style="height: 10px; background-color: #e9ecef; border-radius: 8px;">

                            <div class="progress-bar bg-primary" role="progressbar" style="width: <?php echo $percentB; ?>%; border-radius: 8px;" aria-valuenow="<?php echo $percentB; ?>" aria-valuemin="0" aria-valuemax="100"></div>

                        </div>

                    </div>



                    <div class="mb-4">

                        <div class="d-flex justify-content-between mb-2">

                            <span class="fw-bold text-dark fs-6">C (70-79)</span>

                            <span class="text-muted fw-medium" style="font-size: 0.9rem;"><?php echo $countC . ' (' . $percentC . '%)'; ?></span>

                        </div>

                        <div class="progress shadow-none" style="height: 10px; background-color: #e9ecef; border-radius: 8px;">

                            <div class="progress-bar" role="progressbar" style="width: <?php echo $percentC; ?>%;" aria-valuenow="<?php echo $percentC; ?>" aria-valuemin="0" aria-valuemax="100"></div>

                        </div>

                    </div>



                    <div class="mb-0">

                        <div class="d-flex justify-content-between mb-2">

                            <span class="fw-bold text-dark fs-6">D (< 70)</span>

                            <span class="text-muted fw-medium" style="font-size: 0.9rem;"><?php echo $countD . ' (' . $percentD . '%)'; ?></span>

                        </div>

                        <div class="progress shadow-none" style="height: 10px; background-color: #e9ecef; border-radius: 8px;">

                            <div class="progress-bar" role="progressbar" style="width: <?php echo $percentD; ?>%;" aria-valuenow="<?php echo $percentD; ?>" aria-valuemin="0" aria-valuemax="100"></div>

                        </div>

                    </div>



                </div>

            </div>

        </div>

    </div>

</main>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

<?php

}

else{

    header("Location:../index.php");

    exit();

}

?>
