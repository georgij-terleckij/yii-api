<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%book}}`.
 */
class m251203_183131_create_book_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%book}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string(255)->notNull(),
            'author' => $this->string(255)->notNull(),
            'isbn' => $this->string(20)->null()->unique(),
            'published_year' => $this->integer()->null(),
            'description' => $this->text()->null(),
            'created_by' => $this->integer()->notNull(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex('idx-book-created_by', '{{%book}}', 'created_by');
        $this->createIndex('idx-book-isbn', '{{%book}}', 'isbn');

        /*
         * не работает в SQLite
        $this->addForeignKey(
            'fk-book-created_by',
            '{{%book}}',
            'created_by',
            '{{%user}}',
            'id',
            'CASCADE'
        );
        */
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-book-created_by', '{{%book}}');
        $this->dropTable('{{%book}}');
    }
}
