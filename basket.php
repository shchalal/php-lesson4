<?php
declare(strict_types=1);

const OPERATION_EXIT   = 0;
const OPERATION_ADD    = 1;
const OPERATION_DELETE = 2;
const OPERATION_PRINT  = 3;

$operations = [
    OPERATION_EXIT   => OPERATION_EXIT   . '. Завершить программу.',
    OPERATION_ADD    => OPERATION_ADD    . '. Добавить товар в список покупок.',
    OPERATION_DELETE => OPERATION_DELETE . '. Удалить товар из списка покупок.',
    OPERATION_PRINT  => OPERATION_PRINT  . '. Отобразить список покупок.',
];

$items = [];

D
function clearScreen(): void {
    system('clear');
 
}


function showList(array $items): void {
    if (count($items)) {
        echo 'Ваш список покупок: ' . PHP_EOL;
        echo implode("\n", $items) . "\n";
    } else {
        echo 'Ваш список покупок пуст.' . PHP_EOL;
    }
}


function promptOperation(array $operations, array $items): int {
    do {
        clearScreen();

        showList($items);

        echo 'Выберите операцию для выполнения: ' . PHP_EOL;
        echo implode(PHP_EOL, $operations) . PHP_EOL . '> ';
        $operationNumber = trim(fgets(STDIN));

        if (!array_key_exists($operationNumber, $operations)) {
            clearScreen();
            echo '!!! Неизвестный номер операции, повторите попытку.' . PHP_EOL;
        }
    } while (!array_key_exists($operationNumber, $operations));


    return (int)$operationNumber;
}


function handleAdd(array &$items): void {
    echo "Введение название товара для добавления в список: \n> ";
    $itemName = trim(fgets(STDIN));
    $items[] = $itemName;
}


function handleDelete(array &$items): void {
    echo 'Текущий список покупок:' . PHP_EOL;
    echo 'Список покупок: ' . PHP_EOL;
    echo implode("\n", $items) . "\n";

    echo 'Введение название товара для удаления из списка:' . PHP_EOL . '> ';
    $itemName = trim(fgets(STDIN));

    if (in_array($itemName, $items, true) !== false) {
        while (($key = array_search($itemName, $items, true)) !== false) {
            unset($items[$key]);
        }
    }
}


function handlePrint(array $items): void {
    echo 'Ваш список покупок: ' . PHP_EOL;
    echo implode(PHP_EOL, $items) . PHP_EOL;
    echo 'Всего ' . count($items) . ' позиций. '. PHP_EOL;
    echo 'Нажмите enter для продолжения';
    fgets(STDIN);
}



while (true) {
    $operationNumber = promptOperation($operations, $items);

    echo 'Выбрана операция: '  . $operations[$operationNumber] . PHP_EOL;

    switch ($operationNumber) {
        case OPERATION_ADD:
            handleAdd($items);
            break;

        case OPERATION_DELETE:
            handleDelete($items);
            break;

        case OPERATION_PRINT:
            handlePrint($items);
            break;

        case OPERATION_EXIT:
            echo "\n ----- \n";
            break 2;
    }

    echo "\n ----- \n";
}

echo 'Программа завершена' . PHP_EOL;


