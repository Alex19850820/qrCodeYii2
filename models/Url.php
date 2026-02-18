<?php

namespace app\models;

use yii\db\ActiveRecord;

class Url extends ActiveRecord
{
    public static function tableName()
    {
        return 'urls';
    }

    public function rules()
    {
        return [
            [['original_url'], 'required', 'message' => 'URL обязателен для заполнения'],
            ['original_url', 'url', 
                'defaultScheme' => 'https',
                'message' => 'Пожалуйста, введите корректный URL (с http:// или https://)'
            ],
            ['short_code', 'string', 'length' => 8],
            ['short_code', 'unique'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'original_url' => 'Введите URL',
        ];
    }
}
