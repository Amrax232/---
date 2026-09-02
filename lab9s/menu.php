<?php
function getMenu() {
    $p = isset($_GET['p']) ? $_GET['p'] : 'viewer';
    $items = [
        'viewer' => 'Просмотр',
        'add'    => 'Добавление записи',
        'edit'   => 'Редактирование записи',
        'delete' => 'Удаление записи'
    ];
    if (!array_key_exists($p, $items)) $p = 'viewer';

    $html = '<div id="menu">';
    foreach ($items as $key => $label) {
        $class = ($key == $p) ? ' class="selected"' : '';
        $html .= '<a href="/?p=' . $key . '"' . $class . '>' . $label . '</a>';
    }

    // Подменю для просмотра
    if ($p == 'viewer') {
        $html .= '<div id="submenu">';
        $sort = isset($_GET['sort']) ? $_GET['sort'] : 'byid';
        if (!in_array($sort, ['byid', 'surname', 'birthdate'])) $sort = 'byid';
        $subitems = [
            'byid'      => 'По умолчанию',
            'surname'   => 'По фамилии',
            'birthdate' => 'По дате рождения'
        ];
        foreach ($subitems as $key => $label) {
            $class = ($key == $sort) ? ' class="selected"' : '';
            $html .= '<a href="/?p=viewer&sort=' . $key . '"' . $class . '>' . $label . '</a>';
        }
        $html .= '</div>';
    }
    $html .= '</div>';
    return $html;
}
?>