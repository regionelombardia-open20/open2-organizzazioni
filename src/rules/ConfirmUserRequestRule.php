<?php

/**
 * Aria S.p.A.
 * OPEN 2.0
 *
 * @package   open20\amos\organizzazioni\rules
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

namespace open20\amos\organizzazioni\rules;

use open20\amos\core\record\Record;
use open20\amos\core\rules\BasicContentRule;
use open20\amos\organizzazioni\models\Profilo;
use open20\amos\organizzazioni\models\ProfiloSedi;
use open20\amos\organizzazioni\models\ProfiloSediUserMm;
use open20\amos\organizzazioni\models\ProfiloUserMm;
use open20\amos\organizzazioni\utility\OrganizzazioniUtility;

/**
 * Class ConfirmUserRequestRule
 * @package open20\amos\organizzazioni\rules
 */
class ConfirmUserRequestRule extends BasicContentRule
{
    public $name = 'confirmUserRequest';

    /**
     * @inheritdoc
     */
    public function execute($user, $item, $params)
    {
        if (isset($params['model'])) {
            /** @var Record $model */
            $model = $params['model'];
            if (!$model->id) {
                $post = \Yii::$app->getRequest()->post();
                $get = \Yii::$app->getRequest()->get();
                if (isset($get['profiloId'])) {
                    $model = $this->instanceModel($model, $get['profiloId']);
                } elseif (isset($post['profiloId'])) {
                    $model = $this->instanceModel($model, $post['profiloId']);
                } elseif (isset($get['profiloSediId'])) {
                    $model = $this->instanceModel($model, $get['profiloSediId']);
                } elseif (isset($post['profiloSediId'])) {
                    $model = $this->instanceModel($model, $post['profiloSediId']);
                } elseif (isset($get['id'])) {
                    $model = $this->instanceModel($model, $get['id']);
                } elseif (isset($post['id'])) {
                    $model = $this->instanceModel($model, $post['id']);
                }
            }
            return $this->ruleLogic($user, $item, $params, $model);
        } else {
            return false;
        }
    }

    /**
     * @inheritdoc
     */
    public function ruleLogic($user, $item, $params, $model)
    {
        if (
            is_null($model) ||
            (
                (!($model instanceof Profilo)) &&
                (!($model instanceof ProfiloSedi)) &&
                (!($model instanceof ProfiloUserMm)) &&
                (!($model instanceof ProfiloSediUserMm))
            )
        ) {
            return false;
        }
        if (!($model instanceof Profilo)) {
            if (($model instanceof ProfiloSedi) || ($model instanceof ProfiloUserMm)) {
                $model = $model->profilo;
            } elseif ($model instanceof ProfiloSediUserMm) {
                $model = $model->profiloSedi->profilo;
            }
        }
        /** @var Profilo $model */
        $organizationReferees = OrganizzazioniUtility::getOrganizationReferees($model->id, true);
        $ok = false;
        if (!is_null($model->rappresentanteLegale) && in_array($model->rappresentanteLegale->user_id, $organizationReferees)) {
            $ok = true;
        } elseif (!is_null($model->referenteOperativo) && in_array($model->referenteOperativo->user_id, $organizationReferees)) {
            $ok = true;
        }
        return $ok;
    }
}
