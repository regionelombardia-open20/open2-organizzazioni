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
use open20\amos\organizzazioni\models\ProfiloSediTypes;

/**
 * Class m180829_102327_create_table_profilo_sedi
 */
class m180829_102327_create_table_profilo_sedi extends AmosMigrationTableCreation
{
    /**
     * @inheritdoc
     */
    protected function setTableName()
    {
        $this->tableName = '{{%profilo_sedi}}';
    }

    /**
     * @inheritdoc
     */
    protected function setTableFields()
    {
        $this->tableFields = [
            'id' => $this->primaryKey(),
            'name' => $this->string(100)->notNull()->comment('Name'),
            'description' => $this->text()->null()->defaultValue(null)->comment('Description'),
            'address' => $this->string(255)->null()->defaultValue(null)->comment('Address'),
            'is_main' => $this->boolean()->notNull()->defaultValue(0)->comment('Is Main'),
            'active' => $this->boolean()->notNull()->defaultValue(1)->comment('Active'),
            'website' => $this->string(255)->null()->defaultValue(null)->comment('Web Site'),
            'phone' => $this->string(50)->null()->defaultValue(null)->comment('Phone'),
            'fax' => $this->string(50)->null()->defaultValue(null)->comment('Fax'),
            'email' => $this->string(255)->null()->defaultValue(null)->comment('Email'),
            'pec' => $this->string(255)->null()->defaultValue(null)->comment('Pec'),
            'profilo_id' => $this->integer()->notNull()->comment('Profilo ID'),
            'profilo_sedi_type_id' => $this->integer()->notNull()->comment('Profilo Sedi Type ID')
        ];
    }

    /**
     * @inheritdoc
     */
    protected function beforeTableCreation()
    {
        parent::beforeTableCreation();
        $this->setAddCreatedUpdatedFields(true);
    }

    /**
     * @inheritdoc
     */
    protected function afterTableCreation()
    {
        $this->addCommentOnTable($this->tableName, 'Profilo Sedi');
    }

    /**
     * @inheritdoc
     */
    protected function addForeignKeys()
    {
        $this->addForeignKey('fk_profilo_sedi_profilo', $this->tableName, 'profilo_id', Profilo::tableName(), 'id');
        $this->addForeignKey('fk_profilo_sedi_profilo_sedi_types', $this->tableName, 'profilo_sedi_type_id', ProfiloSediTypes::tableName(), 'id');
    }
}
