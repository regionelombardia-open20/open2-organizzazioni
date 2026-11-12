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

use yii\db\ActiveQuery;

/**
 * Class ProfiloTypesPmi
 * This is the model class for table "organizations_types_pmi".
 * @package open20\amos\organizzazioni\models
 */
class ProfiloTypesPmi extends \open20\amos\organizzazioni\models\base\ProfiloTypesPmi
{
    const TYPE_CAT_GENERIC = 0;
    const TYPE_CAT_ENTE_AZIENDA_PUBBLICA = 1;
    const TYPE_CAT_PRIVATO = 3;
    const TYPE_CAT_ALTRO_ENTE = 2;
    const TYPE_CAT_GENERIC_PUBBLICO = 4;
    
    /**
     * This method returns an array with that map the code with the corresponding name.
     * @return array
     * @throws \yii\base\InvalidConfigException
     */
    public static function getCodeNameMapValues()
    {
        /** @var ActiveQuery $query */
        $query = self::find();
        $query->select(['name']);
        $query->indexBy('code');
        $values = $query->column();
        return $values;
    }
    
    /**
     * This method returns an array with that map the code with the corresponding id.
     * @return array
     * @throws \yii\base\InvalidConfigException
     */
    public static function getCodeIdMapValues()
    {
        /** @var ActiveQuery $query */
        $query = self::find();
        $query->select(['id']);
        $query->indexBy('code');
        $values = $query->column();
        return $values;
    }
}
