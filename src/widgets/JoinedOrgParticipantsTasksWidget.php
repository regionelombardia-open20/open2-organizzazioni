<?php

/**
 * Aria S.p.A.
 * OPEN 2.0
 *
 * @package   open20\amos\organizzazioni\widgets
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

namespace open20\amos\organizzazioni\widgets;

use open20\amos\core\forms\editors\m2mWidget\M2MWidget;
use open20\amos\core\helpers\Html;
use open20\amos\projectmanagement\models\Projects;
use open20\amos\projectmanagement\Module;
use yii\base\InvalidConfigException;
use yii\base\Widget;

/**
 * Class JoinedOrgParticipantsTasksWidget
 * @package open20\amos\organizzazioni\widgets
 */
class JoinedOrgParticipantsTasksWidget extends Widget
{
    /**
     * @var Projects $model
     */
    public $model = null;

    /**
     * (eg. ['PARTICIPANT'] - thw widget will show only member with role participant)
     * @var array Array of roles to show
     */
    public $showRoles = null;

    /**
     * @var bool $forceReadOnly
     */
    public $forceReadOnly = false;

    public $permissions = null;

    /**
     * @inheritdoc
     * @throws InvalidConfigException
     */
    public function init()
    {
        parent::init();
        if (!$this->model) {
            throw new InvalidConfigException($this->throwErrorMessage('model'));
        }

        // Init of permissions...
        if (is_null($this->permissions)) {
            $this->permissions = [
                'add' => ($this->forceReadOnly ? null : 'PROJECT_MANAGER'),
            ];
        }
    }

    protected function throwErrorMessage($field)
    {
        return Module::t('amosproject_management', 'Wrong widget configuration: missing field {field}', [
            'field' => $field
        ]);
    }

    /**
     * @inheritdoc
     */
    public function run()
    {

        $model = $this->model;
        //pr($model->getJoinedOrganizations()->prepare(Yii::$app->db->queryBuilder)->createCommand()->rawSql);
        $widget = M2MWidget::widget([
            'model' => $model,
            'modelId' => $model->id,
            'modelData' => $model->getJoinedOrganizations(),
            'overrideModelDataArr' => true,
            'forceListRender' => true,
            'createAssociaButtonsEnabled' => true,
            'disableCreateButton' => true,
            'disableAssociaButton' => false,
            'btnAssociaLabel' => Module::t('amosproject_management', 'Add Organizations'),
            //'createNewBtnLabel' => Module::t('amosproject_management', 'Create New Task'),
            'actionColumnsTemplate' => '{deleteRelation}',
            'deleteRelationTargetIdField' => 'id',
            'targetUrl' => '/organizzazioni/profilo/associate-organizations-to-project-task-m2m',
            'moduleClassName' => Module::className(),
            'targetUrlController' => 'projects-tasks',
            'deleteActionName' => 'delete-organization',
            'postName' => 'Activity',
            'postKey' => 'ProjectsActivities',
            'permissions' => $this->permissions,
            'actionColumnsButtons' => [
                Html::button('Test')
            ],
            'itemsMittente' => [
                'name' => [
                    'attribute' => 'name',
                    'label' => Module::t('amosproject_management', 'Name'),
                    'headerOptions' => [
                        'id' => Module::t('amosproject_management', 'name'),
                    ],
                    'contentOptions' => [
                        'headers' => Module::t('amosproject_management', 'name'),
                    ]
                ],
                'addressField:raw',
//                'numero_civico',
//                'cap',
//                [
//                    'attribute' => 'organization',
//                    'format' => 'raw',
//                    'label' => Module::t('amosproject_management', 'Reference Organization'),
//                    'value' => function ($model, $index, $dataColumn) {
//                        $labelClass = 'hidden';
//                        $buttonClass = '';
//                        $refferenceOrganization = $this->model->organization;
//                        if (isset($refferenceOrganization->id)) {
//                            if ($refferenceOrganization->id == $model->id) {
//                                $labelClass = '';
//                                $buttonClass = 'hidden';
//                            } else {
//                                $labelClass = 'hidden';
//                                $buttonClass = '';
//                            }
//                        }
//
//                        return
//                            Html::tag('span', Module::t('amosproject_management', 'Refference Organization'), [
//                                'class' => 'refference-label ' . $labelClass,
//                                'data-id' => $model->id
//                            ]) .
//                            Html::button(Module::t('amosproject_management', 'Set As Reference'), [
//                                'class' => 'btn btn-primary refference-button ' . $buttonClass,
//                                'data-id' => $model->id
//                            ]);
//                    }
//                ],
            ]
        ]);

        return $widget;
    }
}
