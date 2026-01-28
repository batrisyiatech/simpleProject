<?php
$baseDir = "MISI_PALESTIN";

// Function to scan all folders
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

// Function to delete folder and all contents
function deleteFolder($dir) {
    if (!is_dir($dir)) {
        return false;
    }
    
    if ($dh = opendir($dir)) {
        while (($file = readdir($dh)) !== false) {
            if ($file == '.' || $file == '..') continue;
            
            $path = "$dir/$file";
            
            if (is_dir($path)) {
                deleteFolder($path);
            } else {
                unlink($path);
            }
        }
        closedir($dh);
    }
    
    return rmdir($dir);
}

$folders = scanFolders($baseDir);
$message = "";

// Step 1: User select folder
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['select_folder'])) {
    $selectedFolder = $_POST['folder'];
    $message = "confirm";
}

// Step 2: User confirm delete
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirm']) && $_POST['confirm'] == 'yes') {
    $folderToDelete = $_POST['folder_to_delete'];
    $fullPath = "$baseDir/$folderToDelete";
    
    if (is_dir($fullPath)) {
        if (deleteFolder($fullPath)) {
            $message = "Folder '$folderToDelete' and all its contents have been deleted successfully.";
        } else {
            $message = "Failed to delete folder.";
        }
    } else {
        $message = "Folder does not exist.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Mission Folder</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<div class="container">
    <h2>📁 Delete Mission Folder</h2>
    
    <?php if ($message == "confirm"): ?>
        <!-- Confirmation Page -->
        <div class="danger-zone">
            <strong>⚠️ DANGER ZONE!</strong>
            <p>You are about to delete this folder:</p>
            <p><strong><?= htmlspecialchars($selectedFolder) ?></strong></p>
            <p>⚠️ This will delete the folder and ALL FILES & SUBFOLDERS inside it!</p>
            <p>This action cannot be undone.</p>
            <p><strong>Are you sure you want to continue?</strong></p>
        </div>
        
        <form method="POST">
            <input type="hidden" name="folder_to_delete" value="<?= htmlspecialchars($selectedFolder) ?>">
            <input type="hidden" name="confirm" value="yes">
            <button type="submit" class="btn-danger">Yes, Delete Folder & All Contents</button>
        </form>
        
        <form method="GET">
            <button type="submit" class="btn-secondary">Cancel</button>
        </form>
        
    <?php else: ?>
        <!-- Folder Selection Page -->
        <form method="POST">
            <label>Select Folder to Delete:</label>
            <select name="folder" required>
                <option value="">-- Choose a folder --</option>
                <?php foreach ($folders as $f): ?>
                    <option value="<?= htmlspecialchars($f) ?>"><?= htmlspecialchars($f) ?></option>
                <?php endforeach; ?>
            </select>
            
            <button type="submit" name="select_folder">Delete Folder</button>
        </form>

        <?php if ($message && $message != "confirm"): ?>
            <div class="message"><?= $message ?></div>
        <?php endif; ?>
    <?php endif; ?>
</div>
</body>
</html>