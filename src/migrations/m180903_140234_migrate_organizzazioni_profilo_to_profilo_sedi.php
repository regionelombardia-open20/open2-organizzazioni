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
use open20\amos\organizzazioni\models\ProfiloSediLegal;
use open20\amos\organizzazioni\models\ProfiloSediOperative;
use open20\amos\organizzazioni\Module;
use yii\db\ActiveQuery;
use yii\db\Migration;

/**
 * Class m180903_140234_migrate_organizzazioni_profilo_to_profilo_sedi
 */
class m180903_140234_migrate_organizzazioni_profilo_to_profilo_sedi extends Migration
{
    /**
     * @inheritdoc
     */
    public function safeUp()
    {
        $allOk = true;
        $organizations = $this->findAllOrganizations();

        foreach ($organizations as $organization) {

            $mainOperativeHeadquarter = $organization->operativeHeadquarter;
            $ok = true;
            if (is_null($mainOperativeHeadquarter)) {
                $mainOperativeHeadquarter = new ProfiloSediOperative();
                $mainOperativeHeadquarter->is_main = 1;
                $mainOperativeHeadquarter->profilo_id = $organization->id;
                $mainOperativeHeadquarter->address = $organization->indirizzo;
                $mainOperativeHeadquarter->name = $organization->name;
                $mainOperativeHeadquarter->website = $organization->sito_web;
                $mainOperativeHeadquarter->phone = $organization->telefono;
                $mainOperativeHeadquarter->fax = $organization->fax;
                $mainOperativeHeadquarter->email = $organization->email;
                $mainOperativeHeadquarter->pec = $organization->pec;
                $ok = $mainOperativeHeadquarter->save();
                if (!$ok) {
                    MigrationCommon::printCheckStructureError($mainOperativeHeadquarter->attributes, 'Errore durante il salvataggio della sede operativa principale');
                    $allOk = false;
                    continue;
                }
            }

            if ($ok) {
                $mainLegalHeadquarter = $organization->legalHeadquarter;
                if (is_null($mainLegalHeadquarter)) {
                    $mainLegalHeadquarter = new ProfiloSediLegal();
                    $mainLegalHeadquarter->is_main = 1;
                    $mainLegalHeadquarter->profilo_id = $organization->id;
                    $mainLegalHeadquarter->name = $organization->name;
                    $mainLegalHeadquarter->website = $organization->sito_web;
                    if ($organization->la_sede_legale_e_la_stessa_del) {
                        $mainLegalHeadquarter->address = $organization->indirizzo;
                        $mainLegalHeadquarter->phone = $organization->telefono;
                        $mainLegalHeadquarter->fax = $organization->fax;
                        $mainLegalHeadquarter->email = $organization->email;
                        $mainLegalHeadquarter->pec = $organization->pec;
                    } else {
                        $mainLegalHeadquarter->address = $organization->sede_legale_indirizzo;
                        $mainLegalHeadquarter->phone = $organization->sede_legale_telefono;
                        $mainLegalHeadquarter->fax = $organization->sede_legale_fax;
                        $mainLegalHeadquarter->email = $organization->sede_legale_email;
                        $mainLegalHeadquarter->pec = $organization->sede_legale_pec;
                    }
                    $ok = $mainLegalHeadquarter->save();
                    if (!$ok) {
                        MigrationCommon::printCheckStructureError($mainLegalHeadquarter->attributes, 'Errore durante il salvataggio della sede legale principale');
                        $allOk = false;
                        continue;
                    }
                }
            }
        }

        if ($allOk) {
            MigrationCommon::printConsoleMessage("Migrazione sedi principali avvenuta con successo");
        }

        return $allOk;
    }

    /**
     * @return Profilo[]
     */
    private function findAllOrganizations()
    {
        /** @var ActiveQuery $query */
        $query = Profilo::find();
        $organizations = $query->all();
        return $organizations;
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        echo "m180903_140234_migrate_organizzazioni_profilo_to_profilo_sedi cannot be reverted.\n";

        return false;
    }
}
