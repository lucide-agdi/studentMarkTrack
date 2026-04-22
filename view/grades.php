<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
$username = $_SESSION['username'];
require_once '../includes/db.php';

// Pagination configuration
$limit = 10; 
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, $page);
$offset = ($page - 1) * $limit;

// Sorting configuration
$allowed_sorts = ['grade_id', 'student', 'subject', 'grades'];
$sort = isset($_GET['sort']) && in_array($_GET['sort'], $allowed_sorts) ? $_GET['sort'] : 'student';
$order = isset($_GET['order']) && strtolower($_GET['order']) === 'desc' ? 'DESC' : 'ASC';

// Map variables to actual table columns for the JOIN
$sort_column = 'g.grade_id';
if ($sort === 'student') $sort_column = 's.firstname';
if ($sort === 'subject') $sort_column = 'sub.subject_name';
if ($sort === 'grades') $sort_column = 'g.grades';

// Total records for pagination calculation
$total_result = mysqli_query($con, "SELECT COUNT(grade_id) AS total FROM grades");
$total_row = mysqli_fetch_assoc($total_result);
$total_records = $total_row['total'];
$total_pages = ceil($total_records / $limit);

// Fetch grade records utilizing inner joins to resolve relationship mappings
$query = "SELECT g.grade_id, g.student_id, g.subject_id, s.firstname, s.lastname, sub.subject_name, g.grades 
          FROM grades g
          LEFT JOIN student s ON g.student_id = s.student_id 
          LEFT JOIN subject sub ON g.subject_id = sub.subject_id
          ORDER BY $sort_column $order LIMIT $limit OFFSET $offset";
$result = mysqli_query($con, $query);

