<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Context;
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Main\Localization\Loc;

class DemoAjaxFeedbackComponent extends CBitrixComponent implements Controllerable
{
    public function configureActions(): array
    {
        return [
            'submit' => [
                'prefilters' => [],
            ],
        ];
    }

    public function executeComponent()
    {
        $this->arResult['POLICY_URL'] = (string)($this->arParams['POLICY_URL'] ?? '/privacy/');
        $this->includeComponentTemplate();
    }

    public function submitAction(): array
    {
        Loc::loadMessages(__FILE__);

        if (!check_bitrix_sessid()) {
            return $this->error(Loc::getMessage('DEMO_AJAX_FEEDBACK_ERROR_SESSION'));
        }

        $request = Context::getCurrent()->getRequest();
        $name = trim((string)$request->getPost('name'));
        $phone = trim((string)$request->getPost('phone'));
        $email = trim((string)$request->getPost('email'));
        $message = trim((string)$request->getPost('message'));
        $consent = (string)$request->getPost('consent') === 'Y';

        $errors = [];
        if ($name === '') {
            $errors['name'] = Loc::getMessage('DEMO_AJAX_FEEDBACK_REQUIRED');
        }
        if ($phone === '' && $email === '') {
            $errors['phone'] = Loc::getMessage('DEMO_AJAX_FEEDBACK_CONTACT_REQUIRED');
        }
        if (!$consent) {
            $errors['consent'] = Loc::getMessage('DEMO_AJAX_FEEDBACK_CONSENT_REQUIRED');
        }

        if ($errors !== []) {
            return [
                'status' => 'error',
                'errors' => $errors,
            ];
        }

        return [
            'status' => 'success',
            'message' => Loc::getMessage('DEMO_AJAX_FEEDBACK_SUCCESS'),
            'data' => [
                'name' => $name,
                'phone' => $phone,
                'email' => $email,
                'message' => $message,
            ],
        ];
    }

    private function error(string $message): array
    {
        return [
            'status' => 'error',
            'message' => $message,
        ];
    }
}
