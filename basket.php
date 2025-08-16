<?php
declare(strict_types=1);

// --- Константы ---
const OPERATION_EXIT   = 0;
const OPERATION_ADD    = 1;
const OPERATION_DELETE = 2;
const OPERATION_PRINT  = 3;

// Список операций для вывода пользователю
$operations = [
    OPERATION_EXIT   => 'Выход',
    OPERATION_ADD    => 'Добавить покупку',
    OPERATION_DELETE => 'Удалить покупку',
    OPERATION_PRINT  => 'Показать список покупок'
];

// --- Переменные ---
$basket = [];

// --- Функции ---
/**
 * Отображает список покупок и запрашивает у пользователя следующую операцию.
 *
 * @param array<int,string> $basket
 * @param array<int,string> $operations
 * @return int
 */
function requestOperation(array $basket, array $operations): int {
    echo "Текущий список покупок:" . PHP_EOL;
    printBasket($basket);

    echo PHP_EOL . "Выберите операцию:" . PHP_EOL;
    foreach ($operations as $key => $op) {
        echo $key . ' - ' . $op . PHP_EOL;
    }

    $choice = readline("Ваш выбор: ");
    return (int)$choice;
}

/**
 * Добавляет новую покупку в корзину.
 *
 * @param array<int,string> &$basket
 * @return void
 */
function addPurchase(array &$basket): void {
    $item = readline("Введите название покупки: ");
    if ($item !== '') {
        $basket[] = $item;
        echo "Добавлено: $item" . PHP_EOL;
    } else {
        echo "Пустая строка не добавлена" . PHP_EOL;
    }
}

/**
 * Удаляет покупку по её номеру.
 *
 * @param array<int,string> &$basket
 * @return void
 */
function deletePurchase(array &$basket): void {
    if (empty($basket)) {
        echo "Список пуст, нечего удалять" . PHP_EOL;
        return;
    }

    printBasket($basket);
    $num = (int)readline("Введите номер покупки для удаления: ");

    if (isset($basket[$num - 1])) {
        $removed = $basket[$num - 1];
        unset($basket[$num - 1]);
        $basket = array_values($basket); // перенумерация
        echo "Удалено: $removed" . PHP_EOL;
    } else {
        echo "Неверный номер" . PHP_EOL;
    }
}

/**
 * Выводит список покупок.
 *
 * @param array<int,string> $basket
 * @return void
 */
function printBasket(array $basket): void {
    if (empty($basket)) {
        echo "Список пуст." . PHP_EOL;
        return;
    }
    foreach ($basket as $i => $item) {
        echo ($i + 1) . ". " . $item . PHP_EOL;
    }
}

// --- Основная программа ---
do {
    $operationNumber = requestOperation($basket, $operations);

    echo 'Выбрана операция: ' . ($operations[$operationNumber] ?? 'Неизвестно') . PHP_EOL;

    switch ($operationNumber) {
        case OPERATION_ADD:
            addPurchase($basket);
            break;

        case OPERATION_DELETE:
            deletePurchase($basket);
            break;

        case OPERATION_PRINT:
            printBasket($basket);
            break;
    }

    echo PHP_EOL . "-----" . PHP_EOL;
} while ($operationNumber !== OPERATION_EXIT);

echo 'Программа завершена' . PHP_EOL;