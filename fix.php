<?php
$files = glob('*/*.php');
foreach ($files as $file) {
    if (basename($file) === 'fix.php') continue;
    $content = file_get_contents($file);
    if(strpos($file, 'manipulate') !== false || strpos($file, 'auth') !== false) {
        $dashboard = '../view/dashboard.php';
        $students = '../view/students.php';
        $courses = '../view/courses.php';
        $grades = '../view/grades.php';
        $report = '../view/report.php';
    } else {
        $dashboard = 'dashboard.php';
        $students = 'students.php';
        $courses = 'courses.php';
        $grades = 'grades.php';
        $report = 'report.php';
    }
    
    // Pattern to match ONLY href="#" or any incorrect placeholder and strictly update ONLY our target nav items.
    $original = $content;
    
    // Replace the exact HTML patterns for both the desktop nav and the mobile nav
    $content = preg_replace('/href="[^"]*"\s*><i class="bi bi-house-door/', 'href="'.$dashboard.'"><i class="bi bi-house-door', $content);
    $content = preg_replace('/href="[^"]*"\s*><i class="bi bi-people/', 'href="'.$students.'"><i class="bi bi-people', $content);
    $content = preg_replace('/href="[^"]*"\s*><i class="bi bi-book/', 'href="'.$courses.'"><i class="bi bi-book', $content);
    $content = preg_replace('/href="[^"]*"\s*><i class="bi bi-award/', 'href="'.$grades.'"><i class="bi bi-award', $content);
    $content = preg_replace('/href="[^"]*"\s*><i class="bi bi-file-earmark-bar-graph/', 'href="'.$report.'"><i class="bi bi-file-earmark-bar-graph', $content);
    
    if ($content !== $original) {
        file_put_contents($file, $content);
        echo "Updated: $file\n";
    }
}
?>
