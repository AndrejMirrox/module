<?php

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ModuleManager;
use Bitrix\Main\Application;

Loc::loadMessages(__FILE__);

class learn_formmailer extends CModule
{
    public $MODULE_ID          = 'learn.formmailer';
    public $MODULE_VERSION;
    public $MODULE_VERSION_DATE;
    public $MODULE_NAME        = 'Form Mailer';
    public $MODULE_DESCRIPTION = 'Сохраняет записи формы и отправляет письма через агент';
    public $PARTNER_NAME       = 'Learn';

    public function __construct()
    {
        $arModuleVersion = [];
        include __DIR__ . '/version.php';
        $this->MODULE_VERSION      = $arModuleVersion['VERSION'];
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];
    }

    public function DoInstall(): void
    {
        $this->InstallDB();
        $this->InstallFiles();
        $this->InstallAgents();
        ModuleManager::registerModule($this->MODULE_ID);
    }

    public function DoUninstall(): void
    {
        $this->UnInstallAgents();
        $this->UnInstallFiles();
        $this->UnInstallDB();
        ModuleManager::unRegisterModule($this->MODULE_ID);
    }

    public function InstallDB(): void
    {
        $connection = Application::getConnection();
        $connection->queryExecute('
            CREATE TABLE IF NOT EXISTS `learn_form_entry` (
                `ID`         INT(11)      NOT NULL AUTO_INCREMENT,
                `NAME`       VARCHAR(255) NOT NULL,
                `EMAIL`      VARCHAR(255) NOT NULL,
                `MESSAGE`    TEXT         NOT NULL,
                `CREATED_AT` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
                `IS_SENT`    CHAR(1)      NOT NULL DEFAULT \'N\',
                PRIMARY KEY (`ID`),
                INDEX `idx_is_sent` (`IS_SENT`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ');
    }

    public function UnInstallDB(): void
    {
        $connection = Application::getConnection();
        $connection->queryExecute('DROP TABLE IF EXISTS `learn_form_entry`');
    }

    public function InstallFiles(): void
    {
        // Копируем компоненты из папки модуля в local/components/
        CopyDirFiles(
            __DIR__ . '/../components',
            $_SERVER['DOCUMENT_ROOT'] . '/local/components',
            true,  
            true   
        );
    }

    public function UnInstallFiles(): void
    {
        // Удаляем компоненты из local/components/
        DeleteDirFilesEx('/local/components/learn.formmailer');
    }

    public function InstallAgents(): void
    {
        \CAgent::AddAgent(
            '\Learn\FormMailer\Agent::sendEmails();',
            'learn.formmailer',
            'N',
            300,
            '',
            'Y',
            '',
        );
    }

    public function UnInstallAgents(): void
    {
        \CAgent::RemoveModuleAgents($this->MODULE_ID);
    }
}
