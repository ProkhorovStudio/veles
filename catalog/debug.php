<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

$APPLICATION->SetTitle("Отладка товара");

// Получаем первый товар для примера
$res = CIBlockElement::GetList(
    array(),
    array('IBLOCK_ID' => 47),
    false,
    array('nTopCount' => 1),
    array('*', 'PROPERTY_*')
);

if ($ob = $res->GetNextElement()) {
    $fields = $ob->GetFields();
    $props = $ob->GetProperties();
    
    echo '<h2>Поля элемента:</h2>';
    echo '<pre>';
    print_r($fields);
    echo '</pre>';
    
    echo '<h2>Свойства элемента:</h2>';
    echo '<pre>';
    print_r($props);
    echo '</pre>';
}

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");
?>