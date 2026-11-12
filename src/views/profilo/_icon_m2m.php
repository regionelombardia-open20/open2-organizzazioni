<?php

/**
 * Aria S.p.A.
 * OPEN 2.0
 *
 * @package   open20\amos\organizzazioni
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

use open20\amos\admin\AmosAdmin;
use open20\amos\core\forms\ContextMenuWidget;
use open20\amos\organizzazioni\Module;
use open20\amos\organizzazioni\widgets\JoinProfiloWidget;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var open20\amos\organizzazioni\models\Profilo $model
 * @var string $altText
 */

/** @var Module $organizzazioniModule */
$userProfileId = Yii::$app->request->get("id");
$adminModule = AmosAdmin::instance();
$userProfileModel = $adminModule->createModel('UserProfile');
$userProfile = $userProfileModel::findOne(['id' => $userProfileId]);
$userId = $userProfile->user_id;

$organizzazioniModule = Yii::$app->getModule(Module::getModuleName());

$imgTitle = $altText . ' ' . $model->name;

if (!is_null($model->logoOrganization)) {
    $url = $model->logoOrganization->getUrl('original', [
        'class' => 'img-responsive'
    ]);
} else {
    $url = '/img/img_default.jpg';
}

$contentImage = Html::img($url, ['alt' => $imgTitle, 'class' => 'img-responsive']);


if (!empty($model->community_id) && $organizzazioniModule->directAccessToCommunityOrganization) {
    $viewUrl = ['/community/join/open-join', 'id' => $model->community_id];
} else {
    $viewUrl = $model->getFullViewUrl();
}

?>

<div class="organizzazioni-wrapper m-b-30 ">
    <div class="organizzazioni-container row flex-sm-nowrap h-100">
        <div class="organizzazioni-containter-img col-xs-12 col-sm-4 nop">
            <?= ContextMenuWidget::widget([
                'model' => $model,
                'actionModify' => $model->getFullUpdateUrl(),
                'actionDelete' => $model->getFullDeleteUrl()
            ]); ?>
            <?= Html::a(
                $contentImage,
                $viewUrl,
                [
                    'class' => 'img-link-organizzazioni h-100 d-block',
                    'title' => $imgTitle
                ]
            )
            ?>
        </div>
        <div class="col-xs-12 col-sm-8 nop">
            <div class="info-organizzazioni ml-0 ml-sm-2 mt-2 mt-sm-0 d-flex flex-column align-items-start h-100">
                <?php
                $goToPageOfTitle = Module::t('amosorganizzazioni', '#go_to_page_of') . ' ';
                ?>
                <?= Html::a(Html::tag('h5', $model->name, ['class' => 'bold mb-0 mb-sm-3 w-100']), $viewUrl, ['class' => 'title-one-line link-list-title', 'title' => $goToPageOfTitle . $model->name]) ?>
                <?= JoinProfiloWidget::widget(['model' => $model, 'userId' => $userId, 'isGridView' => true]); ?>
            </div>
        </div>
    </div>
</div>
