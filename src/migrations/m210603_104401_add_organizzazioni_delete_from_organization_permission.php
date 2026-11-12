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
use yii\rbac\Permission;

/**
 * Class m210603_104401_add_organizzazioni_delete_from_organization_permission
 */
class m210603_104401_add_organizzazioni_delete_from_organization_permission extends AmosMigrationPermissions
{
    /**
     * @inheritdoc
     */
    protected function setRBACConfigurations()
    {
        return [
            [
                'name' => 'REMOVE_ORGANIZZAZIONI_FROM_USER',
                'type' => Permission::TYPE_PERMISSION,
                'description' => 'Delete permission to remove organization of an user',
                'parent' => ['ASSOCIATE_ORGANIZZAZIONI_TO_USER']
            ],
            [
                'name' => 'REMOVE_PROFILO_FROM_USER_PERMISSION',
                'type' => Permission::TYPE_PERMISSION,
                'description' => 'Delete permission to remove organization of an user',
                'parent' => ['ASSOCIATE_PROFILO_TO_USER_PERMISSION']
            ]
        ];
    }
}
