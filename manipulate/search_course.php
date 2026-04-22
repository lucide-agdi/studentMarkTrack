<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    exit('Unauthorized');
}
require_once '../includes/db.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

if ($q !== '') {
    $searchTerm = "%$q%";
    $stmt = $con->prepare("SELECT * FROM subject WHERE subject_id LIKE ? OR subject_name LIKE ? ORDER BY subject_id ASC LIMIT 50");
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = mysqli_query($con, "SELECT * FROM subject ORDER BY subject_id ASC LIMIT 10");
}

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $courseId = str_pad($row['subject_id'], 3, '0', STR_PAD_LEFT);
        $courseName = htmlspecialchars($row['subject_name']);
?>
        <tr>
            <td class="py-3 px-4 fw-medium text-dark" style="font-size: 0.9rem;">SUB-<?php echo $courseId; ?></td>
            <td class="py-3 px-4 fw-bold text-dark" style="font-size: 0.9rem;">
                <div class="d-flex align-items-center">
                    <div class="bg-primary-subtle rounded p-2 me-3 d-flex align-items-center justify-content-center text-primary">
                        <i class="bi bi-book"></i>
                    </div>
                    <?php echo $courseName; ?>
                </div>
            </td>
            <td class="py-3 px-4 text-end text-nowrap">
                <a href="../manipulate/update_course.php?id=<?php echo $row['subject_id']; ?>" class="btn btn-sm btn-light border text-primary me-1 py-1 px-2" title="Update Course">
                    <i class="bi bi-pencil-square"></i>
                </a>
                <a href="../manipulate/delete_course.php?id=<?php echo $row['subject_id']; ?>" class="btn btn-sm btn-light border text-danger py-1 px-2" onclick="return confirm('Are you sure you want to permanently delete this course? NOTE: This might affect student grades tied to this course!');" title="Delete Course">
                    <i class="bi bi-trash3-fill"></i>
                </a>
            </td>
        </tr>
<?php
    }
} else {
    echo '<tr><td colspan="3" class="py-5 text-center text-muted"><i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>No matching courses found.</td></tr>';
}

if (isset($stmt)) {
    $stmt->close();
}
?>
