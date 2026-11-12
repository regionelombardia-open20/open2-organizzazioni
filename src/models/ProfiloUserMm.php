<?php

/**
 * Aria S.p.A.
 * OPEN 2.0
 *
 * @package   open20\amos\organizzazioni\models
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

namespace open20\amos\organizzazioni\models;

use open20\amos\organizzazioni\Module;
use open20\amos\organizzazioni\events\EventWorkflow;

/**
 * Class ProfiloUserMm
 * This is the model class for table "profilo_user_mm".
 * @package open20\amos\organizzazioni\models
 */
class ProfiloUserMm extends \open20\amos\organizzazioni\models\base\ProfiloUserMm {

    const STATUS_ACTIVE = 'ACTIVE';
    const STATUS_REJECTED = 'REJECTED';
    const STATUS_WAITING_REQUEST_CONFIRM = 'WAITING_REQUEST_CONFIRM';
    const STATUS_WAITING_OK_ORGANIZATION_REFEREE = 'REQUEST_SENT';
    const STATUS_WAITING_OK_USER = 'INVITED';
    const STATUS_INVITE_IN_PROGRESS = 'INVITING';

    public function init() {
        parent::init();
        $this->on(static::EVENT_AFTER_UPDATE,
                [new EventWorkflow(), 'afterEnterStatusActive'],
                $this
        );
    }

    /**
     * Return all statuses of the organization users.
     * @return array
     */
    public static function getUserStates() {
        return [
            self::STATUS_ACTIVE,
            self::STATUS_REJECTED,
            self::STATUS_WAITING_REQUEST_CONFIRM,
            self::STATUS_WAITING_OK_ORGANIZATION_REFEREE,
            self::STATUS_WAITING_OK_USER,
            self::STATUS_INVITE_IN_PROGRESS
        ];
    }

    /**
     * @inheritdoc
     */
    public function getModelModuleName() {
        return Module::getModuleName();
    }

    /**
     * @inheritdoc
     */
    public function getModelControllerName() {
        return 'profilo';
    }
}
