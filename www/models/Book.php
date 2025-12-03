<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\behaviors\BlameableBehavior;

class Book extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%book}}';
    }

    public function behaviors()
    {
        return [
            TimestampBehavior::class,
            [
                'class' => BlameableBehavior::class,
                'createdByAttribute' => 'created_by',
                'updatedByAttribute' => false,
            ],
        ];
    }

    public function beforeSave($insert)
    {
        if ($insert) {
            $this->created_by = Yii::$app->user->id ?? 0;
        }

        return parent::beforeSave($insert);
    }

    public function rules()
    {
        return [
            [['title', 'author'], 'required'],
            [['title', 'author'], 'string', 'max' => 255],
            ['isbn', 'string', 'max' => 20],
            ['isbn', 'unique'],
            ['published_year', 'integer', 'min' => 1000, 'max' => date('Y')],
            ['description', 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Название',
            'author' => 'Автор',
            'isbn' => 'ISBN',
            'published_year' => 'Год издания',
            'description' => 'Описание',
            'created_by' => 'Создано пользователем',
            'created_at' => 'Дата создания',
            'updated_at' => 'Дата обновления',
        ];
    }

    public function getCreator()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    public function fields()
    {
        return [
            'id',
            'title',
            'author',
            'isbn',
            'published_year',
            'description',
            'created_by',
            'created_at',
            'updated_at',
        ];
    }

    public function extraFields()
    {
        return ['creator'];
    }
}