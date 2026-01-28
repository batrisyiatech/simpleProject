<?php
$baseDir = "MISI_PALESTIN";

// Function to scan all files in folders
function scanAllFiles($base, $parent = "") {
    $result = [];
    $fullPath = $parent ? "$base/$parent" : $base;

    if (is_dir($fullPath)) {
        if ($dh = opendir($fullPath)) {
            while (($file = readdir($dh)) !== false) {
                if ($file == '.' || $file == '..') continue;

                $path = "$fullPath/$file";
                
                if (is_file($path)) {
                    $filePath = $parent ? "$parent/$file" : $file;
                    $result[] = $filePath;
                } elseif (is_dir($path)) {
                    $folderName = $parent ? "$parent/$file" : $file;
                    $subFiles = scanAllFiles($base, $folderName);
                    $result = array_merge($result, $subFiles);
                }
            }
            closedir($dh);
        }
    }
    return $result;
}

$files = scanAllFiles($baseDir);
$message = "";

// Step 1: User select file
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['select_file'])) {
    $selectedFile = $_POST['file'];
    $message = "confirm";
}

// Step 2: User confirm delete
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirm']) && $_POST['confirm'] == 'yes') {
    $fileToDelete = $_POST['file_to_delete'];
    $fullPath = "$baseDir/$fileToDelete";
    
    if (file_exists($fullPath)) {
        if (unlink($fullPath)) {
            $message = "File '$fileToDelete' has been deleted successfully.";
        } else {
            $message = "Failed to delete file.";
        }
    } else {
        $message = "File does not exist.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Mission File</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<div class="container">
    <h2>🗑️ Delete Mission File</h2>
    
    <?php if ($message == "confirm"): ?>
        <!-- Confirmation Page -->
        <div class="warning">
            <strong>⚠️ Warning!</strong>
            <p>You are about to delete this file:</p>
            <p><strong><?= htmlspecialchars($selectedFile) ?></strong></p>
            <p>This action cannot be undone.</p>
            <p><strong>Are you sure you want to continue?</strong></p>
        </div>
        
        <form method="POST">
            <input type="hidden" name="file_to_delete" value="<?= htmlspecialchars($selectedFile) ?>">
            <input type="hidden" name="confirm" value="yes">
            <button type="submit" class="btn-danger">Yes, Delete File</button>
        </form>
        
        <form method="GET">
            <button type="submit" class="btn-secondary">Cancel</button>
        </form>
        
    <?php else: ?>
        <!-- File Selection Page -->
        <?php if (count($files) > 0): ?>
            <form method="POST">
                <label>Select File to Delete:</label>
                <select name="file" required>
                    <option value="">-- Choose a file --</option>
                    <?php foreach ($files as $f): ?>
                        <option value="<?= htmlspecialchars($f) ?>"><?= htmlspecialchars($f) ?></option>
                    <?php endforeach; ?>
                </select>
                
                <button type="submit" name="select_file">Delete File</button>
            </form>
        <?php else: ?>
            <div class="warning">
                <p>⚠️ No files found in MISI_PALESTIN folder.</p>
                <p>Please create some files first before deleting.</p>
            </div>
        <?php endif; ?>

        <?php if ($message && $message != "confirm"): ?>
            <div class="message"><?= $message ?></div>
        <?php endif; ?>
    <?php endif; ?>
</div>
</body>
</html>