<?php
require 'menu.php';
$menu = getMenu();

$allowed = ['viewer', 'add', 'edit', 'delete'];
$p = isset($_GET['p']) ? $_GET['p'] : 'viewer';
if (!in_array($p, $allowed)) {
    die('Недопустимый параметр');
}

if ($p == 'viewer') {
    $sort = isset($_GET['sort']) ? $_GET['sort'] : 'byid';
    $allowedSort = ['byid', 'surname', 'birthdate'];
    if (!in_array($sort, $allowedSort)) $sort = 'byid';
    $page = isset($_GET['pg']) ? (int)$_GET['pg'] : 0;
    if ($page < 0) $page = 0;
    include 'viewer.php';
    $content = getFriendsList($sort, $page);
} else {
    ob_start();
    include $p . '.php';
    $content = ob_get_clean();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Записная книжка</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php echo $menu; ?>
    <div id="content">
        <?php echo $content; ?>
    </div>
</body>
</html>