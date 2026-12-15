<?php define("NEED_AUTH", true);

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

use Bitrix\Main\ModuleManager;

$APPLICATION->SetTitle("Личный кабинет пользователя");

?>

<?php $APPLICATION->IncludeComponent(
    "custom:personal.section",
    "template.1", 
    array(
        "PAGE_VARIABLE" => "page",
        "SEF_MODE" => "Y",
        "SET_STATUS_404" => "Y",
        "SHOW_404" => "Y",
        "MESSAGE_404" => "",
        "FILE_404" => "/404.php",
        "CHAIN_MAIN_NAME" => "Личный кабинет",
        "TITLE_SET" => "Y",
        "PRIVATE_PAGE_NAME" => "Персональные данные",
        "SEF_FOLDER" => "/personal/profile/",
        "SEF_URL_TEMPLATES" => array(
            "private" => "private/",
        )
    ),
    false
); ?>