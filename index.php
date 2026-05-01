<?php

declare(strict_types=1);

$day = (int) date('N');
$weekDays = ['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс'];
$dayName = $weekDays[$day - 1];

$john = in_array($day, [1, 3, 5], true) ? '8:00-12:00' : 'Нерабочий день';
$jane = in_array($day, [2, 4, 6], true) ? '12:00-16:00' : 'Нерабочий день';

function makeForRows(): array
{
    $rows = [];
    $a = 0;
    $b = 0;

    for ($i = 0; $i <= 5; $i++) {
        $a += 10;
        $b += 5;
        $rows[] = [$i, $a, $b];
    }

    return $rows;
}

function makeWhileRows(): array
{
    $rows = [];
    $a = 0;
    $b = 0;
    $i = 0;

    while ($i <= 5) {
        $a += 10;
        $b += 5;
        $rows[] = [$i, $a, $b];
        $i++;
    }

    return $rows;
}

function makeDoRows(): array
{
    $rows = [];
    $a = 0;
    $b = 0;
    $i = 0;

    do {
        $a += 10;
        $b += 5;
        $rows[] = [$i, $a, $b];
        $i++;
    } while ($i <= 5);

    return $rows;
}

function tableRows(array $rows): void
{
    foreach ($rows as $row) {
        echo '<tr><td>' . $row[0] . '</td><td>' . $row[1] . '</td><td>' . $row[2] . '</td></tr>';
    }
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Лабораторная работа 3</title>
    <style>
        body { font-family: Verdana, Arial, sans-serif; margin: 32px; color: #263238; }
        table { border-collapse: collapse; margin-bottom: 26px; min-width: 460px; }
        th, td { border: 1px solid #8fa1ad; padding: 9px 13px; }
        th { background: #edf5f7; }
    </style>
</head>
<body>
    <h1>Лабораторная работа 3. Управляющие конструкции</h1>
    <p><strong>Выполнил:</strong> Bordeniuc Ivan, группа I2402</p>

    <h2>Расписание</h2>
    <p>Сегодня: <?= htmlspecialchars($dayName, ENT_QUOTES, 'UTF-8') ?></p>
    <table>
        <tr><th>Сотрудник</th><th>График</th></tr>
        <tr><td>John Styles</td><td><?= htmlspecialchars($john, ENT_QUOTES, 'UTF-8') ?></td></tr>
        <tr><td>Jane Doe</td><td><?= htmlspecialchars($jane, ENT_QUOTES, 'UTF-8') ?></td></tr>
    </table>

    <h2>Цикл for</h2>
    <table><tr><th>Шаг</th><th>a</th><th>b</th></tr><?php tableRows(makeForRows()); ?></table>

    <h2>Цикл while</h2>
    <table><tr><th>Шаг</th><th>a</th><th>b</th></tr><?php tableRows(makeWhileRows()); ?></table>

    <h2>Цикл do-while</h2>
    <table><tr><th>Шаг</th><th>a</th><th>b</th></tr><?php tableRows(makeDoRows()); ?></table>
</body>
</html>
