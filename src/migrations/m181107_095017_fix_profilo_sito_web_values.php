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
use open20\amos\organizzazioni\models\Profilo;
use open20\amos\organizzazioni\models\ProfiloSedi;
use open20\amos\organizzazioni\Module;
use yii\db\Migration;

/**
 * Class m181107_095017_fix_profilo_sito_web_values
 */
class m181107_095017_fix_profilo_sito_web_values extends Migration
{
    /**
     * @inheritdoc
     */
    public function safeUp()
    {
        $organizations = $this->findOrganizations();
        $ok = $this->fixOrganizationswebsiteToSitoWeb($organizations);
        if ($ok) {
            try {
                $this->dropColumn(ProfiloSedi::tableName(), 'website');
            } catch (\Exception $exception) {
                MigrationCommon::printConsoleMessage("Errore eliminazione colonna 'website' da ProfiloSedi");
                $ok = false;
            }
        }
        return $ok;
    }

    /**
     * @return Profilo[]
     * @throws \yii\base\InvalidConfigException
     */
    private function findOrganizations()
    {
        /** @var Profilo $profiloModel */
        $profiloModel = Module::instance()->createModel('Profilo');
        $query = $profiloModel::find();
        $organizations = $query->all();
        return $organizations;
    }

    /**
     * @param Profilo[] $organizations
     * @return bool
     */
    private function fixOrganizationswebsiteToSitoWeb($organizations)
    {
        foreach ($organizations as $organization) {
            $operativeHeadQuarter = $organization->operativeHeadquarter;
            $organization->sito_web = (!empty($operativeHeadQuarter) ? $operativeHeadQuarter->website : '');
            $ok = $organization->save(false);
            if (!$ok) {
                MigrationCommon::printConsoleMessage("Errore copia 'website' della sede operativa su 'sito_web' dell'organizzazione. ID organizzazione: " . $organization->id);
                return false;
            }
        }
        return true;
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        echo "m181107_095017_fix_profilo_sito_web_values cannot be reverted.\n";

        return false;
    }
}