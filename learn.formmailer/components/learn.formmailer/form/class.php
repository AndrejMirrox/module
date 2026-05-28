<?php

namespace Learn\FormMailer;

use Bitrix\Main\Loader;
use CBitrixComponent;

class FormComponent extends CBitrixComponent
{
    public function onPrepareComponentParams($arParams): array
    {
        return $arParams;
    }

    public function executeComponent(): void
    {
        if (!Loader::includeModule('learn.formmailer')) {
            ShowError('Модуль learn.formmailer не установлен');
            return;
        }

        $this->arResult['ERRORS']  = [];
        $this->arResult['SUCCESS'] = false;

        if ($this->isPost()) {
            $this->processForm();
        }

        $this->includeComponentTemplate();
    }

    private function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST'
            && check_bitrix_sessid();
    }

    private function processForm(): void
    {
        $name    = trim($_POST['name']    ?? '');
        $email   = trim($_POST['email']   ?? '');
        $message = trim($_POST['message'] ?? '');

        if ($name === '') {
            $this->arResult['ERRORS'][] = 'Введите имя';
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->arResult['ERRORS'][] = 'Введите корректный email';
        }

        if ($message === '') {
            $this->arResult['ERRORS'][] = 'Введите сообщение';
        }

        if (!empty($this->arResult['ERRORS'])) {
            return;
        }

        $result = FormEntryTable::add([
            'NAME'    => $name,
            'EMAIL'   => $email,
            'MESSAGE' => $message,
        ]);

        if ($result->isSuccess()) {
            $this->arResult['SUCCESS'] = true;
        } else {
            $this->arResult['ERRORS'] = $result->getErrorMessages();
        }
    }
}
