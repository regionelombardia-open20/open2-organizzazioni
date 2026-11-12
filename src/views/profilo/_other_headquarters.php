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

use open20\amos\core\forms\CreateNewButtonWidget;
use open20\amos\core\views\AmosGridView;
use open20\amos\organizzazioni\models\ProfiloSedi;
use open20\amos\organizzazioni\Module;
use kartik\alert\Alert;
use yii\data\ActiveDataProvider;
use yii\web\View;

/**
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var open20\amos\organizzazioni\models\Profilo $model
 * @var bool $isView
 */

/** @var ProfiloSedi $emptyProfiloSede */
$emptyProfiloSede = Module::instance()->createModel('ProfiloSedi');
$createBtnId = 'create-other-headquarter-btn-id';
$defaultDataConfirm = Module::t('amosorganizzazioni', '#create_profilo_sede_data_confirm_msg');
$deleteMsg = Module::t('amosorganizzazioni', '#delete_headquarter_from_profilo_form_msg');

$js = <<<JS
    $('#$createBtnId').on('click', function(event) {
        event.preventDefault();
        var ok = confirm('$defaultDataConfirm');
        if (ok) {
            window.location.href = $(this).attr('href');
        }
        return false;
    });
    $('.view-headquarter-btn').on('click', function(event) {
        event.preventDefault();
        var ok = confirm('$defaultDataConfirm');
        if (ok) {
            window.location.href = $(this).attr('href');
        }
        return false;
    });
    $('.update-headquarter-btn').on('click', function(event) {
        event.preventDefault();
        var ok = confirm('$defaultDataConfirm');
        if (ok) {
            window.location.href = $(this).attr('href');
        }
        return false;
    });
    $('.delete-headquarter-btn').on('click', function(event) {
        event.preventDefault();
        var ok = confirm("$deleteMsg");
        if (ok) {
            window.location.href = $(this).attr('href');
        }
        return false;
    });
JS;
$this->registerJs($js, View::POS_READY);

?>

<?php if ($model->isNewRecord): ?>
    <?= Alert::widget([
        'type' => Alert::TYPE_WARNING,
        'body' => Module::t('amosorganizzazioni', '#alert_new_headquarters'),
        'closeButton' => false
    ]); ?>
<?php else: ?>
    <?php if (!$isView && \Yii::$app->user->can('PROFILOSEDI_CREATE')): ?>
        <?php
        $createLink = ['/organizzazioni/profilo-sedi/create', 'profiloId' => $model->id];
        ?>
        <div>
            <?= CreateNewButtonWidget::widget([
                'createButtonId' => $createBtnId,
                'urlCreateNew' => $createLink,
                'createNewBtnLabel' => Module::t('amosorganizzazioni', '#create_other_headquarter'),
                'otherBtnClasses' => 'create-other-headquarter-btn-selector'
            ]); ?>
        </div>
    <?php endif; ?>
    <div>
        <?= AmosGridView::widget([
            'dataProvider' => new ActiveDataProvider([
                'query' => $model->getOtherHeadquarters()
            ]),
            'columns' => $emptyProfiloSede->getGridViewColumns(!$isView)
        ]); ?>
    </div>
<?php endif; ?>
