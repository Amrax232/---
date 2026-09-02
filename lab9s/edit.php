<?php
$mysqli = mysqli_connect('localhost', 'root', '', 'friends');
if (mysqli_connect_errno()) {
    echo 'Ошибка подключения к БД: ' . mysqli_connect_error();
    exit;
}

// Обработка отправки формы изменения
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['button']) && $_POST['button'] == 'Изменить запись') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id > 0) {
        $surname    = mysqli_real_escape_string($mysqli, $_POST['surname']);
        $name       = mysqli_real_escape_string($mysqli, $_POST['name']);
        $patronymic = mysqli_real_escape_string($mysqli, $_POST['patronymic']);
        $gender     = mysqli_real_escape_string($mysqli, $_POST['gender']);
        $birthdate  = mysqli_real_escape_string($mysqli, $_POST['birthdate']);
        $phone      = mysqli_real_escape_string($mysqli, $_POST['phone']);
        $address    = mysqli_real_escape_string($mysqli, $_POST['address']);
        $email      = mysqli_real_escape_string($mysqli, $_POST['email']);
        $comment    = mysqli_real_escape_string($mysqli, $_POST['comment']);

        $sql = "UPDATE contacts SET 
                surname='$surname', name='$name', patronymic='$patronymic', gender='$gender',
                birthdate='$birthdate', phone='$phone', address='$address', email='$email', comment='$comment'
                WHERE id=$id";
        if (mysqli_query($mysqli, $sql)) {
            echo '<div class="ok">Данные изменены</div>';
        } else {
            echo '<div class="error">Ошибка: данные не изменены</div>';
        }
    }
}

// Список всех записей для ссылок
$listRes = mysqli_query($mysqli, "SELECT id, surname, name, patronymic FROM contacts ORDER BY surname, name");
if (!$listRes) {
    echo 'Ошибка запроса: ' . mysqli_error($mysqli);
    exit;
}

// Определяем текущую запись
$currentId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$current = null;
if ($currentId > 0) {
    $res = mysqli_query($mysqli, "SELECT * FROM contacts WHERE id=$currentId");
    if ($res && $row = mysqli_fetch_assoc($res)) $current = $row;
}
if (!$current) {
    $res = mysqli_query($mysqli, "SELECT * FROM contacts ORDER BY surname, name LIMIT 1");
    if ($res && $row = mysqli_fetch_assoc($res)) $current = $row;
}

// Вывод списка ссылок
echo '<div id="edit_links">';
while ($row = mysqli_fetch_assoc($listRes)) {
    $isCurrent = ($current && $row['id'] == $current['id']);
    $displayName = htmlspecialchars($row['surname'] . ' ' . $row['name'] . ' ' . $row['patronymic']);
    if ($isCurrent) {
        echo '<div class="current">' . $displayName . '</div>';
    } else {
        echo '<a href="?p=edit&id=' . $row['id'] . '">' . $displayName . '</a>';
    }
}
echo '</div>';

// Вывод формы редактирования
if ($current) {
    ?>
    <form name="form_edit" method="post" action="/?p=edit&id=<?= $current['id'] ?>">
        <input type="text" name="surname" value="<?= htmlspecialchars($current['surname']) ?>" placeholder="Фамилия" required>
        <input type="text" name="name" value="<?= htmlspecialchars($current['name']) ?>" placeholder="Имя" required>
        <input type="text" name="patronymic" value="<?= htmlspecialchars($current['patronymic']) ?>" placeholder="Отчество">
        <select name="gender">
            <option value="М" <?= $current['gender'] == 'М' ? 'selected' : '' ?>>Мужской</option>
            <option value="Ж" <?= $current['gender'] == 'Ж' ? 'selected' : '' ?>>Женский</option>
        </select>
        <input type="date" name="birthdate" value="<?= htmlspecialchars($current['birthdate']) ?>" placeholder="Дата рождения">
        <input type="text" name="phone" value="<?= htmlspecialchars($current['phone']) ?>" placeholder="Телефон">
        <textarea name="address" placeholder="Адрес"><?= htmlspecialchars($current['address']) ?></textarea>
        <input type="email" name="email" value="<?= htmlspecialchars($current['email']) ?>" placeholder="E-mail">
        <textarea name="comment" placeholder="Комментарий"><?= htmlspecialchars($current['comment']) ?></textarea>
        <input type="submit" name="button" value="Изменить запись">
    </form>
    <?php
} else {
    echo 'Записей пока нет';
}

mysqli_close($mysqli);
?>