<?php

namespace app\models;

use Yii;

/**
 * Модель аренды электровелосипеда.
 */
class Rental extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'rental';
    }

    public function rules()
    {
        return [
            [['user_id'], 'required', 'message' => 'Выберите пользователя.'],
            [['bike_id'], 'required', 'message' => 'Выберите электровелосипед.'],
            [['start_time'], 'required', 'message' => 'Укажите начало аренды.'],
            [['status_id'], 'required', 'message' => 'Выберите статус аренды.'],
            [['user_id', 'bike_id', 'status_id'], 'integer'],
            [['start_time', 'end_time'], 'safe'],
            [['end_time'], 'validateEndTime'],
            [['bike_id'], 'exist', 'skipOnError' => true, 'targetClass' => Bike::className(), 'targetAttribute' => ['bike_id' => 'id']],
            [['status_id'], 'exist', 'skipOnError' => true, 'targetClass' => RentalStatus::className(), 'targetAttribute' => ['status_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    public function beforeValidate()
    {
        // datetime-local sends values with "T"; MySQL DATETIME uses a space.
        foreach (['start_time', 'end_time'] as $attribute) {
            if ($this->$attribute === '') {
                $this->$attribute = null;
            } elseif (is_string($this->$attribute)) {
                $this->$attribute = str_replace('T', ' ', $this->$attribute);
                if (strlen($this->$attribute) === 16) {
                    $this->$attribute .= ':00';
                }
            }
        }

        return parent::beforeValidate();
    }

    public function validateEndTime($attribute)
    {
        if ($this->end_time && $this->start_time && $this->end_time < $this->start_time) {
            $this->addError($attribute, 'Окончание аренды не может быть раньше начала.');
        }
    }

    public function attributeLabels()
    {
        return [
            'id' => 'Номер аренды',
            'user_id' => 'Пользователь',
            'bike_id' => 'Электровелосипед',
            'start_time' => 'Начало аренды',
            'end_time' => 'Окончание аренды',
            'status_id' => 'Статус аренды',
        ];
    }

    public function getBike()
    {
        return $this->hasOne(Bike::className(), ['id' => 'bike_id']);
    }

    public function getStatus()
    {
        return $this->hasOne(RentalStatus::className(), ['id' => 'status_id']);
    }

    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }
}
