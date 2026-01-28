<?php
$baseDir = "MISI_PALESTIN";

if (!is_dir($baseDir)) {
    mkdir($baseDir);
}

$categories = ["Crew", "Cargo", "Official_Documents", "Emergency"];

foreach ($categories as $category) {
    $path = "$baseDir/$category";
    if (!is_dir($path)) {
        mkdir($path);
    }
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category = $_POST["category"];
    $subfolder = trim($_POST["subfolder"]);
    
    if (!empty($subfolder)) {
        $targetPath = "$baseDir/$category/$subfolder";
        
        if (!is_dir($targetPath)) {
            if (mkdir($targetPath)) {
                $message = "Folder '$subfolder' created successfully in '$category'.";
            } else {
                $message = "Failed to create folder.";
            }
        } else {
            $message = "Folder already exists.";
        }
    } else {
        $message = "Please enter a folder name.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Mission Folders</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<div class="container">
    <h2>📁 Create New Mission Folder</h2>
    <form method="POST">
        <label>Select Category:</label>
        <select name="category" required>
            <?php foreach ($categories as $c): ?>
                <option value="<?= $c ?>"><?= $c ?></option>
            <?php endforeach; ?>
        </select>
        
        <label>Enter Subfolder Name:</label>
        <input type="text" name="subfolder" placeholder="e.g., Mission1, October2025" required>
        
        <button type="submit">Create Folder</button>
    </form>

    <div class="message"><?= $message ?></div>
</div>
</body>
</html>
