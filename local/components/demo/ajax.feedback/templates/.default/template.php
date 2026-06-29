<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);
?>
<form class="demo-feedback" data-demo-feedback>
    <?=bitrix_sessid_post()?>
    <label>
        <?=Loc::getMessage('DEMO_AJAX_FEEDBACK_FIELD_NAME')?>
        <input type="text" name="name" required>
    </label>
    <label>
        <?=Loc::getMessage('DEMO_AJAX_FEEDBACK_FIELD_PHONE')?>
        <input type="tel" name="phone">
    </label>
    <label>
        <?=Loc::getMessage('DEMO_AJAX_FEEDBACK_FIELD_EMAIL')?>
        <input type="email" name="email">
    </label>
    <label>
        <?=Loc::getMessage('DEMO_AJAX_FEEDBACK_FIELD_MESSAGE')?>
        <textarea name="message"></textarea>
    </label>
    <label>
        <input type="checkbox" name="consent" value="Y" required>
        <?=Loc::getMessage('DEMO_AJAX_FEEDBACK_CONSENT')?> <a href="<?=htmlspecialcharsbx($arResult['POLICY_URL'])?>"><?=Loc::getMessage('DEMO_AJAX_FEEDBACK_POLICY')?></a>
    </label>
    <button type="submit"><?=Loc::getMessage('DEMO_AJAX_FEEDBACK_SUBMIT')?></button>
    <div data-demo-feedback-result hidden></div>
</form>

<script>
BX.ready(function () {
    var form = document.querySelector('[data-demo-feedback]');
    if (!form) {
        return;
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();

        BX.ajax.runComponentAction('demo:ajax.feedback', 'submit', {
            mode: 'class',
            data: new FormData(form)
        }).then(function (response) {
            var result = form.querySelector('[data-demo-feedback-result]');
            result.hidden = false;
            result.textContent = response.data.message || response.data.status;
        });
    });
});
</script>
