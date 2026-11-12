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

use open20\amos\core\forms\editors\m2mWidget\M2MWidget;
use open20\amos\organizzazioni\controllers\ProfiloGroupsController;
use open20\amos\organizzazioni\models\Profilo;
use open20\amos\organizzazioni\Module;

/**
 * @var yii\web\View $this
 * @var \open20\amos\organizzazioni\models\ProfiloGroups $model
 */

$this->title = Module::t('amosorganizzazioni', '#associa_m2m_groups_page_title');
$this->params['breadcrumbs'][] = $this->title;

/** @var Module $organizzazioniModule */
$organizzazioniModule = Module::instance();

/** @var ProfiloGroupsController $appController */
$appController = Yii::$app->controller;

/** @var Profilo $profiloModel */
$profiloModel = $organizzazioniModule->createModel('Profilo');
$modelData = $model->getGroupProfilos();

?>

<?= M2MWidget::widget([
    'model' => $model,
    'modelId' => $model->id,
    'modelData' => $modelData,
    'modelDataArrFromTo' => [
        'from' => 'id',
        'to' => 'id'
    ],
    'modelTargetSearch' => [
        'class' => $organizzazioniModule->model('Profilo'),
        'query' => $appController->getAssociaM2mQuery($model),
    ],
    'gridId' => 'group-organizations-grid',
    'viewSearch' => true,
    'targetUrlController' => 'profilo-groups',
    'moduleClassName' => Module::className(),
    'postName' => 'Profilo',
    'postKey' => 'profilo',
    'targetColumnsToView' => [
        'name',
        'partita_iva',
        'codice_fiscale',
        'typology' => [
            'attribute' => 'tipologiaDiOrganizzazione.name',
            'label' => $profiloModel->getAttributeLabel('tipologia_di_organizzazione')
        ]
    ],
]);
