<?php
namespace console\migrations;

use yii\db\Migration;
use Yii;

class m250000_000003_seed_demo extends Migration
{
    public function safeUp()
    {
        $now = time();
        $this->insert('{{%user}}', [
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password_hash' => Yii::$app->security->generatePasswordHash('adminpass'),
            'role' => 'admin',
            'house_number' => 'A1',
            'auth_key' => Yii::$app->security->generateRandomString(),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->insert('{{%user}}', [
            'name' => 'Resident One',
            'email' => 'user1@example.com',
            'password_hash' => Yii::$app->security->generatePasswordHash('userpass'),
            'role' => 'resident',
            'house_number' => 'B2',
            'auth_key' => Yii::$app->security->generateRandomString(),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Example payment for Resident One (paid)
        $this->insert('{{%payment}}', [
            'user_id' => 2,
            'month' => 1,
            'year' => 2025,
            'amount' => 50000.00,
            'status' => 'approved',
            'payment_date' => $now,
            'proof_file' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function safeDown()
    {
        $this->delete('{{%payment}}', ['user_id' => 2]);
        $this->delete('{{%user}}', ['email' => ['admin@example.com', 'user1@example.com']]);
    }
}

