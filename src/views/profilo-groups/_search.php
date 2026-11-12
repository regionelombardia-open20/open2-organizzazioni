<?php

/**
 * Aria S.p.A.
 * OPEN 2.0
 *
 * @package   open20\amos\organizzazioni\views\profilo-groups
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
use yii\widgets\ActiveForm;

/**
 * @var yii\web\View $this
 * @var \open20\amos\organizzazioni\models\search\ProfiloGroupsSearch $searchModel
 * @var yii\widgets\ActiveForm $form
 */
?>

<div class="profilo-groups-search element-to-toggle" data-toggle-element="form-search">
    <?php
    $form = ActiveForm::begin([
        'action' => Yii::$app->controller->action->id,
        'method' => 'get',
        'options' => [
            'class' => 'default-form'
        ]
    ]);
    ?>
    
    <?= Html::hiddenInput("enableSearch", "1") ?>

    <div class="col-xs-12">
        <h2 class="title">
            <?= Module::t('amosorganizzazioni', 'Search'); ?>:
        </h2>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'name')->textInput(['placeholder' => Module::t('amosorganizzazioni', 'Search by group name')]) ?>
    </div>

    <div class="col-md-6">
        <?= $form->field($model, 'description')->textInput(['placeholder' => Module::t('amosorganizzazioni', 'Search by group description')]) ?>
    </div>

    <div class="col-xs-12">
        <div class="pull-right">
            <?= Html::a(
                Module::t('amosorganizzazioni', 'Reset'),
                [
                    '/organizzazioni/profilo-groups/' . Yii::$app->controller->action->id,
                    'currentView' => Yii::$app->request->getQueryParam('currentView')
                ],
                ['class' => 'btn btn-secondary'])
            ?>
            <?= Html::submitButton(Module::t('amosorganizzazioni', 'Search'), ['class' => 'btn btn-navigation-primary']) ?>
        </div>
    </div>
    <div class="clearfix"></div>
    <?php ActiveForm::end(); ?>
</div>
