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

use open20\amos\core\migration\libs\common\MigrationCommon;
use yii\db\Migration;

/**
 * Class m171214_100337_add_cwh_organizzazioni
 */
class m171214_100337_add_cwh_organizzazioni extends Migration
{
    private $tablename = 'cwh_config';

    /**
     * @inheritdoc
     */
    public function safeUp()
    {
        $tableSchema = $this->db->schema->getTableSchema($this->tablename);
        $rawSqlColumn = $tableSchema->getColumn('raw_sql');
        if (!is_null($rawSqlColumn)) {
            MigrationCommon::printConsoleMessage('La colonna raw_sql esiste nella tabella ' . $this->tablename . '. Aggiungo il valore.');
            try {
                $this->insert($this->tablename,
                    [
                        'id' => 7,
                        'classname' => open20\amos\organizzazioni\models\Profilo::className(),
                        'tablename' => 'profilo',
                        'raw_sql' => "select concat('profilo-',`profilo`.`id`) AS `id`, 7 AS `cwh_config_id`, `profilo`.`id` AS `record_id`, 'open20\\amos\organizzazioni\\models\\Profilo' AS `classname`, 1 AS `visibility`, `profilo`.`created_at` AS `created_at`, `profilo`.`updated_at` AS `updated_at`, `profilo`.`deleted_at` AS `deleted_at`, `profilo`.`created_by` AS `created_by`, `profilo`.`updated_by` AS `updated_by`, `profilo`.`deleted_by` AS `deleted_by` from `profilo`"
                    ]);
            } catch (\Exception $e) {
                MigrationCommon::printConsoleMessage("Errore durante l'aggiunta della configurazione CWH per amos-organizzazioni");
                MigrationCommon::printConsoleMessage($e->getMessage());
                return false;
            }
        } else {
            MigrationCommon::printConsoleMessage('La colonna raw_sql non esiste nella tabella ' . $this->tablename . '. Nulla da aggiungere.');
        }
        return true;
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        return true;
    }
}
