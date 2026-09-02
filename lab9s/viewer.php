<?php
function getFriendsList($sort, $page) {
    $mysqli = mysqli_connect('localhost', 'root', '', 'friends');
    if (mysqli_connect_errno()) {
        return 'Ошибка подключения к БД: ' . mysqli_connect_error();
    }

    $order = 'id ASC';
    if ($sort == 'surname') $order = 'surname ASC, name ASC';
    elseif ($sort == 'birthdate') $order = 'birthdate ASC';

    $countRes = mysqli_query($mysqli, "SELECT COUNT(*) FROM contacts");
    if (!$countRes || mysqli_errno($mysqli)) {
        return 'Ошибка запроса: ' . mysqli_error($mysqli);
    }
    $row = mysqli_fetch_row($countRes);
    $total = $row[0];
    if ($total == 0) return 'В таблице нет данных';

    $perPage = 10;
    $pages = ceil($total / $perPage);
    if ($page >= $pages) $page = $pages - 1;
    if ($page < 0) $page = 0;
    $offset = $page * $perPage;

    $sql = "SELECT * FROM contacts ORDER BY $order LIMIT $offset, $perPage";
    $res = mysqli_query($mysqli, $sql);
    if (!$res) return 'Ошибка выполнения запроса: ' . mysqli_error($mysqli);

    $ret = '<table>';
    $ret .= '<tr><th>ID</th><th>Фамилия</th><th>Имя</th><th>Отчество</th><th>Пол</th>
             <th>Дата рождения</th><th>Телефон</th><th>Адрес</th><th>E-mail</th><th>Комментарий</th></tr>';
    while ($row = mysqli_fetch_assoc($res)) {
        $ret .= '<tr>';
        foreach (['id', 'surname', 'name', 'patronymic', 'gender', 'birthdate', 'phone', 'address', 'email', 'comment'] as $field) {
            $ret .= '<td>' . htmlspecialchars($row[$field]) . '</td>';
        }
        $ret .= '</tr>';
    }
    $ret .= '</table>';

    if ($pages > 1) {
        $ret .= '<div id="pages">';
        for ($i = 0; $i < $pages; $i++) {
            if ($i == $page) {
                $ret .= '<span>' . ($i + 1) . '</span>';
            } else {
                $ret .= '<a href="?p=viewer&sort=' . $sort . '&pg=' . $i . '">' . ($i + 1) . '</a>';
            }
        }
        $ret .= '</div>';
    }

    mysqli_close($mysqli);
    return $ret;
}
?>