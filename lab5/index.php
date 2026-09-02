<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Таблица умножения - Лабораторная работа А-5</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            min-height: 100vh;
        }
        
        /* Главное меню (горизонтальное) */
        #main_menu {
            background-color: #333;
            padding: 15px;
            text-align: center;
        }
        
        #main_menu a {
            display: inline-block;
            padding: 10px 20px;
            margin: 0 10px;
            color: #fff;
            text-decoration: none;
            background-color: #555;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        
        #main_menu a:hover {
            background-color: #777;
        }
        
        #main_menu a.selected {
            background-color: #4CAF50;
            font-weight: bold;
        }
        
        #main_menu a.selected:hover {
            background-color: #45a049;
        }
        
        /* Контейнер для контента */
        #container {
            display: flex;
            min-height: calc(100vh - 120px);
        }
        
        /* Боковое меню (вертикальное) */
        #product_menu {
            width: 220px;
            background-color: #e0e0e0;
            padding: 20px;
        }
        
        #product_menu a {
            display: block;
            padding: 10px 15px;
            margin-bottom: 5px;
            color: #333;
            text-decoration: none;
            background-color: #fff;
            border-radius: 3px;
            transition: all 0.3s;
        }
        
        #product_menu a:hover {
            background-color: #ddd;
        }
        
        #product_menu a.selected {
            background-color: #2196F3;
            color: #fff;
            font-weight: bold;
        }
        
        #product_menu a.selected:hover {
            background-color: #1976D2;
        }
        
        /* Основная область с таблицей умножения */
        #content {
            flex: 1;
            padding: 30px;
        }
        
        h2 {
            margin-bottom: 20px;
            color: #333;
        }
        
        /* ========== ТАБЛИЧНАЯ ВЕРСТКА — С ЛИНИЯМИ ========== */
        table.multiplication-table {
            border-collapse: collapse;
            margin: 20px auto;
            border: 2px solid black;
        }
        
        table.multiplication-table td {
            border: 1px solid black;
            padding: 12px 20px;
            text-align: center;
            font-size: 18px;
            background-color: white;
        }
        
        /* Чередование цветов строк */
        table.multiplication-table tr:nth-child(even) td {
            background-color: #f0f0f0;
        }
        
        /* Ссылки на числа в таблице */
        .num-link {
            color: #2196F3;
            text-decoration: none;
            font-weight: bold;
        }
        
        .num-link:hover {
            color: #FF5722;
            text-decoration: underline;
        }
        
        /* ========== БЛОЧНАЯ ВЕРСТКА ========== */
        .ttRow {
            display: inline-block;
            vertical-align: top;
            margin: 10px;
            padding: 15px;
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 5px;
            min-width: 120px;
        }
        
        .ttSingleRow {
            display: inline-block;
            padding: 20px;
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1.2em;
        }
        
        .ttRow div, .ttSingleRow div {
            padding: 5px 0;
        }
        
        /* Подвал */
        #footer {
            background-color: #333;
            color: #fff;
            padding: 15px;
            text-align: center;
        }
        
        #footer p {
            margin: 5px 0;
        }
    </style>
</head>
<body>

<?php
// Функция возвращает число как ссылку (если число от 2 до 9)
function outNumAsLink($x) {
    if ($x >= 2 && $x <= 9) {
        return '<a href="?content=' . $x . '" class="num-link">' . $x . '</a>';
    } else {
        return $x;
    }
}

// Функция выводит таблицу умножения в табличной форме
function outTableForm() {
    if (!isset($_GET['content'])) {
        // Вся таблица: 8x8
        echo '<table class="multiplication-table">';
        for ($row = 2; $row <= 9; $row++) {
            echo '<tr>';
            for ($col = 2; $col <= 9; $col++) {
                echo '<td>' . outNumAsLink($col) . '×' . outNumAsLink($row) . '=' . outNumAsLink($col * $row) . '</td>';
            }
            echo '</tr>';
        }
        echo '</table>';
    } else {
        // Один столбец
        $n = $_GET['content'];
        echo '<table class="multiplication-table">';
        for ($i = 2; $i <= 9; $i++) {
            echo '<tr>';
            echo '<td>' . outNumAsLink($n) . '×' . outNumAsLink($i) . '=' . outNumAsLink($n * $i) . '</td>';
            echo '</tr>';
        }
        echo '</table>';
    }
}

