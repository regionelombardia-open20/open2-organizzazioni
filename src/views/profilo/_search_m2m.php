<?php

/**
 * Aria S.p.A.
 * OPEN 2.0
 *
 *
 * @package    open20\amos\organizzazioni\views\profilo
 * @category   CategoryName
 */

use open20\amos\core\helpers\Html;
use open20\amos\organizzazioni\Module;
use open20\amos\tag\AmosTag;
use open20\amos\tag\widgets\TagWidget;
use open20\amos\tag\utility\TagUtility;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;

/**
 * @var yii\web\View $this
 * @var open20\amos\organizzazioni\models\search\ProfiloSearch $model
 * @var yii\widgets\ActiveForm $form
 */

/** @var AmosTag $moduleTag */
$moduleTag = Yii::$app->getModule('tag');


$enableAutoOpenSearchPanel = Yii::$app->request->post('enableSearch',0);

?>
<div class="<?= Yii::$app->controller->id ?>-search element-to-toggle <?= $enableAutoOpenSearchPanel ? 'toggleIn' : '' ?>" data-toggle-element="form-search">

    <?= Html::hiddenInput("enableSearch", $enableAutoOpenSearchPanel); ?>
    <?= Html::hiddenInput("currentView", Yii::$app->request->getQueryParam('currentView')); ?>

    <div class="col-xs-12 m-t-20 m-b-10">
        <h2 class="title">
            <?= Module::tHtml('amosorganizzazioni', 'Search by'); ?>:
        </h2>
    </div>

    <div class="col-md-4">
        <?= Html::activeLabel($model, 'partita_iva') ?>
        <?= Html::input('text', Html::getInputName($model, 'partita_iva'), Yii::$app->request->post('ProfiloSearch') ? Yii::$app->request->post('ProfiloSearch')['partita_iva'] ?? null : null, [
                'placeholder' => Module::t('amosorganizzazioni', '#search_placeholder_partita_iva'),
                'class' => 'form-control' // Aggiungi le classi CSS se necessarie
            ]); 
        ?>       
    </div>

    <div class="col-md-4">
        <?= Html::activeLabel($model, 'istat_code') ?>
        <?= Html::input('text', Html::getInputName($model, 'istat_code'), Yii::$app->request->post('ProfiloSearch') ? Yii::$app->request->post('ProfiloSearch')['istat_code'] ?? null : null, [
                'placeholder' => Module::t('amosorganizzazioni', '#search_placeholder_istat_code'),
                'class' => 'form-control' // Aggiungi le classi CSS se necessarie
            ]); 
        ?>
    </div>

    <?php if (isset($moduleTag) && in_array(Module::instance()->model('Profilo'), $moduleTag->modelsEnabled) && $moduleTag->behaviors): ?>
        <div class="col-xs-12 m-t-10 m-b-20">
            <?php
            $params = \Yii::$app->request->getQueryParams();
         
            /*echo TagWidget::widget([
                'model' => $model,
                'attribute' => 'tagValues',
                'form' => $form,
                'isSearch' => true,
                'form_values' => isset($params[$model->formName()]['tagValues']) ? $params[$model->formName()]['tagValues'] : []
            ]);*/
            ?>
        </div>
    <?php endif; ?>

    <div class="col-xs-12 m-b-20">
        <div class="pull-right">
            <?= Html::a(Module::tHtml('amosorganizzazioni', 'Reset'), Url::current(), ['class' => 'btn btn-secondary']) ?>
            <?= Html::submitButton(Module::tHtml('amosorganizzazioni', 'Filtra'), ['class' => 'btn btn-outline-tertiary', 'onclick'=>'
                    $("input[name=\"genericSearch\"]").val("");
                    $(".element-to-toggle[data-toggle-element=\"form-search\"]").find("input[name=\"enableSearch\"]").val(1);              
             ']) 
            ?>
        </div>
    </div>

    <div class="clearfix"></div>

</div>
