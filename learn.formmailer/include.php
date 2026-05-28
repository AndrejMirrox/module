<?php

use Bitrix\Main\Loader;

// автозагрузка классов модуля
Loader::registerAutoLoadClasses('learn.formmailer', [
    'Learn\FormMailer\FormEntryTable' => 'lib/FormEntryTable.php',
    'Learn\FormMailer\Agent'          => 'lib/Agent.php',
    'Learn\FormMailer\FormComponent'  => 'components/learn.formmailer/form/class.php',
]);
