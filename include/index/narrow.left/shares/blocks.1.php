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
  'padding-top' => '50px',
  'padding-bottom' => '50px',
  'background-color' => '#f8f9fb',
)]) ?>
<?php $APPLICATION->IncludeComponent('intec.universe:main.shares', 'template.2', array (
  'IBLOCK_TYPE' => 'content',
  'IBLOCK_ID' => '26',
  'ELEMENTS_COUNT' => '2',
  'SETTINGS_USE' => 'Y',
  'LAZYLOAD_USE' => 'N',
  'HEADER_BLOCK_SHOW' => 'Y',
  'HEADER_BLOCK_POSITION' => 'left',
  'HEADER_BLOCK_TEXT' => 'Акции',
  'DESCRIPTION_BLOCK_SHOW' => 'Y',
  'DESCRIPTION_BLOCK_POSITION' => 'left',
  'DESCRIPTION_BLOCK_TEXT' => 'Предлагайте пользователям акции, устраивайте распродажи для повышения конверсии и продаж. На сайте предусмотрен функционал для создания выгодных предложений. Благодаря ярким баннерам акция станет заметна и привлечет больше пользователей.',
  'LINE_COUNT' => '2',
  'LINK_USE' => 'Y',
  'DESCRIPTION_USE' => 'Y',
  'ELEMENT_HEADER_SHOW' => 'Y',
  'LINK_ALL_SHOW' => 'Y',
  'PREVIEW_SHOW' => 'Y',
  'PREVIEW_TRUNCATE_USE' => 'Y',
  'PREVIEW_TRUNCATE_WORDS' => 30,
  'TIMER_SHOW' => 'Y',
  'TIMER_TIMER_SECONDS_SHOW' => 'N',
  'TIMER_TIMER_HEADER_SHOW' => 'Y',
  'TIMER_TIMER_HEADER' => 'До конца акции',
  'TIMER_SALE_SHOW' => 'Y',
  'TIMER_PROPERTY_DISCOUNT' => 'SALE',
  'TIMER_SALE_HEADER_SHOW' => 'N',
  'LIST_PAGE_URL' => '',
  'SECTION_URL' => '',
  'DETAIL_URL' => '',
  'NAVIGATION_USE' => 'Y',
  'NAVIGATION_ID' => 'news',
  'NAVIGATION_MODE' => 'ajax',
  'NAVIGATION_TEMPLATE' => 'lazy.2',
  'SORT_BY' => 'SORT',
  'ORDER_BY' => 'ASC',
  'DATE_SHOW' => 'Y',
  'DATE_FORMAT' => 'd.m.Y',
  'SEE_ALL_SHOW' => 'Y',
  'SEE_ALL_PLACE' => 'top',
  'SEE_ALL_POSITION' => 'right',
  'SEE_ALL_TEXT' => 'Все акции',
  'NAVIGATION_ALL' => 'N',
  'PAGINATION_USE' => 'Y',
  'PAGINATION_AJAX' => 'Y',
  'PAGINATION_TEMPLATE' => 'lazy.1',
  'PAGINATION_NAME' => 'Акции',
  'PAGINATION_REVERSE' => 'Y',
  'PAGINATION_ALWAYS' => 'Y',
  'PAGINATION_ALL' => 'Y',
  'PAGINATION_WINDOW' => '5',
  'PAGINATION_SAVE' => 'N',
  'CACHE_TYPE' => 'A',
  'CACHE_TIME' => 3600000,
), false) ?>
<?= Html::endTag('div') ?>
