<?php

/**
 * Aria S.p.A.
 * OPEN 2.0
 *
 * @package   open20\amos\organizzazioni\views\profilo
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
use open20\amos\admin\AmosAdmin;
use open20\amos\admin\models\UserProfile;
use open20\amos\attachments\components\AttachmentsInput;
use open20\amos\attachments\components\AttachmentsList;
use open20\amos\attachments\components\CropInput;
use open20\amos\core\forms\AccordionWidget;
use open20\amos\core\forms\ActiveForm;
use open20\amos\core\forms\CloseSaveButtonWidget;
use open20\amos\core\forms\editors\Select;
use open20\amos\core\forms\RequiredFieldsTipWidget;
use open20\amos\core\forms\TextEditorWidget;
use open20\amos\core\helpers\Html;
use open20\amos\core\icons\AmosIcons;
use open20\amos\cwh\widgets\DestinatariPlusTagWidget;
use open20\amos\organizzazioni\assets\OrganizzazioniAsset;
use open20\amos\organizzazioni\controllers\ProfiloController;
use open20\amos\organizzazioni\models\Profilo;
use open20\amos\organizzazioni\models\ProfiloEntiType;
use open20\amos\organizzazioni\models\ProfiloLegalForm;
use open20\amos\organizzazioni\models\ProfiloTypesPmi;
use open20\amos\organizzazioni\Module;
use open20\amos\organizzazioni\utility\OrganizzazioniUtility;
use open20\amos\organizzazioni\widgets\maps\PlaceWidget;
use open20\amos\tag\AmosTag;
use open20\amos\workflow\widgets\WorkflowTransitionButtonsWidget;
use open20\amos\workflow\widgets\WorkflowTransitionStateDescriptorWidget;
use kartik\alert\Alert;
use yii\helpers\ArrayHelper;
use yii\web\JsExpression;
use yii\web\View;

/**
 * @var \yii\web\View $this
 * @var \open20\amos\organizzazioni\models\Profilo $model
 * @var \open20\amos\core\forms\ActiveForm $form
 * @var \open20\amos\organizzazioni\models\ProfiloSediLegal $mainLegalHeadquarter
 * @var \open20\amos\organizzazioni\models\ProfiloSediOperative $mainOperativeHeadquarter
 * @var \open20\amos\cwh\AmosCwh $moduleCwh
 * @var array $scope
 */
$moduleL = Yii::$app->getModule('layout');
if (!empty($moduleL)) {
    OrganizzazioniAsset::register($this);
}

/** @var Module $organizzazioniModule */
$organizzazioniModule = Yii::$app->getModule(Module::getModuleName());
?>

<?php
$form = ActiveForm::begin([
            'options' => [
                'id' => 'are-service_' . ((isset($fid)) ? $fid : 0),
                'data-fid' => (isset($fid)) ? $fid : 0,
                'data-field' => ((isset($dataField)) ? $dataField : ''),
                'data-entity' => ((isset($dataEntity)) ? $dataEntity : ''),
                'class' => ((isset($class)) ? $class : ''),
                'enctype' => 'multipart/form-data' // important
            ]
        ]);
?>

<div class="area-profilo-form">
    <div class="row">

        <div class="col-xs-12">
            <?= Html::tag('h2', Module::t('amosorganizzazioni', 'Servizio'), ['class' => 'subtitle-form']) ?>
        </div>

        <div class="col-xs-12">
            <?=
            $form->field($model, 'logo')->widget(CropInput::classname(), [
                'jcropOptions' => ['aspectRatio' => '1.7']
            ])->label(Module::t('amosorganizzazioni', 'Logo del servizio'))->hint(Module::t('amosorganizzazioni', 'Logo del servizio'))
            ?>
        </div>

        <div class="col-xs-12">
            <?= $form->field($model, 'titolo')->textInput(['maxlength' => true, 'placeholder' => Module::t('amosorganizzazioni', '#name_field_placeholder')])->hint(Module::t('amosorganizzazioni', '#name_field_hint')) ?>
        </div>
        <div class="col-xs-12">
            <?= $form->field($model, 'abstract')->textArea(['rows' => 4])->hint(Module::t('amosorganizzazioni', 'Abstract')) ?>
        </div>
        <div class="col-xs-12">
            <?= $form->field($model, 'focal_point')->textInput(['maxlength' => true, 'placeholder' => 'Focal point']) ?>
        </div>
        <div class="col-xs-12">
            <?= $form->field($model, 'url')->textInput() ?>
        </div>

        <div class="col-xs-12">
            <?= $form->field($model, 'profilo_id', ['options' => ['style' => 'display:none;']])->textInput()->label(false) ?>
        </div>


    </div>
    <div class="row">

        <div class="col-xs-12 ">
            <?=
                    $form->field($model, 'attachments')->widget(AttachmentsInput::classname(), [
                        'options' => [// Options of the Kartik's FileInput widget
                            'multiple' => true, // If you want to allow multiple upload, default to false
                        ],
                        'pluginOptions' => [// Plugin options of the Kartik's FileInput widget
                            'maxFileCount' => 100, // Client max files
                            'showPreview' => true,
                            'showRemove' => true,
                            'allowedFileExtensions' => \open20\amos\attachments\FileModule::instance()->whiteListExtensions,
                        ],
                        'enableDragAndDrop' => true,
                    ])->label(Module::t('amosorganizzazioni', 'Allegati'))
                    ->hint(Module::t('amosorganizzazioni', 'Tieni premuto il tasto "MAIUSCOLO" mentre selezioni i file, per caricarne più di uno alla volta.</br> Le estensioni accettate sono: {whiteListFilesExtensions}', ['whiteListFilesExtensions' => implode(',', \open20\amos\attachments\FileModule::instance()->whiteListExtensions)]))
            ?>

            <?=
            AttachmentsList::widget([
                'model' => $model,
                'attribute' => 'attachments',
                'enableSort' => false,
                'requireModalMoveFile' => false
            ])
            ?>
        </div>
    </div>
    <div class="col-xs-12"><?= RequiredFieldsTipWidget::widget() ?></div>

    <div class="col-xs-12"><?= CloseSaveButtonWidget::widget(['model' => $model]); ?></div>

</div>
<?php ActiveForm::end(); ?>