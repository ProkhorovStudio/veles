<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

global $APPLICATION; 

if ($_COOKIE['cookies_policy'] === 'true') {
    return;
}

$APPLICATION->IncludeComponent(
	"intec.universe:notifications", 
	".default", 
	array(
		"DESCRIPTION_TEXT" => "Сайт использует файлы cookie и Яндекс. Метрика с целью аналитики и повышения удобства пользования сайтом. Продолжая использовать сайт, Вы даете согласие на <a href='/politika-cookie/'>обработку файлов cookies и пользовательских данных.</a>",
		"SLIM_MODE" => "Y",
		"LINK" => "/politika-cookie/",
		"LINK_TEXT" => "Подробнее",
		"ACCEPT_TEXT" => "Принимаю",
		"COMPONENT_TEMPLATE" => ".default",
		"SLIM_TITLE" => "Использование файлов Cookie"
	),
	false
);
