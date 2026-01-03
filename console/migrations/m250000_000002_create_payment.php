<?php
namespace console\migrations;

use yii\db\Migration;

class m250000_000002_create_payment extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%payment}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'month' => $this->integer(2)->notNull(),
            'year' => $this->integer(4)->notNull(),
            'amount' => $this->decimal(10,2)->notNull()->defaultValue(0),
            'status' => $this->string(20)->notNull()->defaultValue('pending'),
            'payment_date' => $this->integer()->null(),
            'proof_file' => $this->string(255)->null(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey('fk-payment-user', '{{%payment}}', 'user_id', '{{%user}}', 'id', 'CASCADE', 'CASCADE');
        $this->createIndex('idx-payment-user-month-year', '{{%payment}}', ['user_id', 'month', 'year'], true);
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-payment-user', '{{%payment}}');
        $this->dropTable('{{%payment}}');
    }
}

