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

use open20\amos\organizzazioni\models\Profilo;
use open20\amos\organizzazioni\models\ProfiloEntiType;
use yii\db\Migration;

/**
 * Class m181011_131256_add_profilo_table_fields_istat_code_profilo_enti_type_id
 */
class m181011_131256_add_profilo_table_fields_istat_code_profilo_enti_type_id extends Migration
{
    private $tableName;

    /**
     * @inheritdoc
     */
    public function init()
    {
        parent::init();

        $this->tableName = Profilo::tableName();
    }

    /**
     * @inheritdoc
     */
    public function safeUp()
    {
        $this->addColumn($this->tableName, 'istat_code', $this->string(10)->null()->defaultValue(null)->after('codice_fiscale')->comment('Istat Code'));
        $this->addColumn($this->tableName, 'profilo_enti_type_id', $this->integer()->notNull()->defaultValue(ProfiloEntiType::TYPE_OTHER_ENTITY)->after('parent_id')->comment('Profilo Enti Type Id'));
        return true;
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->dropColumn($this->tableName, 'istat_code');
        $this->dropColumn($this->tableName, 'profilo_enti_type_id');
        return true;
    }
}
