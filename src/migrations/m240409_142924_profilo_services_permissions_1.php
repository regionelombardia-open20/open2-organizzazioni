<?php

use open20\amos\core\migration\AmosMigrationPermissions;
use yii\rbac\Permission;

/**
 * Class m240409_142924_profilo_services_permissions_1 
 */
class m240409_142924_profilo_services_permissions_1 extends AmosMigrationPermissions {

    /**
     * @inheritdoc
     */
    protected function setRBACConfigurations() {
        $prefixStr = '';

        return [
            [
                'name' => 'PROFILOSERVICES_CREATE',
                'type' => Permission::TYPE_PERMISSION,
                'description' => 'Permesso di CREATE sul model ProfiloServices',
                'ruleName' => null,
                'parent' => ['AMMINISTRATORE_ORGANIZZAZIONI', 'LETTORE_ORGANIZZAZIONI']
            ],
            [
                'name' => 'PROFILOSERVICES_READ',
                'type' => Permission::TYPE_PERMISSION,
                'description' => 'Permesso di READ sul model ProfiloServices',
                'ruleName' => null,
                'parent' => ['AMMINISTRATORE_ORGANIZZAZIONI', 'LETTORE_ORGANIZZAZIONI']
            ],
            [
                'name' => 'PROFILOSERVICES_UPDATE',
                'type' => Permission::TYPE_PERMISSION,
                'description' => 'Permesso di UPDATE sul model ProfiloServices',
                'ruleName' => null,
                'parent' => ['AMMINISTRATORE_ORGANIZZAZIONI']
            ],
            [
                'name' => 'PROFILOSERVICES_DELETE',
                'type' => Permission::TYPE_PERMISSION,
                'description' => 'Permesso di DELETE sul model ProfiloServices',
                'ruleName' => null,
                'parent' => ['AMMINISTRATORE_ORGANIZZAZIONI']
            ],
        ];
    }
}
