<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    exit('Unauthorized');
}
require_once '../includes/db.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

if ($q !== '') {
    $searchTerm = "%$q%";
    // Execute a safe parameterized search matching either first or last name
    $stmt = $con->prepare("SELECT * FROM student WHERE firstname LIKE ? OR lastname LIKE ? ORDER BY student_id DESC LIMIT 50");
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // If search is cleared entirely, fallback to defaults matching pagination configuration
    $result = mysqli_query($con, "SELECT * FROM student ORDER BY student_id DESC LIMIT 10");
}

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $studentNo = str_pad($row['student_id'], 3, '0', STR_PAD_LEFT);
        $fullName = htmlspecialchars($row['firstname'] . ' ' . $row['lastname']);
        $birthdate = date('F d, Y', strtotime($row['birthdate']));
?>
        <tr>
            <td class="py-3 px-4 fw-medium text-dark" style="font-size: 0.9rem;"><?php echo $studentNo; ?></td>
            <td class="py-3 px-4 fw-bold text-dark" style="font-size: 0.9rem;"><?php echo $fullName; ?></td>
            <td class="py-3 px-4 text-body" style="font-size: 0.9rem;">
                <?php if ($row['gender'] == 'M'): ?>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1"><i class="bi bi-gender-male me-1"></i>Male</span>
                <?php elseif ($row['gender'] == 'F'): ?>
                    <span class="badge px-2 py-1" style="background-color: #fce4ec; color: #d81b60; border: 1px solid #f8bbd0;"><i class="bi bi-gender-female me-1"></i>Female</span>
                <?php else: ?>
                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1"><i class="bi bi-gender-ambiguous me-1"></i>Other</span>
                <?php endif; ?>
            </td>
            <td class="py-3 px-4 text-body" style="font-size: 0.9rem;"><?php echo $birthdate; ?></td>
            <td class="py-3 px-4 text-end text-nowrap">
                <a href="../view/student_grades.php?id=<?php echo $row['student_id']; ?>" class="btn btn-sm btn-light border text-success me-1 py-1 px-2" title="View Grades">
                    <i class="bi bi-journal-text"></i>
                </a>
                <a href="../manipulate/update_student.php?id=<?php echo $row['student_id']; ?>" class="btn btn-sm btn-light border text-primary me-1 py-1 px-2" title="Update Student">
                    <i class="bi bi-pencil-square"></i>
                </a>
                <a href="../manipulate/delete_student.php?id=<?php echo $row['student_id']; ?>" class="btn btn-sm btn-light border text-danger py-1 px-2" onclick="return confirm('Are you sure you want to permanently delete this student record?');" title="Delete Student">
                    <i class="bi bi-trash3-fill"></i>
                </a>
            </td>
        </tr>
<?php
    }
} else {
    echo '<tr><td colspan="5" class="py-5 text-center text-muted"><i class="bi bi-inbox fs-2 d-block mb-3 text-secondary"></i>No students found matching your search.</td></tr>';
}

if (isset($stmt)) {
    $stmt->close();
}
?>
