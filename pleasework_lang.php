<?php
$file = htmlspecialchars($_GET['file'] ?? '', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>File Reader</title>
</head>
<body>
    <h1>File Viewer</h1>

    <object data="<?= $file ?>" width="100%" height="600px">
        Your browser cannot display this file.
    </object>

</body>
</html>
