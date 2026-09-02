<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ===== Вывод начала HTML-страницы с CSS =====
echo '<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Лабораторная работа № А-4</title>
    <style>
        /* Стили для таблиц и сообщений */
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 20px auto;
            padding: 0 20px;
            background: #f9f9f9;
            color: #333;
        }
        h2 {
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 5px;
            margin-top: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0 25px;
            background: white;
            box-shadow: 0 1px 5px rgba(0,0,0,0.1);
        }
        table td, table th {
            border: 1px solid #ddd;
            padding: 8px 12px;
            text-align: left;
        }
        table tr:nth-child(even) {
            background: #f9f9f9;
        }
        table tr:hover {
            background: #f1f1f1;
        }
        p {
            margin: 5px 0 15px;
            color: #c0392b;
            font-weight: bold;
        }
        hr {
            margin: 30px 0;
            border: 1px dashed #bbb;
        }
        h3 {
            color: #2c3e50;
        }
        /* Для печати */
        @media print {
            body {
                background: white;
                padding: 0;
                font-size: 12pt;
            }
            table {
                box-shadow: none;
                border: 1px solid #000;
            }
            table td, table th {
                border: 1px solid #000;
            }
            h2 {
                border-bottom: 1px solid #000;
            }
        }
    </style>
    <!-- Если хотите использовать внешний CSS, раскомментируйте строку ниже и создайте style.css -->
    <!-- <link rel="stylesheet" href="style.css"> -->
</head>
<body>
';

/**
 * Функция формирует HTML-код строки таблицы (<tr>).
 * @param string $data Строка вида "C1*C2*C3" (ячейки разделены '*')
 * @param int $cols Требуемое число колонок (дополняется пустыми или обрезается)
 * @return string HTML-код строки или пустая строка, если ячеек нет
 */
function getTR($data, $cols) {
    // Разбиваем строку на ячейки
    $cells = explode('*', $data);
    
    // Удаляем пустые строки из начала и конца, чтобы проверить наличие содержимого
    $filtered = array_filter($cells, function($v) { return trim($v) !== ''; });
    
    // Если после фильтрации не осталось ни одной непустой ячейки – считаем, что ячеек нет
    if (empty($filtered)) {
        return '';
    }
    
    // Если число ячеек больше требуемого числа колонок – обрезаем
    if (count($cells) > $cols) {
        $cells = array_slice($cells, 0, $cols);
    }
    
    // Дополняем пустыми ячейками до $cols
    while (count($cells) < $cols) {
        $cells[] = '';
    }
    
    // Формируем строку таблицы
    $ret = '<tr>';
    foreach ($cells as $cell) {
        $ret .= '<td>' . htmlspecialchars($cell) . '</td>';
    }
    $ret .= '</tr>';
    return $ret;
}

/**
 * Функция выводит таблицу с заголовком <h2> или сообщение об ошибке.
 * @param string $structure Строка вида "C1*C2*C3#C4*C5*C6#..."
 * @param int $cols Число колонок
 * @param int $tableNum Номер таблицы для заголовка
 */
function outTable($structure, $cols, $tableNum) {
    // Проверка на нулевое число колонок
    if ($cols == 0) {
        echo "<h2>Таблица №{$tableNum}</h2>";
        echo "<p>Неправильное число колонок</p>";
        return;
    }
    
    // Разбиваем структуру на строки по разделителю '#'
    $rows = explode('#', $structure);
    // Удаляем полностью пустые строки (например, если строка начинается или заканчивается на #)
    $rows = array_filter($rows, function($row) {
        return trim($row) !== '';
    });
    
    // Если нет ни одной строки – выводим сообщение
    if (empty($rows)) {
        echo "<h2>Таблица №{$tableNum}</h2>";
        echo "<p>В таблице нет строк</p>";
        return;
    }
    
    // Формируем HTML-код всех строк, отбрасывая те, где нет ячеек
    $tableRows = '';
    $hasRowsWithCells = false;
    foreach ($rows as $row) {
        $tr = getTR($row, $cols);
        if ($tr !== '') {
            $tableRows .= $tr;
            $hasRowsWithCells = true;
        }
    }
    
    // Если после фильтрации не осталось строк с ячейками – выводим сообщение
    if (!$hasRowsWithCells) {
        echo "<h2>Таблица №{$tableNum}</h2>";
        echo "<p>В таблице нет строк с ячейками</p>";
        return;
    }
    
    // Выводим заголовок и таблицу
    echo "<h2>Таблица №{$tableNum}</h2>";
    echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
    echo $tableRows;
    echo "</table><br>";
}

// ===== Основная программа =====

// 1. Число колонок (можете менять)
$cols = 3;

// 2. Массив структур (не менее 10 элементов)
$structures = [
    'Яблоко*Груша*Апельсин#Мандарин*Лимон*Грейпфрут',
    'Иван*Петр*Сидор#Анна*Мария*Елена#Ольга*Татьяна*Наталья',
    '1*2*3#4*5*6#7*8*9#10*11*12',
    'Красный*Синий*Зеленый#Желтый*Оранжевый*Фиолетовый',
    'Понедельник*Вторник*Среда#Четверг*Пятница*Суббота#Воскресенье',
    'А*Б*В#Г*Д*Е#Ё*Ж*З#И*Й*К#Л*М*Н',
    'Один*Два*Три#Четыре*Пять*Шесть#Семь*Восемь*Девять#Десять*Одиннадцать*Двенадцать',
    'Стол*Стул*Кровать#Диван*Кресло*Шкаф#Тумба*Комод*Полка',
    'Зима*Весна*Лето#Осень*Снег*Дождь#Тепло*Холод*Ветер',
    'Кошка*Собака*Попугай#Хомяк*Морская свинка*Кролик#Черепаха*Ящерица*Змея',
    'Пицца*Бургер*Суши#Паста*Стейк*Салат#Суп*Десерт*Напиток'
];

// 3. Вывод всех таблиц с нумерацией
$number = 1;
foreach ($structures as $struct) {
    outTable($struct, $cols, $number);
    $number++;
}

// ===== Демонстрация обработки особых случаев =====
echo "<hr><h3>Проверка особых случаев:</h3>";

// Нулевое число колонок
outTable('A*B*C#D*E*F', 0, 99);

// Пустая структура (нет строк)
outTable('', 3, 100);

// Структура, содержащая только разделители (строки без ячеек)
// "###" даст пустые ячейки, но они не будут выведены, т.к. нет ни одного непустого текста
outTable('###', 3, 101);

// Строка с разделителями, но без текста
outTable('*#**#*', 3, 102);

// ===== Закрытие HTML-страницы =====
echo '</body></html>';
?>