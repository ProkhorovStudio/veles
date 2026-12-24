<?

use Bitrix\Main\ModuleManager;

if (ModuleManager::isModuleInstalled('sale')) {
    $aMenuLinks = Array(
        Array(
            "Личные данные",
            "/personal/profile/private/",
            Array(),
            Array(),
            ""
        ),
        Array(
            "Подписки",
            "/personal/profile/subscribe/",
            Array(),
            Array(),
            ""
        )
    );
} else {
    $aMenuLinks = Array(
        Array(
            "Личные данные",
            "/personal/profile/private/",
            Array(),
            Array(),
            ""
        )
    );
}

?>