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
