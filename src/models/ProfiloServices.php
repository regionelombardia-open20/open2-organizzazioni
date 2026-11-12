<?php
/**
 * Aria S.p.A.
 * OPEN 2.0
 *
 * @package   open20\amos-organizzazioni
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

use Yii;
use yii\helpers\ArrayHelper;
use open20\amos\attachments\behaviors\FileBehavior;

/**
 * This is the model class for table "profilo_services".
 */
class ProfiloServices extends \open20\amos\organizzazioni\models\base\ProfiloServices {

     /**
     * @inheritdoc
     */
    public function behaviors()
    {
        $behaviors = [
            'fileBehavior' => [
                'class' => FileBehavior::class
            ],
        ];      

        return ArrayHelper::merge(parent::behaviors(), $behaviors);
    }
    
    public function representingColumn() {
        return [
//inserire il campo o i campi rappresentativi del modulo
        ];
    }

    public function attributeHints() {
        return [
        ];
    }

    /**
     * Returns the text hint for the specified attribute.
     * @param string $attribute the attribute name
     * @return string the attribute hint
     */
    public function getAttributeHint($attribute) {
        $hints = $this->attributeHints();
        return isset($hints[$attribute]) ? $hints[$attribute] : null;
    }

    public function rules() {
        return ArrayHelper::merge(parent::rules(), [
            [['attachments'], 'file', 'extensions' => \open20\amos\attachments\FileModule::instance()->whiteListExtensions],
            [['logo'], 'file', 'extensions' => ['jpg', 'jpeg', 'webp', 'png']],
        ]);
    }

    public function attributeLabels() {
        return
                ArrayHelper::merge(
                        parent::attributeLabels(),
                        [
        ]);
    }

    public function getEditFields() {
        $labels = $this->attributeLabels();

        return [
            [
                'slug' => 'titolo',
                'label' => $labels['titolo'],
                'type' => 'string'
            ],
            [
                'slug' => 'abstract',
                'label' => $labels['abstract'],
                'type' => 'text'
            ],
            [
                'slug' => 'focal_point',
                'label' => $labels['focal_point'],
                'type' => 'string'
            ],
            [
                'slug' => 'url',
                'label' => $labels['url'],
                'type' => 'text'
            ],
            [
                'slug' => 'profilo_id',
                'label' => $labels['profilo_id'],
                'type' => 'integer'
            ],
        ];
    }

    /**
     * @return string marker path
     */
    public function getIconMarker() {
        return null; //TODO
    }

    /**
     * If events are more than one, set 'array' => true in the calendarView in the index.
     * @return array events
     */
    public function getEvents() {
        return NULL; //TODO
    }

    /**
     * @return url event (calendar of activities)
     */
    public function getUrlEvent() {
        return NULL; //TODO e.g. Yii::$app->urlManager->createUrl([]);
    }

    /**
     * @return color event 
     */
    public function getColorEvent() {
        return NULL; //TODO
    }

    /**
     * @return title event
     */
    public function getTitleEvent() {
        return NULL; //TODO
    }
}
