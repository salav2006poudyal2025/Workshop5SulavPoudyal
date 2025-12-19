<?php
require 'includes/header.php';
require 'function.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $name = formatName($_POST['name']);
        $email = $_POST['email'];
        $skills = cleanSkills($_POST['skills']);

        if (!$name || !$email || empty($skills)) {
            throw new Exception('All fields are required.');
        }

        if (!validateEmail($email)) {
            throw new Exception('Invalid email format.');
        }

        if (!saveStudent($name, $email, $skills)) {
            throw new Exception('Error saving student.');
        }

        $message = 'Student saved successfully!';
    } catch (Exception $e) {
        $message = $e->getMessage();
    }
}
?>
<h2>Add Student Information</h2>
<form method="POST">
    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Skills (comma separated):</label><br>
    <input type="text" name="skills" required><br><br>

    <button type="submit">Save Student</button>
</form>
<p><?php echo $message; ?></p>
<?php require 'includes/footer.php'; ?>
