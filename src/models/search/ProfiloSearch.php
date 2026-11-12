<?php

/**
 * Aria S.p.A.
 * OPEN 2.0
 *
 * @package   open20\amos\organizzazioni\models\search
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

namespace open20\amos\organizzazioni\models\search;

use open20\amos\core\interfaces\SearchModelInterface;
use open20\amos\organizzazioni\models\Profilo;
use open20\amos\core\interfaces\CmsModelInterface;
use open20\amos\core\record\CmsField;

/**
 * Class ProfiloSearch
 * ProfiloSearch represents the model behind the search form about `open20\amos\organizzazioni\models\Profilo`.
 * @package open20\amos\organizzazioni\models\search
 */
class ProfiloSearch extends Profilo implements SearchModelInterface, CmsModelInterface {

    public $isSearch = true;

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [[
            'name',
            'partita_iva',
            'istat_code',
                ], 'safe'],
        ];
    }

    public function buildQuery($params, $queryType, $onlyDrafts = false) {
        $validByScopeIgnoreStatus = false;
        $validByScopeIgnoreDates = false;
        if (isset($params['validByScopeIgnoreStatus'])) {
            $validByScopeIgnoreStatus = $params['validByScopeIgnoreStatus'];
            unset($params['validByScopeIgnoreStatus']);
        }

        if (isset($params['validByScopeIgnoreDates'])) {
            $validByScopeIgnoreDates = $params['validByScopeIgnoreDates'];
            unset($params['validByScopeIgnoreDates']);
        }

        $query = $this->baseSearch($params);

        $classname = $this->modelClassName;
        $moduleCwh = \Yii::$app->getModule('cwh');
        $cwhActiveQuery = null;

        $isSetCwh = !is_null($moduleCwh) && in_array($classname, $moduleCwh->modelsEnabled);

        if ($isSetCwh) {
            /** @var \open20\amos\cwh\AmosCwh $moduleCwh */
            $moduleCwh->setCwhScopeFromSession();
            $cwhActiveQuery = new \open20\amos\cwh\query\CwhActiveQuery(
                    $classname,
                    [
                'queryBase' => $query,
                'bypassScope' => $this->getBypassScope()
                    ]
            );
            $cwhActiveQuery->validByScopeIgnoreStatus = $validByScopeIgnoreStatus;
            $cwhActiveQuery->validByScopeIgnoreDates = $validByScopeIgnoreDates;
        }

        $isLogged = !\Yii::$app->user->isGuest;

        $module = \Yii::$app->getModule('organizzazioni');

        switch ($queryType) {
            case 'created-by':
                if ($isSetCwh) {
                    $query = $cwhActiveQuery->getQueryCwhOwn();
                } else {
                    $query->andFilterWhere([
                        static::tableName() . '.created_by' => Yii::$app->user->id
                    ]);
                }
                if ($onlyDrafts) {
                    if ($module->enableWorkflow) {
                        $query->andWhere([
                            static::tableName() . '.status' => $this->getDraftStatus()
                        ]);
                    }
                }
                break;
            case 'all':
                if ($isSetCwh && $isLogged) {
                    $query = $cwhActiveQuery->getQueryCwhAll(null, null, true);
                } else {
                    if ($module->enableWorkflow) {
                        $query->andWhere([
                            static::tableName() . '.status' => $this->getValidatedStatus()
                        ]);
                    }
                    $this->getSearchQueryCwhDisabled($query);
                }
                break;
            case'to-validate':
                if ($isSetCwh) {
                    $query = $cwhActiveQuery->getQueryCwhToValidate();
                } else {
                    if ($module->enableWorkflow) {
                        $query->andWhere([
                            static::tableName() . '.status' => $this->getToValidateStatus()
                        ]);
                    }
                    $this->getSearchQueryCwhDisabled($query);
                }
                break;
            case 'own-interest':
                if ($isSetCwh) {
                    $query = $cwhActiveQuery->getQueryCwhOwnInterest();
                } else {
                    if ($module->enableWorkflow) {
                        $query->andWhere([
                            static::tableName() . '.status' => $this->getValidatedStatus()
                        ]);
                    }
                    $this->getSearchQueryCwhDisabled($query);
                }

                break;
            case 'admin-scope':
                if ($isSetCwh) {
                    $cwhActiveQuery->joinPublication();
                    $cwhActiveQuery->filterByScope($query);
                }
                break;
        }

        $query = $this->additionalQueryTypes($query, $queryType, $cwhActiveQuery);
//pr($query->createCommand()->rawSql);die;
        return $query;
    }

    /**
     * @inheritdoc
     */
    public function baseSearch($params) {
        //init the default search values
        $this->initOrderVars();

        //check params to get orders value
        $this->setOrderVars($params);

        /** @var Profilo $className */
        $className = $this->organizzazioniModule->model('Profilo');

        $query = $className::find()->distinct();

        return $query;
    }

    /**
     * @inheritdoc
     */
    public function searchFieldsLike() {
        return [
            'name',
            'partita_iva',
            'istat_code',
        ];
    }

    /**
     * @inheritdoc
     */
    public function searchFieldsGlobalSearch() {
        return [
            'name',
            'partita_iva',
            'istat_code',
        ];
    }

    /**
     * @inheritdoc
     */
    public function filterValidated($query) {
        $module = \Yii::$app->getModule('organizzazioni');
        if ($module->enableWorkflow) {
            $query->andWhere([static::tableName() . '.status' => Profilo::PROFILO_WORKFLOW_STATUS_VALIDATED]);
        }
    }

    /**
     * @param array $params
     * @param null $limit
     * @return \yii\data\ActiveDataProvider|\yii\data\BaseDataProvider
     * @throws \yii\base\InvalidConfigException
     */
    public function searchToValidateProfilo($params, $limit = null) {
        return $this->search($params, 'to-validate', $limit);
    }

    /**
     *  Search for organizations whose the logged user belongs
     * @param $params
     * @param null $limit
     * @param bool $onlyActiveStatus
     * @return \yii\data\ActiveDataProvider|\yii\data\BaseDataProvider
     * @throws \yii\base\InvalidConfigException
     */
    public function searchMyOrganizations($params, $limit = null, $onlyActiveStatus = false) {
        $dataProvider = $this->search($params, 'own-interest');
        return $dataProvider;
    }

    /**
     * @param $params
     * @param null $limit
     * @return \open20\amos\core\interfaces\ActiveDataProvider|\yii\data\ActiveDataProvider|\yii\data\BaseDataProvider
     * @throws \yii\base\InvalidConfigException
     */
    public function cmsSearch($params, $limit = null) {
        $dataProvider = $this->search($params, 'all', $limit);
        // print_r($dataProvider->query->createCommand()->rawSql);die;
        return $dataProvider;
    }

    /**
     * @param $params
     * @param null $limit
     * @return \open20\amos\core\interfaces\ActiveDataProvider|\yii\data\ActiveDataProvider|\yii\data\BaseDataProvider
     * @throws \yii\base\InvalidConfigException
     */
    public function cmsMyOrganizationsSearch($params, $limit = null) {
        $dataProvider = $this->search($params, 'own-interest', $limit);
        return $dataProvider;
    }

    /**
     * @inheritdoc
     */
    public function cmsViewFields() {
        $viewFields = [];
        array_push($viewFields, new CmsField("name", "TEXT", 'amosorganizzazioni', $this->attributeLabels()["name"]));
        array_push($viewFields,
                new CmsField("presentazione_della_organizzaz", "TEXT", 'amosorganizzazioni',
                        $this->attributeLabels()['presentazione_della_organizzaz']));
        array_push($viewFields,
                new CmsField("modelImage", "IMAGE", 'amosorganizzazioni', $this->attributeLabels()['modelImage']));
        return $viewFields;
    }

    /**
     * @inheritdoc
     */
    public function cmsSearchFields() {
        $searchFields = [];

        array_push($searchFields, new CmsField("name", "TEXT"));
        array_push($searchFields, new CmsField("presentazione_della_organizzaz", "TEXT"));

        return $searchFields;
    }

    /**
     * @inheritdoc
     */
    public function cmsIsVisible($id) {
        $retValue = true;
        return $retValue;
    }
}
