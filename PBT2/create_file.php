<?php
$baseDir = "MISI_PALESTIN";

function scanFolders($base, $parent = "") {
    $result = [];
    $fullPath = $parent ? "$base/$parent" : $base;

    if (is_dir($fullPath)) {
        if ($dh = opendir($fullPath)) {
            while (($file = readdir($dh)) !== false) {
                if ($file == '.' || $file == '..') continue;

                $path = "$fullPath/$file";
                if (is_dir($path)) {
                    $folderName = $parent ? "$parent/$file" : $file;
                    $result[] = $folderName;

                    $subFolders = scanFolders($base, $folderName);
                    $result = array_merge($result, $subFolders);
                }
            }
            closedir($dh);
        }
    }
    return $result;
}

$categories = scanFolders($baseDir);
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category = $_POST["category"] ?? "";
    $filename = trim($_POST["filename"] ?? "");
    $information = $_POST["information"] ?? "";

    if (!empty($category) && !empty($filename)) {
        if (!str_ends_with($filename, ".txt")) {
            $filename .= ".txt";
        }

        $targetPath = "$baseDir/$category/$filename";

        if (!file_exists($targetPath)) {
            if ($fileHandle = fopen($targetPath, "w")) {
                fwrite($fileHandle, $information);
                fclose($fileHandle);
                $message = "File '$filename' created successfully in '$category'.";
            } else {
                $message = "Failed to create file.";
            }
        } else {
            $message = "File already exists.";
        }
    } else {
        $message = "Please select a category and enter a file name.";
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
    <h2>Create New Mission File</h2>
    <form method="POST">
        <label>Select Category:</label>
        <select name="category" required>
            <?php foreach ($categories as $c): ?>
                <option value="<?= $c ?>"><?= $c ?></option>
            <?php endforeach; ?>
        </select>
        
        <label>Enter File Name:</label>
        <input type="text" name="filename" placeholder="e.g., Crew_List, Ship_Name" required><br>
        <label>Enter File Content:</label><br>
        <textarea id="information" name="information" rows="5" cols="40" placeholder="Enter your information here..."></textarea><br>
        
        <button type="submit">Create File</button>
    </form>

    <div class="message"><?= $message ?></div>
</div>
</body>
</html>
