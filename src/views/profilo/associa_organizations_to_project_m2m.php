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

use open20\amos\core\forms\editors\m2mWidget\M2MWidget;
use open20\amos\organizzazioni\models\Profilo;
use yii\db\ActiveQuery;

/**
 * @var yii\web\View $this
 * @var \open20\amos\projectmanagement\models\Projects $model
 */

$this->title = $model;
$this->params['breadcrumbs'][] = ['label' => \open20\amos\projectmanagement\Module::t('amosproject_management', 'Projects'), 'url' => ['index']];
$this->params['breadcrumbs'][] = [
    'label' => strip_tags($model),
    'url' => ['update', 'id' => $model->id, '#' => 'tab-organizations']
];
$this->params['breadcrumbs'][] = \open20\amos\projectmanagement\Module::t('amosproject_management', 'Invite Organizations');

/** @var Profilo $organizationModelClass */
$organizationModelClass = \open20\amos\organizzazioni\Module::instance()->model('Profilo');

/** @var ActiveQuery $query */
$query = $organizationModelClass::find()->andFilterWhere([
    'not in',
    'id',
    $model->getProjectsJoinedOrganizationsMms()->select('organization_id')
])->orderBy('name');
$post = Yii::$app->request->post();
if (isset($post['genericSearch'])) {
    $query->andFilterWhere([
        'or',
        ['like', $organizationModelClass::tableName() . '.name', $post['genericSearch']],
        ['like', $organizationModelClass::tableName() . '.indirizzo', $post['genericSearch']],
        ['like', $organizationModelClass::tableName() . '.partita_iva', $post['genericSearch']],
        ['like', $organizationModelClass::tableName() . '.codice_fiscale', $post['genericSearch']],
    ]);
}

?>
<?= M2MWidget::widget([
    'model' => $model,
    'modelId' => $model->id,
    'modelData' => $model->getJoinedOrganizations(),
    'modelDataArrFromTo' => [
        'from' => 'id',
        'to' => 'id'
    ],
    'modelTargetSearch' => [
        'class' => $organizationModelClass::className(),
        'query' => $query
    ],
    'viewSearch' => (isset($viewM2MWidgetGenericSearch) ? $viewM2MWidgetGenericSearch : false),
    'targetUrlController' => 'projects',
    'moduleClassName' => \open20\amos\projectmanagement\Module::className(),
    'postName' => 'Project',
    'postKey' => 'Organization',
    'targetColumnsToView' => [
        'name' => [
            'attribute' => 'name',
            'label' => \open20\amos\projectmanagement\Module::t('amosproject_management', 'Name'),
            'headerOptions' => [
                'id' => \open20\amos\projectmanagement\Module::t('amosproject_management', 'Name'),
            ],
            'contentOptions' => [
                'headers' => \open20\amos\projectmanagement\Module::t('amosproject_management', 'Name'),
            ]
        ],
        'indirizzo',
    ],
]);
?>
