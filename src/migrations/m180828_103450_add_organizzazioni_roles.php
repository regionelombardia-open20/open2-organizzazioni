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
use yii\helpers\ArrayHelper;
use yii\rbac\Permission;

/**
 * Class m180828_103450_add_organizzazioni_roles
 */
class m180828_103450_add_organizzazioni_roles extends AmosMigrationPermissions
{
    /**
     * @inheritdoc
     */
    protected function setRBACConfigurations()
    {
        return ArrayHelper::merge(
            $this->setPluginRoles(),
            $this->setWidgetsPermissions()
        );
    }

    private function setPluginRoles()
    {
        return [
            [
                'name' => 'AMMINISTRATORE_ORGANIZZAZIONI',
                'type' => Permission::TYPE_ROLE,
                'description' => 'Administrator role for the Organizzazioni plugin',
                'parent' => ['ADMIN'],
                'children' => [
                    'PROFILO_CREATE',
                    'PROFILO_READ',
                    'PROFILO_UPDATE',
                    'PROFILO_DELETE'
                ]
            ],
            [
                'name' => 'LETTORE_ORGANIZZAZIONI',
                'type' => Permission::TYPE_ROLE,
                'description' => 'rEADER role for the Organizzazioni plugin',
                'parent' => ['AMMINISTRATORE_ORGANIZZAZIONI', 'BASIC_USER'],
                'children' => [
                    'PROFILO_READ',
                    \open20\amos\organizzazioni\widgets\icons\WidgetIconProfilo::className()
                ]
            ],
        ];
    }

    private function setWidgetsPermissions()
    {
        return [
            [
                'name' => \open20\amos\organizzazioni\widgets\icons\WidgetIconProfilo::className(),
                'update' => true,
                'newValues' => [
                    'removeParents' => ['PROFILO_READ']
                ]
            ]
        ];
    }
}
