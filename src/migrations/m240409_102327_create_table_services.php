<?php

/**
 * Aria S.p.A.
 * OPEN 2.0
 *
 *
 * @package    open20\amos\organizzazioni\migrations
 * @category   CategoryName
 */
use open20\amos\core\migration\AmosMigrationTableCreation;
use open20\amos\organizzazioni\models\Profilo;

/**
 * Class m240409_102327_create_table_services
 */
class m240409_102327_create_table_services extends AmosMigrationTableCreation {

    /** 
     * @inheritdoc
     */
    protected function setTableName() {
        $this->tableName = '{{%profilo_services}}';
    }
 
    /** 
     * @inheritdoc
     */
    protected function setTableFields() {
        $this->tableFields = [
            'id' => $this->primaryKey(),
            'titolo' => $this->string(255)->notNull()->comment('Titolo'),
            'abstract' => $this->text()->null()->defaultValue(null)->comment('Abstract'),
            'focal_point' => $this->string(255)->null()->defaultValue(null)->comment('Focal point'),
            'url' => $this->text()->null()->comment('Pagina redazionale'),
            'profilo_id' => $this->integer()->notNull()->comment('Organizzazione'),
        ];
    }

    /**
     * @inheritdoc
     */
    protected function beforeTableCreation() {
        parent::beforeTableCreation();
        $this->setAddCreatedUpdatedFields(true);
    }

    /**
     * @inheritdoc
     */
    protected function afterTableCreation() {
        $this->addCommentOnTable($this->tableName, 'Servizi Organizzazione');
    }

    /**
     * @inheritdoc
     */
    protected function addForeignKeys() {
        $this->addForeignKey('fk_profilo_services_profilo', $this->tableName, 'profilo_id', Profilo::tableName(), 'id');
    }
}
