<?php

/**
 * Aria S.p.A.
 * OPEN 2.0
 *
 * @package   open20\amos\organizzazioni\models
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

namespace open20\amos\organizzazioni\models;

use open20\amos\organizzazioni\Module;

/**
 * Class ProfiloEntiType
 * This is the model class for table "profilo_enti_type".
 *
 * @property \open20\amos\organizzazioni\models\Profilo[] $profili
 *
 * @package open20\amos\organizzazioni\models
 */
class ProfiloEntiType extends \open20\amos\organizzazioni\models\base\ProfiloEntiType
{
    /**
     * 
     */
    const TYPE_MUNICIPALITY = 1;
    const TYPE_OTHER_ENTITY = 2;

    /**
     * @inheritdoc
     */
    public function representingColumn()
    {
        return [
            'name'
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMunicipalities()
    {
        $model = Module::instance()->createModel('ProfiloEntiType');
        return $this->getProfili()->andWhere([$model::tableName() . '.id' => ProfiloEntiType::TYPE_MUNICIPALITY]);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOtherEntities()
    {
        $model = Module::instance()->createModel('ProfiloEntiType');
        return $this->getProfili()->andWhere([$model::tableName() . '.id' => ProfiloEntiType::TYPE_OTHER_ENTITY]);
    }
}
