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
                    $result = array_merge($result, scanFolders($base, $folderName));
                }
            }
            closedir($dh);
        }
    }
    return $result;
}

$categories = scanFolders($baseDir);
$message = "";
$content = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category = $_POST["category"] ?? "";
    $filename = $_POST["filename"] ?? "";

    if (!empty($category) && !empty($filename)) {
        $filePath = "$baseDir/$category/$filename";

        if (file_exists($filePath)) {
            $file = fopen($filePath, "r");
            while (!feof($file)) {
                $line = fgets($file);
                $content .= $line;
            }
            fclose($file);
            $message = "✅ File '$filename' read successfully from '$category'.";
        } else {
            $message = "⚠️ File not found.";
        }
    } else {
        $message = "⚠️ Please select a category and file.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Read Mission File</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>📖 Read Mission File</h2>

    <form method="POST">
        <label>Select Category:</label>
        <select name="category" onchange="this.form.submit()" required>
            <option value="">-- Select Folder --</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= $c ?>" <?= (isset($_POST['category']) && $_POST['category'] == $c) ? 'selected' : '' ?>><?= $c ?></option>
            <?php endforeach; ?>
        </select>

        <?php
        if (!empty($_POST["category"])) {
            $folderPath = "$baseDir/{$_POST["category"]}";
            $files = array_diff(scandir($folderPath), ['.', '..']);
            $txtFiles = [];

            foreach ($files as $f) {
                if (pathinfo($f, PATHINFO_EXTENSION) == "txt") {
                    $txtFiles[] = $f;
                }
            }

            if (!empty($txtFiles)) {
                echo "<label>Select File:</label>";
                echo "<select name='filename' required>";
                echo "<option value=''>-- Select File --</option>";
                foreach ($txtFiles as $f) {
                    echo "<option value='$f'>$f</option>";
                }
                echo "</select>";
            } else {
                echo "<div class='message error'>No text files found in this folder.</div>";
            }
        }
        ?>

        <button type="submit">Read File</button>
    </form>

    <div class="message"><?= $message ?></div>

    <?php if (!empty($content)): ?>
        <div class="result">
            <b>File Content:</b><br><br>
            <pre><?= htmlspecialchars($content) ?></pre>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
