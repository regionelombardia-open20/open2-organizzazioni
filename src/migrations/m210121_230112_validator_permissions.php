<?php

/**
 * Aria S.p.A.
 * OPEN 2.0
 *
 * @package   open20\amos\organizzazioni\migrations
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

use open20\amos\core\migration\AmosMigrationPermissions;
use open20\amos\organizzazioni\models\Profilo;
use open20\amos\organizzazioni\rules\workflow\ProfiloToValidateWorkflowRule;
use yii\rbac\Permission;

/**
 * Class m210121_230112_validator_permissions
 */
class m210121_230112_validator_permissions extends AmosMigrationPermissions
{
    /**
     * @inheritdoc
     */
    protected function setRBACConfigurations()
    {
        return [
            [
                'name' => 'PROFILO_VALIDATOR',
                'update' => true,
                'newValues' => [
                    'addParents' => ['AMMINISTRATORE_ORGANIZZAZIONI', 'VALIDATOR'],
                    'removeParents' => ['ADMIN']
                ]
            ],
            [
                'name' => 'ProfiloValidate',
                'type' => Permission::TYPE_PERMISSION,
                'description' => 'Permission to validate a Profilo with cwh query',
                'ruleName' => \open20\amos\core\rules\ValidatorUpdateContentRule::className(),
                'parent' => ['PROFILO_VALIDATOR', 'VALIDATED_BASIC_USER'],
                'children' => ['PROFILO_UPDATE']
            ],
            [
                'name' => ProfiloToValidateWorkflowRule::className(),
                'type' => Permission::TYPE_PERMISSION,
                'description' => 'Check if you are an author',
                'ruleName' => ProfiloToValidateWorkflowRule::className(),
                'parent' => ['PROFILO_CREATOR', 'ProfiloValidate', 'PROFILO_VALIDATOR']
            ],
            [
                'name' => 'PROFILO_UPDATE',
                'type' => Permission::TYPE_PERMISSION,
                'update' => true,
                'newValues' => [
                    'removeParents' => ['PROFILO_VALIDATOR']
                ]
            ],
            [
                'name' => Profilo::PROFILO_WORKFLOW_STATUS_DRAFT,
                'update' => true,
                'newValues' => [
                    'addParents' => ['ProfiloValidate'],
                    'removeParents' => ['AMMINISTRATORE_ORGANIZZAZIONI', 'PROFILO_VALIDATOR']
                ]
            ],
            [
                'name' => Profilo::PROFILO_WORKFLOW_STATUS_TOVALIDATE,
                'update' => true,
                'newValues' => [
                    'addParents' => [ProfiloToValidateWorkflowRule::className()],
                    'removeParents' => ['AMMINISTRATORE_ORGANIZZAZIONI', 'PROFILO_CREATOR', 'PROFILO_VALIDATOR']
                ]
            ],
            [
                'name' => Profilo::PROFILO_WORKFLOW_STATUS_VALIDATED,
                'update' => true,
                'newValues' => [
                    'addParents' => ['ProfiloValidate'],
                    'removeParents' => ['AMMINISTRATORE_ORGANIZZAZIONI']
                ]
            ]
        ];
    }
}
