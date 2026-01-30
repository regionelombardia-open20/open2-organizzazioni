<?php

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
