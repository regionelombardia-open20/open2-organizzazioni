<?php

/**
 * Aria S.p.A.
 * OPEN 2.0
 *
 * @package   open20\amos\organizzazioni\models\base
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

namespace open20\amos\organizzazioni\models\base;

use open20\amos\core\record\Record;
use open20\amos\organizzazioni\Module;
use Yii;

/**
 * Class ProfiloEntiType
 *
 * This is the base-model class for table "profilo_enti_type".
 *
 * @property integer $id
 * @property integer $priority
 * @property string $name
 *
 * @property \open20\amos\organizzazioni\models\Profilo[] $profili
 *
 * @package open20\amos\organizzazioni\models\base
 */
abstract class ProfiloEntiType extends Record
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'profilo_enti_type';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name'], 'required'],
            [['priority'], 'integer'],
            [['name'], 'string', 'max' => 100]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('amosorganizzazioni', 'ID'),
            'name' => Yii::t('amosorganizzazioni', 'Name'),
            'priority' => Yii::t('amosorganizzazioni', 'Priority'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProfili()
    {
        return $this->hasMany(Module::instance()->model('Profilo'), ['profilo_enti_type_id' => 'id']);
    }
}
