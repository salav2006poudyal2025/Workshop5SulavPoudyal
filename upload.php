<?php
require 'includes/header.php';
require 'function.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $fileName = uploadPortfolioFile($_FILES['portfolio']);
        $msg = 'File uploaded: ' . $fileName;
    } catch (Exception $e) {
        $msg = $e->getMessage();
    }
}
?>
<h2>Upload Portfolio File</h2>
<form method="POST" enctype="multipart/form-data">
    <label>Select File (PDF, JPG, PNG):</label><br>
    <input type="file" name="portfolio" required><br><br>
    <button type="submit">Upload</button>
</form>
<p><?php echo $msg; ?></p>
<?php require 'includes/footer.php'; ?>
