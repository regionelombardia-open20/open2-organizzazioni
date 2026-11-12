<?php

/**
 * Aria S.p.A.
 * OPEN 2.0
 *
 * @package   open20\amos\organizzazioni\migrations
 * @author    Aria S.p.A. <protocollo@pec.ariaspa.it>
 * @license   GNU General Public License v3.0 <https://www.gnu.org/licenses/gpl-3.0.html>
 * @link      https://www.ariaspa.it/
 *
 * This file is part of OPEN 2.0.
 *
 * OPEN 2.0 is free software: you can redistribute it and/or modify it
 * under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * OPEN 2.0 is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with OPEN 2.0. If not, see <https://www.gnu.org/licenses/>.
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
