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

use open20\amos\organizzazioni\models\ProfiloUserMm;
use yii\db\Migration;

/**
 * Class m200908_154901_alter_profilo_user_mm_collation
 */
class m200908_154901_alter_profilo_user_mm_collation extends Migration
{
    /**
     * @inheritdoc
     */
    public function safeUp()
    {
        $this->db->createCommand('SET FOREIGN_KEY_CHECKS=0;')->execute();
        
        $this->db->createCommand("ALTER TABLE `" . ProfiloUserMm::tableName() . "` CONVERT TO CHARACTER SET utf8 COLLATE utf8_unicode_ci")->execute();
        $this->db->createCommand("ALTER TABLE `" . ProfiloUserMm::tableName() . "` MODIFY `status` VARCHAR(255) COLLATE utf8_unicode_ci")->execute();
        $this->db->createCommand("ALTER TABLE `" . ProfiloUserMm::tableName() . "` MODIFY `role` VARCHAR(255) COLLATE utf8_unicode_ci")->execute();
        
        $this->db->createCommand('SET FOREIGN_KEY_CHECKS=1;')->execute();
    }
    
    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        echo "m200908_154901_alter_profilo_user_mm_collation cannot be reverted.\n";
        return false;
    }
}
