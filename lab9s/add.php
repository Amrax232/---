<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['button']) && $_POST['button'] == 'Добавить запись') {
    $mysqli = mysqli_connect('localhost', 'root', '', 'friends');
    if (mysqli_connect_errno()) {
        $error = 'Ошибка подключения к БД: ' . mysqli_connect_error();
    } else {
        $surname    = mysqli_real_escape_string($mysqli, $_POST['surname']);
        $name       = mysqli_real_escape_string($mysqli, $_POST['name']);
        $patronymic = mysqli_real_escape_string($mysqli, $_POST['patronymic']);
        $gender     = mysqli_real_escape_string($mysqli, $_POST['gender']);
        $birthdate  = mysqli_real_escape_string($mysqli, $_POST['birthdate']);
        $phone      = mysqli_real_escape_string($mysqli, $_POST['phone']);
        $address    = mysqli_real_escape_string($mysqli, $_POST['address']);
        $email      = mysqli_real_escape_string($mysqli, $_POST['email']);
        $comment    = mysqli_real_escape_string($mysqli, $_POST['comment']);

        $sql = "INSERT INTO contacts (surname, name, patronymic, gender, birthdate, phone, address, email, comment)
                VALUES ('$surname', '$name', '$patronymic', '$gender', '$birthdate', '$phone', '$address', '$email', '$comment')";
        if (mysqli_query($mysqli, $sql)) {
            $message = '<div class="ok">Запись добавлена</div>';
        } else {
            $message = '<div class="error">Ошибка: запись не добавлена</div>';
        }
        mysqli_close($mysqli);
    }
}
?>
<form name="form_add" method="post" action="/?p=add">
    <input type="text" name="surname" placeholder="Фамилия" required>
    <input type="text" name="name" placeholder="Имя" required>
    <input type="text" name="patronymic" placeholder="Отчество">
    <select name="gender">
        <option value="М">Мужской</option>
        <option value="Ж">Женский</option>
    </select>
    <input type="date" name="birthdate" placeholder="Дата рождения">
    <input type="text" name="phone" placeholder="Телефон">
    <textarea name="address" placeholder="Адрес"></textarea>
    <input type="email" name="email" placeholder="E-mail">
    <textarea name="comment" placeholder="Комментарий"></textarea>
    <input type="submit" name="button" value="Добавить запись">
</form>
<?php
if (isset($message)) echo $message;
if (isset($error)) echo '<div class="error">' . $error . '</div>';
?>