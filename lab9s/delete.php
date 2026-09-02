<?php
$mysqli = mysqli_connect('localhost', 'root', '', 'friends');
if (mysqli_connect_errno()) {
    echo 'Ошибка подключения к БД: ' . mysqli_connect_error();
    exit;
}

// Удаление записи
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];
    $selRes = mysqli_query($mysqli, "SELECT surname FROM contacts WHERE id=$id");
    if ($selRes && $row = mysqli_fetch_assoc($selRes)) {
        $surname = $row['surname'];
        if (mysqli_query($mysqli, "DELETE FROM contacts WHERE id=$id")) {
            echo '<div class="ok">Запись с фамилией ' . htmlspecialchars($surname) . ' удалена</div>';
        } else {
            echo '<div class="error">Ошибка удаления</div>';
        }
    } else {
        echo '<div class="error">Запись не найдена</div>';
    }
}

// Список всех записей (фамилия + инициалы)
$listRes = mysqli_query($mysqli, "SELECT id, surname, name, patronymic FROM contacts ORDER BY surname, name");
if (!$listRes) {
    echo 'Ошибка запроса: ' . mysqli_error($mysqli);
    exit;
}

echo '<div id="delete_links">';
while ($row = mysqli_fetch_assoc($listRes)) {
    $initials = mb_substr($row['name'], 0, 1) . '.';
    if (!empty($row['patronymic'])) {
        $initials .= mb_substr($row['patronymic'], 0, 1) . '.';
    }
    $display = htmlspecialchars($row['surname'] . ' ' . $initials);
    echo '<a href="?p=delete&id=' . $row['id'] . '">' . $display . '</a>';
}
echo '</div>';

mysqli_close($mysqli);
?>