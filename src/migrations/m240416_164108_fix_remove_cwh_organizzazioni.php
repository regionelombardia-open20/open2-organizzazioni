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
 * Class m240416_164108_fix_remove_cwh_organizzazioni
 */
class m240416_164108_fix_remove_cwh_organizzazioni extends Migration
{
    private $tablename = 'cwh_config';
    
    /**
     * @inheritdoc
     */
    public function safeUp()
    {
        
        try {
            $this->delete ($this->tablename, ['tablename' => "profilo"]);
        } catch (\Exception $e) {
            MigrationCommon::printConsoleMessage("Errore durante l'aggiornamento della configurazione CWH per amos-organizzazioni");
            MigrationCommon::printConsoleMessage($e->getMessage());
            return false;
        }
        
        return true;
    }
    
    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        echo "m240416_164108_fix_remove_cwh_organizzazioni cannot be reverted.\n";
        return false;
    }
}