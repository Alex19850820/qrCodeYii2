<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%urls}}`.
 */
class m260218_141050_create_urls_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function up()
    {
        $this->createTable('urls', [
            'id' => $this->primaryKey(),
            'original_url' => $this->string(2048)->notNull(),
            'short_code' => $this->string(8)->notNull()->unique(),
            'qr_path' => $this->string(255),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'hits' => $this->integer()->defaultValue(0),
            'ip_log' => $this->text(),
        ]);

        $this->createTable('url_hits', [
            'id' => $this->primaryKey(),
            'url_id' => $this->integer()->notNull(),
            'ip' => $this->string(45)->notNull(),
            'hit_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey(
            'fk-url-hits-url_id',
            'url_hits',
            'url_id',
            'urls',
            'id',
            'CASCADE'
        );
    }

    public function down()
    {
        $this->dropTable('url_hits');
        $this->dropTable('urls');
    }

}
