<?php if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die() ?>
<?php
/**
 * @var array $aMenuLinks
 */

global $APPLICATION;

$aMenuLinksExt = $APPLICATION->IncludeComponent(
	"intec.universe:menu.sections", 
	"", 
	[
		"IS_SEF" => "Y",
		"SEF_BASE_URL" => "/catalog/",
		"SECTION_PAGE_URL" => "#SECTION_CODE#/",
		"DETAIL_PAGE_URL" => "#SECTION_CODE#/#ELEMENT_ID#",
		"IBLOCK_TYPE" => "catalogs",
		"IBLOCK_ID" => "17",
		"DEPTH_LEVEL" => "8",
		"CACHE_TYPE" => "A",
		"CACHE_TIME" => "36000000",
		"ID" => $_REQUEST["ID"],
		"SECTION_URL" => "/catalog/?SECTION_ID=#ID#",
		"USUAL" => "N",
		"ELEMENTS_ROOT" => "N",
		"ELEMENTS_SECTIONS" => "N",
		"ELEMENTS_COUNT" => "N"
	],
	false
);

$aMenuLinks = array_merge($aMenuLinks, $aMenuLinksExt);
