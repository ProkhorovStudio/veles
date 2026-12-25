<?php

namespace Sprint\Migration;

class VersionBanners20261225132726 extends Version
{
    protected $author = 'PavelPro';

    protected $description   = 'Изменение баннера на главной
Перенос элементов инфоблоков
Инфоблок: [bannerindex] Баннер на главной(перед продуктами)
Элементы для переноса: Все
Способ: Добавить или обновить элементы с совпадающими CODE
Поля для переноса: Все
Свойства для переноса: Все';

    protected $moduleVersion = '6.0.6';

    /**
     * @throws Exceptions\MigrationException
     * @throws Exceptions\RestartException
     * @return bool|void
     */
    public function up()
    {
        $this->getExchangeManager()
             ->IblockElementsImport()
             ->setLimit(20)
             ->execute(function ($item) {
                 $this->getHelperManager()
                      ->Iblock()
                      ->saveElementByCode(
                          $item['iblock_id'],
                          $item['fields'],
                          $item['properties']
                      );
             });
    }

    /**
     * @throws Exceptions\MigrationException
     * @throws Exceptions\RestartException
     * @return bool|void
     */
    public function down()
    {
        $this->getExchangeManager()
             ->IblockElementsImport()
             ->setLimit(10)
             ->execute(function ($item) {
                 $this->getHelperManager()
                      ->Iblock()
                      ->deleteElementByCode(
                          $item['iblock_id'],
                          $item['fields']['CODE']
                 );
             });
    }
}
