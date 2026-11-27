<?php
$file = $_GET['file'] ?? '';

// Read file contents
$content = file_get_contents($file);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>File Reader</title>
</head>
<body>
    <h1>File Contents</h1>

    <pre><?php echo htmlspecialchars($content ?? '', ENT_QUOTES, 'UTF-8'); ?></pre>
</body>
</html>
