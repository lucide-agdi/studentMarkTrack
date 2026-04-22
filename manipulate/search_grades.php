<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    exit('Unauthorized');
}
require_once '../includes/db.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

if ($q !== '') {
    $searchTerm = "%$q%";
    // Execute a safe parameterized search checking student names or subject names
    // Modified to sort by student name first to enable visual grouping
    $stmt = $con->prepare("SELECT g.grade_id, g.student_id, g.subject_id, s.firstname, s.lastname, sub.subject_name, g.grades 
                           FROM grades g
                           LEFT JOIN student s ON g.student_id = s.student_id 
                           LEFT JOIN subject sub ON g.subject_id = sub.subject_id
                           WHERE s.firstname LIKE ? OR s.lastname LIKE ? OR sub.subject_name LIKE ?
                           ORDER BY s.firstname ASC, sub.subject_name ASC LIMIT 50");
    $stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // If search is cleared entirely, fallback
    $result = mysqli_query($con, "SELECT g.grade_id, g.student_id, g.subject_id, s.firstname, s.lastname, sub.subject_name, g.grades 
                                  FROM grades g
                                  LEFT JOIN student s ON g.student_id = s.student_id 
                                  LEFT JOIN subject sub ON g.subject_id = sub.subject_id 
                                  ORDER BY s.firstname ASC, sub.subject_name ASC LIMIT 10");
}

$rows_data = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $last_index = count($rows_data) - 1;
        if ($last_index >= 0 && $rows_data[$last_index][0]['student_id'] === $row['student_id']) {
            $rows_data[$last_index][] = $row;
        } else {
            $rows_data[] = [$row];
        }
    }
}

if (!empty($rows_data)) {
    foreach ($rows_data as $groupIndex => $gradesArr) {
        $hasMultiple = count($gradesArr) > 1;
        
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
    echo '<tr><td colspan="6" class="py-5 text-center text-muted"><i class="bi bi-inbox fs-2 d-block mb-3 text-secondary"></i>No matching records found.</td></tr>';
}

if (isset($stmt)) {
    $stmt->close();
}
?>
