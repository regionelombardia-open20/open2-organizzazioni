<?php

namespace open20\amos\organizzazioni\models\base;

use Yii;

/**
 * This is the base-model class for table "profilo_services".
 *
 * @property integer $id
 * @property string $titolo
 * @property string $abstract
 * @property string $focal_point
 * @property string $url
 * @property integer $profilo_id
 * @property string $created_at
 * @property string $updated_at
 * @property string $deleted_at
 * @property integer $created_by
 * @property integer $updated_by
 * @property integer $deleted_by
 *
 * @property \open20\amos\organizzazioni\models\Profilo $profilo
 */
class ProfiloServices extends \open20\amos\core\record\Record {

    public $isSearch = false;

    /**
     * @inheritdoc
     */
    public static function tableName() {
        return 'profilo_services';
    }

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['titolo', 'profilo_id'], 'required'],
            [['abstract', 'url'], 'string'],
            [['url'], 'url'],
            [['profilo_id', 'created_by', 'updated_by', 'deleted_by'], 'integer'],
            [['created_at', 'updated_at', 'deleted_at'], 'safe'],
            [['titolo', 'focal_point'], 'string', 'max' => 255],
            [['profilo_id'], 'exist', 'skipOnError' => true, 'targetClass' => \open20\amos\organizzazioni\models\Profilo::className(), 'targetAttribute' => ['profilo_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels() {
        return [
            'id' => Yii::t('amosorganizzazioni', 'ID'),
            'titolo' => Yii::t('amosorganizzazioni', 'Titolo'),
            'abstract' => Yii::t('amosorganizzazioni', 'Abstract'),
            'focal_point' => Yii::t('amosorganizzazioni', 'Focal point'),
            'url' => Yii::t('amosorganizzazioni', 'Pagina redazionale'),
            'profilo_id' => Yii::t('amosorganizzazioni', 'Organizzazione'),
            'created_at' => Yii::t('amosorganizzazioni', 'Created at'),
            'updated_at' => Yii::t('amosorganizzazioni', 'Updated at'),
            'deleted_at' => Yii::t('amosorganizzazioni', 'Deleted at'),
            'created_by' => Yii::t('amosorganizzazioni', 'Created by'),
            'updated_by' => Yii::t('amosorganizzazioni', 'Updated by'),
            'deleted_by' => Yii::t('amosorganizzazioni', 'Deleted by'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProfilo() {
        return $this->hasOne(\open20\amos\organizzazioni\models\Profilo::className(), ['id' => 'profilo_id']);
    }
}
