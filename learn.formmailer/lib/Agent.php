<?php

namespace Learn\FormMailer;

use Bitrix\Main\Loader;
use Bitrix\Main\Mail\Event;

class Agent
{
    /**
     * Метод вызывается агентом Битрикс каждые N минут.
     * Выбирает все неотправленные записи, шлёт письмо, помечает отправленные записи
     */
    public static function sendEmails(): string
    {
        if (!Loader::includeModule('learn.formmailer')) {
            return static::getAgentName();
        }

        // Выбираем все неотправленные записи
        $result = FormEntryTable::getList([
            'filter' => ['=IS_SENT' => 'N'],
            'select' => ['ID', 'NAME', 'EMAIL', 'MESSAGE', 'CREATED_AT'],
        ]);

        while ($entry = $result->fetch()) {
            $sent = static::sendMail($entry);

            if ($sent) {
                // Помечаем запись как отправленную
                FormEntryTable::update($entry['ID'], ['IS_SENT' => 'Y']);
            }
        }

        return static::getAgentName();
    }

    private static function sendMail(array $entry): bool
    {
        $result = Event::send([
            'EVENT_NAME' => 'LEARN_FORMMAILER_NEW_ENTRY',
            'LID'        => SITE_ID,
            'C_FIELDS'   => [
                'NAME'       => htmlspecialchars($entry['NAME']),
                'EMAIL'      => htmlspecialchars($entry['EMAIL']),
                'MESSAGE'    => htmlspecialchars($entry['MESSAGE']),
                'CREATED_AT' => $entry['CREATED_AT'],
            ],
        ]);

        return $result->isSuccess();
    }

    private static function getAgentName(): string
    {
        return '\Learn\FormMailer\Agent::sendEmails();';
    }
}