$next_order = $order === 'ASC' ? 'desc' : 'asc';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>StudentTrack | Grades Ledger</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/styles.css">
    <style>
        .sort-icon { font-size: 0.8rem; color: #adb5bd; }
        .table-header-link { color: inherit; text-decoration: none; }
        .table-header-link:hover { color: #f39c12; }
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
                <li class="nav-item"><a class="nav-link px-3" href="students.php"><i class="bi bi-people me-2"></i>Students</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="courses.php"><i class="bi bi-book me-2"></i>Courses</a></li>
                <li class="nav-item"><a class="nav-link active px-3" href="grades.php"><i class="bi bi-award me-2"></i>Grades</a></li>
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
            <li class="nav-item mb-2"><a class="nav-link text-body px-3 py-3 rounded" href="students.php"><i class="bi bi-people me-3"></i> Students</a></li>
            <li class="nav-item mb-2"><a class="nav-link text-body px-3 py-3 rounded" href="courses.php"><i class="bi bi-book me-3"></i> Courses</a></li>
            <li class="nav-item mb-2"><a class="nav-link active px-3 py-3 rounded text-success bg-success-subtle fw-bold" href="grades.php"><i class="bi bi-award me-3"></i> Grades</a></li>
            <li class="nav-item mb-2"><a class="nav-link text-body px-3 py-3 rounded" href="report.php"><i class="bi bi-file-earmark-bar-graph me-3"></i> Report</a></li>
        </ul>
        <div class="mt-auto border-top pt-4">
            <a href="../auth/logout.php" class="btn btn-outline-danger w-100 py-2 fw-bold"><i class="bi bi-box-arrow-left me-2"></i> Sign Out</a>
        </div>
    </div>
</div>

<main class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1">View Grades</h1>
            <p class="text-muted mb-0">Record and review student performance.</p>
        </div>
        <div class="d-flex gap-2 w-100 w-md-auto">
            <div class="input-group shadow-sm" style="max-width: 300px;">
                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" id="searchInput" class="form-control border-start-0 ps-0" placeholder="Search student or course...">
            </div>
            <a href="../manipulate/add_grades.php" class="btn btn-success text-white px-4 py-2 rounded shadow-sm fw-bold fs-6 d-flex align-items-center text-nowrap">
                <i class="bi bi-plus-circle-fill me-2 fs-5"></i> Enter New Grade
            </a>
        </div>
    </div>

    <!-- Grade Table with Filters and Sorting -->
    <div class="card border-0 shadow-sm rounded-3 overflow-hidden mb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 bg-white">
                <thead class="bg-light">
                    <tr>
                        <th class="py-3 px-4 border-bottom">
                            <a href="?sort=grade_id&order=<?php echo $sort === 'grade_id' ? $next_order : 'asc'; ?>" class="table-header-link fw-bold text-muted text-nowrap" style="font-size: 0.85rem; letter-spacing: 0.5px;">
                                REC NO. <i class="bi bi-arrow-down-up sort-icon ms-1"></i>
                            </a>
                        </th>
                        <th class="py-3 px-4 border-bottom">
                            <a href="?sort=student&order=<?php echo $sort === 'student' ? $next_order : 'asc'; ?>" class="table-header-link fw-bold text-muted text-nowrap" style="font-size: 0.85rem; letter-spacing: 0.5px;">
                                ENROLLED STUDENT <i class="bi bi-arrow-down-up sort-icon ms-1"></i>
                            </a>
                        </th>
                        <th class="py-3 px-4 border-bottom">
                            <a href="?sort=subject&order=<?php echo $sort === 'subject' ? $next_order : 'asc'; ?>" class="table-header-link fw-bold text-muted text-nowrap" style="font-size: 0.85rem; letter-spacing: 0.5px;">
                                ASSIGNED SUBJECT <i class="bi bi-arrow-down-up sort-icon ms-1"></i>
                            </a>
                        </th>
                        <th class="py-3 px-4 border-bottom">
                            <a href="?sort=grades&order=<?php echo $sort === 'grades' ? $next_order : 'asc'; ?>" class="table-header-link fw-bold text-muted text-nowrap" style="font-size: 0.85rem; letter-spacing: 0.5px;">
                                RECORDED GRADE <i class="bi bi-arrow-down-up sort-icon ms-1"></i>
                            </a>
                        </th>
                        <th class="py-3 px-4 border-bottom text-muted fw-bold" style="font-size: 0.85rem; letter-spacing: 0.5px;">REMARKS</th>
                        <th class="py-3 px-4 border-bottom text-end text-muted fw-bold" style="font-size: 0.85rem; letter-spacing: 0.5px;">ACTIONS</th>
                    </tr>
                </thead>
                <tbody id="gradeTableBody">
                    <?php
                    // Array processing for dropdown grouping
                    $rows_data = [];
                    if ($result && mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            // Using arrays to aggregate adjacent entries securely
                            $last_index = count($rows_data) - 1;
                            if ($last_index >= 0 && $rows_data[$last_index][0]['student_id'] === $row['student_id']) {
                                $rows_data[$last_index][] = $row; // append to existing cluster
                            } else {
                                $rows_data[] = [$row]; // generate new cluster
                            }
                        }
                    }
                    
                    if (!empty($rows_data)) {
                        foreach ($rows_data as $groupIndex => $gradesArr) {
                            $hasMultiple = count($gradesArr) > 1;
                            
                            // Render clustered rows dynamically
                            foreach ($gradesArr as $i => $row) {
                                $isFirst = ($i === 0);
                                $gradeId = str_pad($row['grade_id'], 3, '0', STR_PAD_LEFT);
                                $studentName = isset($row['firstname']) ? htmlspecialchars($row['firstname'] . ' ' . $row['lastname']) : '<i class="text-danger">Unassigned Student</i>';
                                $subjectName = isset($row['subject_name']) ? htmlspecialchars($row['subject_name']) : '<i class="text-danger">Unassigned Subject</i>';
                                $score = (int)$row['grades'];
                                
                                $badgeClass = 'bg-danger-subtle text-danger border-danger-subtle'; // F range
                                if ($score >= 90) $badgeClass = 'bg-success-subtle text-success border-success-subtle';
                                elseif ($score >= 80) $badgeClass = 'bg-primary-subtle text-primary border-primary-subtle';
                                elseif ($score >= 70) $badgeClass = 'bg-warning-subtle text-warning border-warning-subtle';
                                elseif ($score >= 60) $badgeClass = 'bg-secondary-subtle text-secondary border-secondary-subtle';
                                
                                $remarks = ($score > 50) ? '<span class="fw-bold text-success"><i class="bi bi-check-circle me-1"></i>PASSED</span>' : '<span class="fw-bold text-danger"><i class="bi bi-x-circle me-1"></i>FAILED</span>';
                                
                                $collapseClass = !$isFirst ? "collapse collapse-student-{$row['student_id']}-{$groupIndex} bg-light" : "";
                    ?>
                    <tr class="<?php echo $collapseClass; ?>">
                        <td class="py-3 px-4 fw-medium text-muted" style="font-size: 0.85rem;">#<?php echo $gradeId; ?></td>
                        <td class="py-3 px-4 fw-bold text-dark" style="font-size: 0.9rem;">
                            <?php if ($isFirst): ?>
                                <div class="d-flex align-items-center justify-content-between">
                                    <a href="../view/student_grades.php?id=<?php echo $row['student_id']; ?>" class="text-decoration-none text-dark d-flex align-items-center table-header-link" title="View Full Academic Transcript">
                                        <div class="bg-light border rounded-circle p-2 me-2 d-flex align-items-center justify-content-center text-muted" style="width:32px; height:32px;">
                                            <i class="bi bi-person"></i>
                                        </div>
                                        <span class="text-primary text-decoration-underline-hover me-2"><?php echo $studentName; ?></span>
                                    </a>
                                    <?php if ($hasMultiple): ?>
                                        <button class="btn btn-sm btn-outline-secondary py-0 px-2 fw-bold" type="button" data-bs-toggle="collapse" data-bs-target=".collapse-student-<?php echo $row['student_id'] . '-' . $groupIndex; ?>" aria-expanded="false" title="Expand related courses">
                                            <i class="bi bi-chevron-down" style="font-size: 0.7rem;"></i> <?php echo count($gradesArr) - 1; ?> MORE
                                        </button>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <div class="d-flex align-items-center text-muted opacity-50 ms-4 ps-2">
                                    <i class="bi bi-arrow-return-right me-3 fs-5"></i> 
                                    <span class="fst-italic" style="font-size: 0.8rem;">Additional assignment</span>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="py-3 px-4 fw-medium text-secondary" style="font-size: 0.9rem;"><?php echo $subjectName; ?></td>
                        <td class="py-3 px-4">
                            <span class="badge border px-2 py-1 grade-badge fs-6 <?php echo $badgeClass; ?>"><?php echo $score; ?></span>
                        </td>
                        <td class="py-3 px-4" style="font-size: 0.9rem;">
                            <?php echo $remarks; ?>
                        </td>
                        <td class="py-3 px-4 text-end text-nowrap">
                            <a href="../manipulate/update-grades.php?id=<?php echo $row['grade_id']; ?>" class="btn btn-sm btn-light border text-primary me-1 py-1 px-2" title="Update Details">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <a href="../manipulate/delete_grades.php?id=<?php echo $row['grade_id']; ?>" class="btn btn-sm btn-light border text-danger py-1 px-2" onclick="return confirm('Please confirm you want to delete this recorded grade. This is permanent.');" title="Delete Entry">
                                <i class="bi bi-trash3-fill"></i>
                            </a>
                        </td>
                    </tr>
                    <?php
                            } // End inner loop
                        } // End outer loop
                    } else {
                        echo '<tr><td colspan="6" class="py-5 text-center text-muted"><i class="bi bi-inbox fs-2 d-block mb-3 text-secondary"></i>No grades recorded yet.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
    <nav aria-label="Grade pagination" class="d-flex justify-content-end mt-2">
        <ul class="pagination shadow-sm">
            <?php 
                $prev_disabled = ($page <= 1) ? 'disabled' : '';
                $prev_page = $page - 1;
            ?>
            <li class="page-item <?php echo $prev_disabled; ?>">
                <a class="page-link text-success" href="?page=<?php echo $prev_page; ?>&sort=<?php echo $sort; ?>&order=<?php echo $order; ?>">Previous</a>
            </li>
            
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <?php $active = ($page == $i) ? 'active' : ''; ?>
                <li class="page-item <?php echo $active; ?>">
                    <a class="page-link <?php echo ($active == 'active') ? 'bg-success border-success text-white' : 'text-success'; ?>" href="?page=<?php echo $i; ?>&sort=<?php echo $sort; ?>&order=<?php echo $order; ?>"><?php echo $i; ?></a>
                </li>
            <?php endfor; ?>
            
            <?php 
                $next_disabled = ($page >= $total_pages) ? 'disabled' : '';
                $next_page = $page + 1;
            ?>
            <li class="page-item <?php echo $next_disabled; ?>">
                <a class="page-link text-success" href="?page=<?php echo $next_page; ?>&sort=<?php echo $sort; ?>&order=<?php echo $order; ?>">Next</a>
            </li>
        </ul>
    </nav>
    <?php endif; ?>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('searchInput').addEventListener('input', function() {
    let query = this.value;
    fetch('../manipulate/search_grades.php?q=' + encodeURIComponent(query))
        .then(response => response.text())
        .then(html => {
            document.getElementById('gradeTableBody').innerHTML = html;
        });
});
</script>
</body>
</html>
