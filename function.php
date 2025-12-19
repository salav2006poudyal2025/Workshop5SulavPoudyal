<?php
// Format name: capitalize each word
function formatName($name) {
    return ucwords(strtolower(trim($name)));
}

// Validate email format
function validateEmail($email) {
    return filter_var(trim($email), FILTER_VALIDATE_EMAIL);
}

// Convert skills string to array and clean spaces
function cleanSkills($string) {
    $string = trim($string);
    $skills = explode(',', $string);
    return array_map('trim', $skills);
}

// Save student info to students.txt
function saveStudent($name, $email, $skillsArray) {
    $line = $name . "|" . $email . "|" . implode(',', $skillsArray) . "\n";
    try {
        file_put_contents('students.txt', $line, FILE_APPEND);
        return true;
    } catch (Exception $e) {
        return false;
    }
}

// Upload portfolio file
function uploadPortfolioFile($file) {
    $allowed = ['pdf', 'jpg', 'jpeg', 'png'];
    $maxSize = 2 * 1024 * 1024; // 2MB

    if ($file['error'] !== 0) {
        throw new Exception('File upload error.');
    }

    if ($file['size'] > $maxSize) {
        throw new Exception('File is too large (max 2MB).');
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) {
        throw new Exception('Invalid file format.');
    }

    $newName = 'portfolio_' . time() . '.' . $ext;

    if (!is_dir('uploads')) {
        if (!mkdir('uploads', 0777, true)) {
            throw new Exception('Failed to create uploads directory.');
        }
    }

    if (!move_uploaded_file($file['tmp_name'], 'uploads/' . $newName)) {
        throw new Exception('Error saving uploaded file.');
    }

    return $newName;
}
?>
