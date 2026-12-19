<?php

use yii\db\Migration;

/**
 * Creates the EcoRide bicycle rental database structure.
 *
 * Run:
 * php yii migrate
 */
class m261211_083000_create_velorent_tables extends Migration
{
    public function safeUp()
    {
        // Reference tables are created first so foreign keys can be added safely.
        $this->createTable('{{%bike_type}}', [
            'id' => $this->primaryKey(),
            'type' => $this->string(255)->notNull(),
            'description' => $this->text(),
        ]);

        $this->createTable('{{%bike_status}}', [
            'id' => $this->primaryKey(),
            'status' => $this->string(255)->notNull(),
        ]);

        $this->createTable('{{%rental_status}}', [
            'id' => $this->primaryKey(),
            'status' => $this->string(255)->notNull(),
        ]);

        $this->createTable('{{%role}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(255)->notNull(),
        ]);

        // Main tables.
        $this->createTable('{{%user}}', [
            'id' => $this->primaryKey(),
            'email' => $this->string(255)->notNull()->unique(),
            'password_hash' => $this->string(255)->notNull(),
            'phone' => $this->string(20),
            'role_id' => $this->integer()->notNull(),
        ]);

        $this->createTable('{{%bike}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(255)->notNull(),
            'type_id' => $this->integer()->notNull(),
            'status_id' => $this->integer()->notNull(),
            'image' => $this->string(255),
        ]);

        $this->createTable('{{%rental}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'bike_id' => $this->integer()->notNull(),
            'start_time' => $this->dateTime()->notNull(),
            'end_time' => $this->dateTime(),
            'status_id' => $this->integer()->notNull(),
        ]);

        // Explicit indexes for all foreign-key columns.
        $this->createIndex('idx-user-role_id', '{{%user}}', 'role_id');
        $this->createIndex('idx-bike-type_id', '{{%bike}}', 'type_id');
        $this->createIndex('idx-bike-status_id', '{{%bike}}', 'status_id');
        $this->createIndex('idx-rental-user_id', '{{%rental}}', 'user_id');
        $this->createIndex('idx-rental-bike_id', '{{%rental}}', 'bike_id');
        $this->createIndex('idx-rental-status_id', '{{%rental}}', 'status_id');

        // Foreign keys. RESTRICT protects rental history from accidental deletion.
        $this->addForeignKey(
            'fk-user-role_id',
            '{{%user}}',
            'role_id',
            '{{%role}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-bike-type_id',
            '{{%bike}}',
            'type_id',
            '{{%bike_type}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-bike-status_id',
            '{{%bike}}',
            'status_id',
            '{{%bike_status}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-rental-user_id',
            '{{%rental}}',
            'user_id',
            '{{%user}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-rental-bike_id',
            '{{%rental}}',
            'bike_id',
            '{{%bike}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-rental-status_id',
            '{{%rental}}',
            'status_id',
            '{{%rental_status}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        // Initial dictionary values. They are inserted only when this migration runs.
        $this->batchInsert('{{%role}}', ['name'], [
            ['Клиент'],
            ['Администратор'],
        ]);

        $this->batchInsert('{{%bike_type}}', ['type', 'description'], [
            ['Городской', 'Электровелосипед для поездок по городу.'],
            ['Горный', 'Электровелосипед для пересечённой местности.'],
        ]);

        $this->batchInsert('{{%bike_status}}', ['status'], [
            ['Доступен'],
            ['В аренде'],
            ['На обслуживании'],
        ]);

        $this->batchInsert('{{%rental_status}}', ['status'], [
            ['Активна'],
            ['Завершена'],
            ['Отменена'],
        ]);
    }

    public function safeDown()
    {
        // Drop dependent tables first, then their reference tables.
        $this->dropTable('{{%rental}}');
        $this->dropTable('{{%bike}}');
        $this->dropTable('{{%user}}');
        $this->dropTable('{{%rental_status}}');
        $this->dropTable('{{%bike_status}}');
        $this->dropTable('{{%bike_type}}');
        $this->dropTable('{{%role}}');
    }
}
