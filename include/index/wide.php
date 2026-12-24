<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die(); ?>
<?php

use intec\core\helpers\Html;
use intec\core\collections\Arrays;
use intec\core\io\Path;

/**
 * @var Arrays $blocks
 * @var string $page
 * @var Closure $render($block, $data = [])
 * @var Path $path
 * @global CMain $APPLICATION
 */

$render($blocks->get('icons'));
$render($blocks->get('advantages'));
$render($blocks->get('sections'));
$render($blocks->get('categories'));
$render($blocks->get('products'));
$render($blocks->get('product-day'));
$render($blocks->get('shares'));
$render($blocks->get('services'));

?>
<?= Html::beginTag('div') ?>
<?php $APPLICATION->IncludeComponent(
    "intec.universe:main.widget",
    "form.1",
    array(
        "SETTINGS_USE" => "Y",
        "LAZYLOAD_USE" => "N",
        "WEB_FORM_ID" => "2",
        "WEB_FORM_TITLE_SHOW" => "Y",
        "WEB_FORM_DESCRIPTION_SHOW" => "Y",
        "WEB_FORM_BACKGROUND" => "theme",
        "WEB_FORM_BACKGROUND_OPACITY" => "",
        "WEB_FORM_TEXT_COLOR" => "light",
        "WEB_FORM_POSITION" => "right",
        "WEB_FORM_ADDITIONAL_PICTURE_SHOW" => "Y",
        "WEB_FORM_ADDITIONAL_PICTURE" => "/images/main/form.1.picture.png",
        "WEB_FORM_ADDITIONAL_PICTURE_HORIZONTAL" => "center",
        "WEB_FORM_ADDITIONAL_PICTURE_VERTICAL" => "center",
        "WEB_FORM_ADDITIONAL_PICTURE_SIZE" => "contain",
        "BLOCK_BACKGROUND" => "/images/main/form.1.background.jpg",
        "BLOCK_BACKGROUND_PARALLAX_USE" => "N",
        "CACHE_TYPE" => "A",
        "CACHE_TIME" => "3600000"
    ),
    false
); ?>
<?= Html::endTag('div') ?>
<?php

$render($blocks->get('gallery'));
$render($blocks->get('projects'));
$render($blocks->get('stages'));
$render($blocks->get('video'));
$render($blocks->get('collections'));
$render($blocks->get('rates'));
$render($blocks->get('staff'));
$render($blocks->get('certificates'));
$render($blocks->get('faq'));
$render($blocks->get('videos'));
$render($blocks->get('products-reviews'));
$render($blocks->get('images'));
$render($blocks->get('articles'));
$render($blocks->get('reviews'));
$render($blocks->get('about'));
$render($blocks->get('brands'));
$render($blocks->get('stories'));
$render($blocks->get('instagram'));
?>
<div class="intec-content">
    <div class="intec-content-wrapper">
        <div class="video-block" style="text-align: center;">

            <style>
                #mute-toggle-btn-main{
                    display: block;
                    width: 150px;
                    color:#fff;
                    background: #81ae64 !important;
                    border:none;
                    transition: all 0.3s;
                    margin: 0 auto;
                    margin-top: 12px;
                    cursor: pointer;
                    padding: 7px;
                    border-radius:2px;
                }
                #mute-toggle-btn-main:hover{
                    background: #9cc085 !important;
                }

                @media (max-width:1100px) {
                    .video-block iframe {
                        display: block;
                        width: 100%;
                        height: auto;
                        aspect-ratio: 16 / 9;
                        border: none;
                    }
                }
            </style>

            <!-- Плеер Rutube -->
            <iframe
                      id="rutube-player-main"
                      width="720"
                      height="405"
                      src="https://rutube.ru/play/embed/95f1e6c6d07ff6bbf3b58cf318614a6e/"
                      style="border: none;"
                      allow="clipboard-write; autoplay"
                      allowFullScreen>
              </iframe>


              <button id="mute-toggle-btn-main" style="margin-top: 10px;">Включить звук</button>

            <script>
                document.addEventListener("DOMContentLoaded", function () {
                    const player = document.getElementById('rutube-player-main');
                    const toggleBtn = document.getElementById('mute-toggle-btn-main');

                    if (!player || !toggleBtn)
                        return;

                    let isMuted = true;

                    function sendCommand(commandType) {
                        const message = JSON.stringify({ type: commandType, data: {} });
                        player.contentWindow.postMessage(message, '*');
                    }

                    function updateButtonLabel() {
                        if (isMuted) {
                            toggleBtn.textContent = 'Включить звук';
                        } else {
                            toggleBtn.textContent = 'Выключить звук';
                        }
                    }

                    player.addEventListener('load', function () {
                        setTimeout(function () {
                            sendCommand('player:mute');
                            sendCommand('player:play');
                            isMuted = true;
                            updateButtonLabel();
                        }, 500);
                    });

                    toggleBtn.addEventListener('click', function () {
                        if (isMuted) {
                            sendCommand('player:unMute');
                            isMuted = false;
                        } else {
                            sendCommand('player:mute');
                            isMuted = true;
                        }
                        updateButtonLabel();
                    });
                });
            </script>

        </div>
    </div>
</div>
<?php
$render($blocks->get('news'));
$render($blocks->get('contacts'));

?>
