<?php if (!defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;
use intec\core\helpers\Html;

/**
 * @var array $arVisual
 */

?>
<?php return function (&$arItem) use (&$arVisual) {
    $fRender = function (&$arItem, $bOffer = false) use (&$arVisual) { ?>
        <?= Html::beginTag('div', [
            'class' => 'catalog-section-item-quantity',
            'data-offer' => $bOffer ? $arItem['ID'] : 'false',
            'data-role' => 'item.quantity'
        ]) ?>
            <div class="intec-grid intec-grid-a-v-baseline">
                <?php if ($arItem['CAN_BUY']) { ?>
                    <?php if ($arVisual['QUANTITY']['MODE'] === 'number') { ?>
                        <?php if ($arItem['CATALOG_QUANTITY'] > 0) { ?>
                        <?php } else { ?>
                            <div class="catalog-section-item-quantity-icon intec-grid-item-auto catalog-section-item-quantity-available"></div>
                        <?php } ?>
                    <?php } else if ($arVisual['QUANTITY']['MODE'] === 'text') {?>
                        <?php if ($arItem['CATALOG_QUANTITY'] >= $arVisual['QUANTITY']['BOUNDS']['MANY'] || $arItem['CATALOG_QUANTITY'] <= 0) { ?>
                        <?php } else if ($arItem['CATALOG_QUANTITY'] <= $arVisual['QUANTITY']['BOUNDS']['FEW']) { ?>
                        <?php } else if ($arItem['CATALOG_QUANTITY'] >= $arVisual['QUANTITY']['BOUNDS']['FEW'] && $arItem['CATALOG_QUANTITY'] <= $arVisual['QUANTITY']['BOUNDS']['MANY']) { ?>
                        <?php } ?>
                    <?php } else if ($arVisual['QUANTITY']['MODE'] === 'logic') { ?>
                    <?php } ?>
                <?php } else { ?>
                <?php } ?>
            </div>
        <?= Html::endTag('div') ?>
    <?php } ?>
    <?php

        $fRender($arItem, false);

        if ($arVisual['OFFERS']['USE'] && $arItem['DATA']['OFFER']) {
            foreach ($arItem['OFFERS'] as &$arOffer)
                $fRender($arOffer, true);

            unset($arOffer);
        }

    ?>
<?php } ?>