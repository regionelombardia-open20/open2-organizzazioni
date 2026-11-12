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

use open20\amos\organizzazioni\models\ProfiloSedi;
use yii\db\Migration;

/**
 * Class m190322_154720_alter_table_profilo_sedi_add_fields_address_old_style
 */
class m190322_154720_alter_table_profilo_sedi_add_fields_address_old_style extends Migration
{
    private $tableName;

    /**
     * @inheritdoc
     */
    public function init()
    {
        parent::init();

        $this->tableName = ProfiloSedi::tableName();
    }

    /**
     * @inheritdoc
     */
    public function safeUp()
    {
        $this->addColumn($this->tableName, 'address_text', $this->string(255)->defaultValue(null)->after('pec'));
        $this->addColumn($this->tableName, 'cap_text', $this->string(10)->defaultValue(null)->after('address_text'));
        $this->addColumn($this->tableName, 'country_id', $this->integer()->null()->defaultValue(null)->after('profilo_sedi_type_id'));
        $this->addColumn($this->tableName, 'province_id', $this->integer()->null()->defaultValue(null)->after('country_id'));
        $this->addColumn($this->tableName, 'city_id', $this->integer()->null()->defaultValue(null)->after('province_id'));
        return true;
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->dropColumn($this->tableName, 'address_text');
        $this->dropColumn($this->tableName, 'cap_text');
        $this->dropColumn($this->tableName, 'country_id');
        $this->dropColumn($this->tableName, 'province_id');
        $this->dropColumn($this->tableName, 'city_id');
        return true;
    }
}
