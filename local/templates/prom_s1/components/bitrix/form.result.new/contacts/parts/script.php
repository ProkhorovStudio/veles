<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use intec\core\helpers\JavaScript;

/**
 * @var array $arResult
 * @var string $sTemplateId
 */

?>
<?php if ($arResult['CONSENT']['SHOW']) { ?>
    <script type="text/javascript">
        template.load(function () {
            var $ = this.getLibrary('$');
            var node = $(<?= JavaScript::toObject('#'.$sTemplateId) ?>);
            var form = $('form', node);
            var consent = $('[name="licenses_popup"]', form);
            var submit = $('[type="submit"]', form);
            var modal = $('.personal-modal');
            var modalWrp = $('.personal-modal-wrp');

            if (!form.length || !consent.length || !submit.length)
                return;

            // общее состояние для всех форм на странице
            var global = window.__personalConsent || (window.__personalConsent = {
                openedForm: null,
                bound: false
            });

            var update = function () {
                submit.prop('disabled', !consent.prop('checked'));
            };

            var openModal = function () {
                modal.addClass('show');
                modalWrp.addClass('show');
            };

            var closeModal = function () {
                modal.removeClass('show');
                modalWrp.removeClass('show');
            };

            // клик по чекбоксу — не ставим галочку, открываем модалку
            consent.on('click', function (e) {
                e.preventDefault();
                global.openedForm = form;
                openModal();
            });

            // клик по label (тексту согласия) — тоже открываем модалку
            consent.closest('label').on('click', function (e) {
                if (e.target === consent[0])
                    return;

                e.preventDefault();
                global.openedForm = form;
                openModal();
            });

            // страховка: без галочки форма не отправится
            form.on('submit', function () {
                return consent.prop('checked');
            });

            consent.on('change', update);

            update();

            // обработчики на модалку навешиваем только один раз
            if (global.bound || !modal.length)
                return;

            global.bound = true;

            // «Принимаю» — ставим чекбокс в форме-источнике и закрываем модалку
            modal.on('click', '.button-line .accept', function () {
                if (global.openedForm) {
                    global.openedForm
                        .find('[name="licenses_popup"]')
                        .prop('checked', true)
                        .trigger('change');
                }
                closeModal();
                global.openedForm = null;
            });

            // «Не принимаю» — снимаем чекбокс в форме-источнике и закрываем модалку
            modal.on('click', '.button-line .close-modal', function () {
                if (global.openedForm) {
                    global.openedForm
                        .find('[name="licenses_popup"]')
                        .prop('checked', false)
                        .trigger('change');
                }
                closeModal();
                global.openedForm = null;
            });
        }, {
            'name': '[Component] bitrix:form.result.new (contacts)',
            'nodes': <?= JavaScript::toObject('#'.$sTemplateId) ?>
        });
    </script>
<?php } ?>