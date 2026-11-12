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

use open20\amos\organizzazioni\models\Profilo;
use open20\amos\organizzazioni\models\ProfiloSedi;
use open20\amos\organizzazioni\Module;
use yii\base\Widget;

/**
 * Class UserNetworkWidget
 * @package open20\amos\organizzazioni\widgets
 */
class UserNetworkWidget extends Widget
{
    /**
     * @var int $userId
     */
    public $userId = null;
    
    /**
     * @var bool|false true if we are in edit mode, false if in view mode or otherwise
     */
    public $isUpdate = false;
    
    /**
     * @var string $gridId
     */
    public $gridId = 'user-organizzazioni-grid';
    
    /**
     * @var string $gridSediId
     */
    public $gridSediId = 'user-sedi-grid';
    
    /**
     * @inheritdoc
     */
    public function init()
    {
        parent::init();
        
        if (is_null($this->userId)) {
            throw new \Exception(Module::t('amosorganizzazioni', '#Missing_user_id'));
        }
    }
    
    /**
     * @inheritdoc
     */
    public function run()
    {
        /** @var Module $organizationsModule */
        $organizationsModule = Module::instance();
        
        /** @var Profilo $modelProfilo */
        $modelProfilo = $organizationsModule->createModel('Profilo');
        
        /** @var ProfiloSedi $modelProfiloSedi */
        $modelProfiloSedi = $organizationsModule->createModel('ProfiloSedi');
        
        /** @var UserNetworkWidgetOrganizzazioni $userNetworkWidgetOrganizzazioniClassName */
        $userNetworkWidgetOrganizzazioniClassName = $modelProfilo::getUserNetworkWidgetOrganizzazioniClassName();
        
        /** @var UserNetworkWidgetSedi $userNetworkWidgetSediClassName */
        $userNetworkWidgetSediClassName = $modelProfiloSedi::getUserNetworkWidgetSediClassName();
        
        $post = \Yii::$app->request->post();
        $organizzazioniPostName = $userNetworkWidgetOrganizzazioniClassName::getSearchPostName();
        $sediPostName = $userNetworkWidgetSediClassName::getSearchPostName();
        
        $organizzazioniWidget = '';
        $sediWidget = '';
        $sedi_enabled = true;
        
        if (
            $organizationsModule->enabled_widget_organizzazioni === true
            && (
                !$post
                || (
                    $post
                    && isset($post[$organizzazioniPostName])
                )
            )
        ) {
            $organizzazioniWidget = $userNetworkWidgetOrganizzazioniClassName::widget([
                'userId' => $this->userId,
                'isUpdate' => $this->isUpdate,
                'gridId' => $this->gridId,
            ]);
        }
        
        if (!is_null($organizationsModule->enabled_widget_sedi)) {
            $sedi_enabled = $organizationsModule->enabled_widget_sedi;
        }
        
        if ($sedi_enabled && (!$post || ($post && isset($post[$sediPostName])))) {
            $sediWidget = $userNetworkWidgetSediClassName::widget([
                'userId' => $this->userId,
                'isUpdate' => $this->isUpdate,
                'gridId' => $this->gridSediId,
            ]);
        }
    
        return $organizzazioniWidget
            . $sediWidget;
    }
}
