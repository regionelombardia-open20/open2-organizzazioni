<?php

/**
 * Aria S.p.A.
 * OPEN 2.0
 *
 * @package   open20\amos\organizzazioni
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

use yii\db\Migration;
use yii\db\Schema;

class m171213_081930_remove_fileds_profilo extends Migration
{

    const TABLE_PROFILO = '{{%profilo}}';

    public function safeUp()
    {
        $table = \Yii::$app->db->schema->getTableSchema(self::TABLE_PROFILO);
        if(isset($table->columns['logo'])) {
            $this->dropColumn(self::TABLE_PROFILO, 'logo');
        }
        if(isset($table->columns['allegati'])) {
            $this->dropColumn(self::TABLE_PROFILO, 'allegati');
        }
        if(isset($table->columns['ambiti_tecnologici_su_cui_siet'])) {
            $this->dropColumn(self::TABLE_PROFILO, 'ambiti_tecnologici_su_cui_siet');
        }
        if(isset($table->columns['principali_ambiti_di_attivita_organizzazione'])) {
            $this->dropColumn(self::TABLE_PROFILO, 'principali_ambiti_di_attivita_organizzazione');
        }

        return true;
    }

    public function safeDown()
    {
        $table = \Yii::$app->db->schema->getTableSchema(self::TABLE_PROFILO);
        if(!isset($table->columns['logo'])) {
            $this->addColumn(self::TABLE_PROFILO, 'logo',Schema::TYPE_STRING . "(255) NULL COMMENT 'Logo'");
        }
        if(!isset($table->columns['allegati'])) {
            $this->addColumn(self::TABLE_PROFILO, 'allegati',Schema::TYPE_STRING . "(255) NULL COMMENT 'Allegati'");
        }
        if(!isset($table->columns['ambiti_tecnologici_su_cui_siet'])) {
            $this->addColumn(self::TABLE_PROFILO, 'ambiti_tecnologici_su_cui_siet',Schema::TYPE_STRING . "(255) NULL COMMENT 'Ambiti tecnologici su cui siete interessati a'");
        }
        if(!isset($table->columns['principali_ambiti_di_attivita_organizzazione'])) {
            $this->addColumn(self::TABLE_PROFILO, 'principali_ambiti_di_attivita_organizzazione',Schema::TYPE_STRING . "(255) NULL COMMENT 'Principali ambiti di attività in cui opera la'");
        }

        return true;
    }


}
