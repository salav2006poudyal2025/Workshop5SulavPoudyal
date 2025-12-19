<?php
require 'includes/header.php';
?>
<h2>Student List</h2>
<?php
if (file_exists('students.txt')) {
    $lines = file('students.txt', FILE_IGNORE_NEW_LINES);

    foreach ($lines as $line) {
        list($name, $email, $skills) = explode('|', $line);
        $skillsArray = explode(',', $skills);

        echo "<p><strong>Name:</strong> $name<br>";
        echo "<strong>Email:</strong> $email<br>";
        echo "<strong>Skills:</strong> ";
        echo implode(', ', $skillsArray);
        echo "</p><hr>";
    }
} else {
    echo "<p>No students found.</p>";
}

require 'includes/footer.php';
?>
