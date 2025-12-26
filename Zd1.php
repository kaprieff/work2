<?php

/**
 * Вычисляет факториал числа с помощью цикла while.
 *
 * @param int $n Число, для которого вычисляется факториал
 * @return int Факториал числа
 */
function factorial(int $n): int
{
    if ($n < 0) {
        return 0;
    }

    $result = 1;
    $i = 1;

    while ($i <= $n) {
        $result *= $i;
        $i++;
    }

    return $result;
}

echo "Введите число для вычисления факториала: ";
$handle = fopen("php://stdin", "r");
$input = trim(fgets($handle));
fclose($handle);

$n = (int) $input;

if ($n < 0) {
    fwrite(STDERR, "Ошибка: факториал определён только для неотрицательных чисел.\n");
    exit(1);
}

$result = factorial($n);
echo "Факториал {$n} = {$result}\n";