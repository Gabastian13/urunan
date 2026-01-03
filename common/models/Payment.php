<?php
namespace common\models;

use Yii;
use yii\db\ActiveRecord;

class Payment extends ActiveRecord
{
    public static function tableName() { return '{{%payment}}'; }

    public function rules()
    {
        return [
            [['user_id', 'month', 'year', 'amount'], 'required'],
            [['user_id', 'month', 'year'], 'integer'],
            [['amount'], 'number'],
            [['status'], 'string'],
            [['proof_file'], 'string', 'max' => 255],
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}

