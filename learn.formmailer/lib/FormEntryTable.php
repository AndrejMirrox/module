<?php

namespace Learn\FormMailer;

use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\StringField;
use Bitrix\Main\ORM\Fields\TextField;
use Bitrix\Main\ORM\Fields\DatetimeField;
use Bitrix\Main\ORM\Fields\EnumField;
use Bitrix\Main\ORM\Fields\Validators\LengthValidator;
use Bitrix\Main\Type\DateTime;

class FormEntryTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'learn_form_entry';
    }

    public static function getMap(): array
    {
        return [
            new IntegerField('ID', [
                'primary'      => true,
                'autocomplete' => true,
            ]),

            new StringField('NAME', [
                'required'   => true,
                'title'      => 'Имя',
                'validation' => fn() => [new LengthValidator(1, 255)],
            ]),

            new StringField('EMAIL', [
                'required'   => true,
                'title'      => 'Email',
                'validation' => fn() => [new LengthValidator(1, 255)],
            ]),

            new TextField('MESSAGE', [
                'required' => true,
                'title'    => 'Сообщение',
            ]),

            new DatetimeField('CREATED_AT', [
                'title'         => 'Дата создания',
                'default_value' => fn() => new DateTime(),
            ]),

            new EnumField('IS_SENT', [
                'title'         => 'Отправлено',
                'values'        => ['Y', 'N'],
                'default_value' => 'N',
            ]),
        ];
    }
}
