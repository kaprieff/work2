<?php

/**
 * Проверяет, является ли число простым.
 *
 * @param int $num Число для проверки
 * @return bool true, если число простое, иначе false
 */
function isPrime(int $num): bool
{
    if ($num <= 1) {
        return false;
    }
    if ($num === 2) {
        return true;
    }
    if ($num % 2 === 0) {
        return false;
    }

    for ($i = 3; $i * $i <= $num; $i += 2) {
        if ($num % $i === 0) {
            return false;
        }
    }

    return true;
}

echo "Простые числа от 1 до 100:\n";

for ($i = 2; $i <= 100; $i++) {
    if (isPrime($i)) {
        echo $i . " ";
    }
}

echo "\n";