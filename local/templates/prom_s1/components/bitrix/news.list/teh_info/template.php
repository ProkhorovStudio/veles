<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);
?>

<?foreach($arResult["ITEMS"] as $arItem):?>
	<?
	$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
	$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
	?>
    <div class="docs-block" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
        <div class="docs_wrap row margin0">
            <div class="item pull-left" >
                <div class="blocks border shadow clearfix <?if($arItem["TYPE_FILE"]){echo $arItem["TYPE_FILE"];}?>">
                    <div class="inner-wrapper">
                        <div class="title">
                            <a href="<?=$arItem['FILE_LINK']?>" class="dark-color text" target="_blank"><?=$arItem['NAME']?></a>
                        </div>
                        <div class="filesize font_xs"><?=$arItem['SIZE']?></div>
                        <a href="<?=$arItem['FILE_LINK']?>" class="arrow_link"></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?endforeach;?>
