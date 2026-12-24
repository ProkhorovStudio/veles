<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use intec\core\bitrix\Component;
use intec\core\helpers\Html;

/**
 * @var array $arResult
 */

$this->setFrameMode(true);

$sTemplateId = Html::getUniqueId(null, Component::getUniqueId($this));

if (!$arResult['FORM']['SHOW'])
    return;

?>
<?= Html::beginTag('div', [
    'id' => $sTemplateId,
    'class' => [
        'widget',
        'c-form',
        'c-form-template-5'
    ],
    'data' => [
        'lazyload-use' => !empty($arResult['BACKGROUND']['IMAGE']) && $arResult['LAZYLOAD']['USE'] ? 'true' : 'false',
        'original' => !empty($arResult['BACKGROUND']['IMAGE']) && $arResult['LAZYLOAD']['USE'] ?
                                $arResult['BACKGROUND']['IMAGE'] : null
    ],
    'style' => [
        'background-color' => !empty($arResult['BACKGROUND']['COLOR']) ? $arResult['BACKGROUND']['COLOR'] : null,
        'background-image' => !empty($arResult['BACKGROUND']['IMAGE']) ?
                                (!$arResult['LAZYLOAD']['USE'] ? 'url(\''.$arResult['BACKGROUND']['IMAGE'].'\')' : null)
                                : null,
        'color' => !empty($arResult['TEXT']['COLOR']) ? $arResult['TEXT']['COLOR'] : null,
    ]
]) ?>
    <div class="widget-wrapper intec-content intec-content-visible products-form-detail">
        <div class="widget-wrapper-2 intec-content-wrapper">
            <div class="intec-grid intec-grid-wrap intec-grid-a-h-center intec-grid-i-h-25 intec-grid-a-v-center">

                <div class="intec-grid-item intec-grid-item-800-1 widget-text">
                    <div class="title-form">
                        Не нашли нужный размер?
                    </div>
                    <div class="after-title-form">
                        Укажите размеры, поделитесь спецификацией<br>
                        и мы подготовим предложение
                    </div>

                </div>
                <div class="intec-grid-item-auto intec-grid-item-800-1">
                    <div class="widget-button-wrap">
                        <?= Html::tag('div', $arResult['FORM']['BUTTON'], [
                            'class' => [
                                'widget-button',
                                'intec-ui' => [
                                    '',
                                    'control-button',
                                    'scheme-current',
                                    'size-5'
                                ]
                            ],
                            'data-role' => 'form.button'
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include(__DIR__.'/parts/script.php') ?>
<?= Html::endTag('div') ?>