// Функция выводит таблицу умножения в блочной форме
function outDivForm() {
    if (!isset($_GET['content'])) {
        // Вся таблица
        for ($col = 2; $col <= 9; $col++) {
            echo '<div class="ttRow">';
            for ($row = 2; $row <= 9; $row++) {
                echo '<div>' . outNumAsLink($col) . '×' . outNumAsLink($row) . '=' . outNumAsLink($col * $row) . '</div>';
            }
            echo '</div>';
        }
    } else {
        // Один столбец
        $n = $_GET['content'];
        echo '<div class="ttSingleRow">';
        for ($i = 2; $i <= 9; $i++) {
            echo '<div>' . outNumAsLink($n) . '×' . outNumAsLink($i) . '=' . outNumAsLink($n * $i) . '</div>';
        }
        echo '</div>';
    }
}
?>

<!-- Главное меню -->
<div id="main_menu">
    <?php
    // Ссылка "Табличная верстка"
    echo '<a href="?html_type=TABLE';
    if (isset($_GET['content'])) {
        echo '&content=' . $_GET['content'];
    }
    echo '"';
    if (isset($_GET['html_type']) && $_GET['html_type'] == 'TABLE') {
        echo ' class="selected"';
    }
    echo '>Табличная верстка</a>';
    
    // Ссылка "Блочная верстка"
    echo '<a href="?html_type=DIV';
    if (isset($_GET['content'])) {
        echo '&content=' . $_GET['content'];
    }
    echo '"';
    if (isset($_GET['html_type']) && $_GET['html_type'] == 'DIV') {
        echo ' class="selected"';
    }
    echo '>Блочная верстка</a>';
    ?>
</div>

<!-- Контейнер для бокового меню и контента -->
<div id="container">
    <!-- Боковое меню -->
    <div id="product_menu">
        <?php
        // Ссылка "Всё"
        echo '<a href="?';
        if (isset($_GET['html_type'])) {
            echo 'html_type=' . $_GET['html_type'];
        }
        echo '"';
        if (!isset($_GET['content'])) {
            echo ' class="selected"';
        }
        echo '>Всё</a>';
        
        // Цикл для цифр 2-9
        for ($i = 2; $i <= 9; $i++) {
            echo '<a href="?content=' . $i;
            if (isset($_GET['html_type'])) {
                echo '&html_type=' . $_GET['html_type'];
            }
            echo '"';
            if (isset($_GET['content']) && $_GET['content'] == $i) {
                echo ' class="selected"';
            }
            echo '>' . $i . '</a>';
        }
        ?>
    </div>
    
    <!-- Основная область с таблицей умножения -->
    <div id="content">
        <h2>
            <?php
            if (!isset($_GET['content'])) {
                echo 'Таблица умножения (полностью)';
            } else {
                echo 'Таблица умножения на ' . $_GET['content'];
            }
            ?>
        </h2>
        
        <?php
        // Выбор типа верстки (по умолчанию табличная)
        if (!isset($_GET['html_type']) || $_GET['html_type'] == 'TABLE') {
            outTableForm();
        } else {
            outDivForm();
        }
        ?>
    </div>
</div>

<!-- Подвал -->
<div id="footer">
    <?php
    // Информация о типе верстки
    if (!isset($_GET['html_type']) || $_GET['html_type'] == 'TABLE') {
        $s = 'Табличная верстка. ';
    } else {
        $s = 'Блочная верстка. ';
    }
    
    // Информация о содержании
    if (!isset($_GET['content'])) {
        $s .= 'Таблица умножения полностью. ';
    } else {
        $s .= 'Столбец таблицы умножения на ' . $_GET['content'] . '. ';
    }
    
    echo '<p>' . $s . date('d.m.Y H:i:s', strtotime('+3 hours')) . '</p>';
    ?>
</div>

</body>
</html>