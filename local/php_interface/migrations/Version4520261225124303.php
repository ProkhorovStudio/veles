<?php

namespace Sprint\Migration;

class Version4520261225124303 extends Version
{
    protected $author = 'PavelPro';

    protected $description   = 'Добавление склада
Перенос элементов инфоблоков
Инфоблок: [prom_contacts_s1] Контакты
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
