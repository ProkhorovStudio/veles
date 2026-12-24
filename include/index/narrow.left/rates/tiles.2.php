<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die(); ?>
<?php

use intec\core\collections\Arrays;
use intec\core\helpers\Html;
use intec\core\io\Path;

/**
 * @var Arrays $blocks
 * @var array $block
 * @var array $data
 * @var string $page
 * @var Path $path
 * @global CMain $APPLICATION
 */

?>
<?= Html::beginTag('div', ['style' => array (
  'margin-top' => '50px',
  'margin-bottom' => '50px',
)]) ?>
<?php $APPLICATION->IncludeComponent('intec.universe:main.rates', 'template.7', array (
  'IBLOCK_TYPE' => 'content',
  'IBLOCK_ID' => '16',
  'SECTIONS' => 
  array (
  ),
  'ELEMENTS_COUNT' => '10',
  'SETTINGS_USE' => 'N',
  'LAZYLOAD_USE' => 'N',
  'FORM_ORDER_USE' => 'Y',
  'FORM_ORDER_ID' => '4',
  'FORM_ORDER_TITLE' => 'Заказать',
  'FORM_ORDER_PROPERTY_INSERT' => 'form_text_12',
  'FORM_ORDER_TEMPLATE' => '',
  'CONSENT_USE' => 'N',
  'PROPERTY_LIST' => 
  array (
    0 => 'PROPERTY_PRODUCT_COUNT',
    1 => 'PROPERTY_PHOTO_COUNT',
    2 => 'PROPERTY_DOCUMENTS_COUNT',
    3 => 'PROPERTY_DISK_SPACE',
  ),
  'PROPERTY_ITEM_HEADER' => 'PROPERTY_UPHEADER',
  'PROPERTY_ADVANTAGES' => 'PROPERTY_ADVENTAGES',
  'PROPERTY_MARK_NEW' => 'NEW',
  'PROPERTY_MARK_HIT' => 'HIT',
  'PROPERTY_MARK_RECOMMEND' => 'ROCOMMENDED',
  'PROPERTY_PRICE' => 'PRICE',
  'PROPERTY_PRICE_DISCOUNT' => 'DISCOUNT',
  'PROPERTY_PRICE_CURRENCY' => 'CURRENCY',
  'HEADER_SHOW' => 'Y',
  'HEADER_POSITION' => 'center',
  'HEADER_TEXT' => 'Тарифы',
  'DESCRIPTION_SHOW' => 'Y',
  'DESCRIPTION_POSITION' => 'center',
  'DESCRIPTION_TEXT' => 'Вы можете установить неограниченное количество тарифных планах. Ваши клиенты смогут выбрать любой тариф в зависимости от своих потребностей и бюджета. Чем больше возможностей выбора у ваших потенциальных клиентов, тем больше людей захотят обратиться именно к вам.',
  'TABS_USE' => 'Y',
  'TABS_POSITION' => 'left',
  'COLUMNS' => '3',
  'LINK_USE' => 'N',
  'ITEM_HEADER_SHOW' => 'Y',
  'MARKS_SHOW' => 'Y',
  'PROPERTIES_SHOW' => 'Y',
  'ADVANTAGES_SHOW' => 'Y',
  'PRICE_SHOW' => 'Y',
  'PRICE_BASE_SHOW' => 'Y',
  'PRICE_DISCOUNT_SHOW' => 'Y',
  'PRICE_DIFFERENCE_SHOW' => 'Y',
  'SLIDER_LOOP' => '',
  'CACHE_TYPE' => 'A',
  'CACHE_TIME' => '3600000',
  'CACHE_NOTES' => '',
  'SORT_BY' => 'SORT',
  'ORDER_BY' => 'ASC',
  'PROPERTY_CURRENCY' => 'CURRENCY',
  'PROPERTY_DISCOUNT' => 'DISCOUNT',
  'PROPERTY_DISCOUNT_TYPE' => 'CURRENCY',
  'PROPERTY_DETAIL_URL' => 'LINK',
  'VIEW' => 'simple',
  'COUNTER_SHOW' => 'Y',
  'COUNTER_TEXT' => 'ТАРИФ',
  'DISCOUNT_SHOW' => 'Y',
  'PREVIEW_SHOW' => 'Y',
  'BUTTON_SHOW' => 'Y',
  'BUTTON_TEXT' => 'Заказать',
  'BUTTON_MODE' => 'order',
  'ORDER_FORM_ID' => '4',
  'ORDER_FORM_TEMPLATE' => '.default',
  'ORDER_FORM_FIELD' => 'form_text_12',
  'ORDER_FORM_TITLE' => 'Заказать',
  'ORDER_CONSENT' => 'SITE_DIR#company/consent/',
  'SLIDER_USE' => 'Y',
  'SLIDER_NAV' => 'Y',
  'SLIDER_DOTS' => 'Y',
  'SLIDER_AUTO_USE' => 'Y',
  'SLIDER_AUTO_TIME' => '10000',
  'SLIDER_AUTO_HOVER' => 'N',
  'SECTION_DESCRIPTION_SHOW' => 'Y',
  'SECTION_DESCRIPTION_POSITION' => 'center',
), false) ?>
<?= Html::endTag('div') ?>
