<?php

/**
 * Aria S.p.A.
 * OPEN 2.0
 *
 * @package   open20\amos\organizzazioni\views\icon_contacts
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
use open20\amos\admin\base\ConfigurationManager;
use open20\amos\admin\widgets\ConnectToUserWidget;
use open20\amos\admin\widgets\MiniStatusIconWidget;
use open20\amos\admin\widgets\SendMessageToUserWidget;
use open20\amos\core\forms\ContextMenuWidget;
use open20\amos\core\helpers\Html;


/**
 * @var yii\web\View $this
 * @var \open20\amos\organizzazioni\models\ProfiloUserMm $model
 */

$model = $model->user->userProfile;
/*
    //this require core version 1.44.1
    if (!empty($this->params['__modelId'])) {
        $userIdCurrentProfile = $this->params['__modelId'];
    } else {
        $userIdCurrentProfile = null;
    }
    if ($model->user_id == $userIdCurrentProfile) {
        die;
        $model = $model->contactUserProfile;
}*/

$userId = $model->user_id;
/** @var \open20\amos\admin\controllers\UserProfileController $appController */
$appController = Yii::$app->controller;
if (method_exists($appController, 'setCwhScopeNetworkInfo')) {
    $appController->setCwhScopeNetworkInfo($userId);
}
/** @var AmosAdmin $adminModule */
$adminModule = AmosAdmin::instance();

$nomeCognome = '';
if ($adminModule->confManager->isVisibleBox('box_informazioni_base', ConfigurationManager::VIEW_TYPE_VIEW)) {
    if ($adminModule->confManager->isVisibleField('nome', ConfigurationManager::VIEW_TYPE_VIEW)) {
        $nomeCognome .= $model->nome;
    }
    if ($adminModule->confManager->isVisibleField('cognome', ConfigurationManager::VIEW_TYPE_VIEW)) {
        $nomeCognome .= ' ' . $model->cognome;
    }
}
$arr         = explode(' ', trim($nomeCognome));
$nome        = $arr[0];
$cognome     = $arr[1];
$initials    = strtoupper(substr($nome, 0, 1) . substr($cognome, 0, 1));

$viewUrl = "/" . AmosAdmin::getModuleName() . "/user-profile/view?id=" . $model->id;


$prevalentPartnershipTruncated = '';
$prevalentPartnershipName      = '';
$userProfileRole = '';

if (
    ($adminModule->confManager->isVisibleBox('box_role_and_area', ConfigurationManager::VIEW_TYPE_VIEW)) &&
    ($adminModule->confManager->isVisibleField('user_profile_role_id', ConfigurationManager::VIEW_TYPE_VIEW))
) {
    if($model->user_profile_role_id == 1) { // ruolo "altro"
        $userProfileRole = AmosAdmin::t('amosadmin', $model->user_profile_role_other);
    } else {
        $userProfileRole = $model->userProfileRole;
        if(!is_null($userProfileRole)) {
            $userProfileRole = AmosAdmin::t('amosadmin', $userProfileRole->name);
        }
    }
}
if (
    ($adminModule->confManager->isVisibleBox('box_prevalent_partnership', ConfigurationManager::VIEW_TYPE_VIEW)) &&
    ($adminModule->confManager->isVisibleField('prevalent_partnership_id', ConfigurationManager::VIEW_TYPE_VIEW))
) {
    if (!is_null($model->prevalentPartnership)) {
        $prevalentPartnershipTruncated = $model->prevalentPartnership;
        $prevalentPartnershipName = $prevalentPartnershipTruncated->name;
    }
}
$wrapperMyProfileClass = (Yii::$app->user->id == $model->user_id) ? ' my-profile-card' : '';

if ($adminModule->confManager->isVisibleBox('box_informazioni_base', ConfigurationManager::VIEW_TYPE_VIEW)) {
    if ($adminModule->confManager->isVisibleField('nome', ConfigurationManager::VIEW_TYPE_VIEW)) {
        $nomeCognome .= $model->nome;
    }
    if ($adminModule->confManager->isVisibleField('cognome', ConfigurationManager::VIEW_TYPE_VIEW)) {
        $nomeCognome .= ' ' . $model->cognome;
    }
}

// Definizione classi pulsanti azione card
$defaultButtonClass = 'profile-action-button';

$prefixPrevalentPartnershipName = '';
if(!empty($userProfileRole)) {
    $prefixPrevalentPartnershipName = '<span>@ </span>';
}
?>

<div class="avatar-wrapper avatar-extra-text test-mev1 mb-0<?= $wrapperMyProfileClass ?>">
    <div class="avatar-box-img">
        <?php
        if (($adminModule->confManager->isVisibleBox('box_foto', ConfigurationManager::VIEW_TYPE_VIEW)) &&
            ($adminModule->confManager->isVisibleField('userProfileImage', ConfigurationManager::VIEW_TYPE_VIEW))
        ) :
            ?>
            <?php
            $url                                       = $model->getAvatarUrl('card_users');
            Yii::$app->imageUtility->methodGetImageUrl = 'getAvatarUrl';
            $logoOptions                               = [
                'class' => Yii::$app->imageUtility->getRoundImage($model)['class'],
                //'style' => "margin-left: " . Yii::$app->imageUtility->getRoundImage($model)['margin-left'] . "%; margin-top: " . Yii::$app->imageUtility->getRoundImage($model)['margin-top'] . "%;",
                'alt' => "",
            ];
            $options                                   = [];
            if (strlen($nomeCognome) > 0) {
                $logoOptions['alt'] = AmosAdmin::t('amosadmin', '#icon_name_title_link') . ' ' . $model->getNomeCognome();
                $options['title']   = AmosAdmin::t('amosadmin', '#icon_name_title_link') . ' ' . $model->getNomeCognome();
                $options['class']   = 'avatar';
            }
            $logo = Html::img($url, $logoOptions);
            ?>
            <?= Html::a($logo, $viewUrl, $options); ?>
        <?php endif; ?>

        <?=
        \open20\amos\notificationmanager\forms\NewsWidget::widget([
            'model' => $model,
            'css_class' => 'badge badge-left'
        ]);
        ?>

        <?= MiniStatusIconWidget::widget([
            'model' => $model,
            'adminModule' => $adminModule
        ]); ?>

        <div class="info-box-avatar">
            <?php
            if ($model->isFacilitator()) {
                $facilitatorIcon = '<span class="mdi mdi-assistant"></span>';
                echo Html::tag(
                    'span',
                    $facilitatorIcon,
                    [
                        'class' => 'icon-info-avatar icon-facilitator ',
                        'data-toggle' => 'tooltip',
                        'data-placement' => 'bottom',
                        'data-html' => 'true',
                        'title' => AmosAdmin::t('amosadmin', 'Facilitator')
                    ]
                );
            }

            if (\open20\amos\admin\models\search\UserProfileSearch::isCommunityManagerOfAtLeastOne($model->user_id)) {
                $communityManagerIcon = '<span class="mdi mdi-account-supervisor"></span>';
                echo Html::tag(
                    'span',
                    $communityManagerIcon,
                    [
                        'class' => 'icon-info-avatar icon-community-manager ',
                        'data-toggle' => 'tooltip',
                        'data-placement' => 'bottom',
                        'data-html' => 'true',
                        'title' => AmosAdmin::t('amosadmin', 'Community Manager')
                    ]
                );
            }
            ?>
        </div>

    </div>

    <div class="ml-2 avatar-body">
        <div class="name-manage">
            <p class="avatar-name font-weight-bold mb-0"><?= Html::a(
                    $model->getNomeCognome(),
                    $viewUrl,
                    ['title' => AmosAdmin::t('amosadmin', '#icon_name_title_link') . ' ' . $model->getNomeCognome(), 'data-gui' => 'icon-view-profiles']
                );
                ?>

            </p>

            <?=
            ContextMenuWidget::widget([
                'model' => $model,
                'actionModify' => '/amosadmin/user-profile/update?id=' . $model->id,
                'disableDelete' => true
            ])
            ?>

        </div>
        <?php
        if (
            ($adminModule->confManager->isVisibleBox('box_prevalent_partnership', ConfigurationManager::VIEW_TYPE_VIEW))
            &&
            ($adminModule->confManager->isVisibleField('prevalent_partnership_id', ConfigurationManager::VIEW_TYPE_VIEW))
        ) :
            ?>
            <!-- "additionalInfo" -->
            <small class="avatar-info-role font-weight-normal mb-0">
            <?= (!empty($userProfileRole)) ? $userProfileRole : ''; ?>
        </small>
        <small class="avatar-info font-weight-normal mb-0">
            <?= (!empty($prevalentPartnershipName)) ? $prefixPrevalentPartnershipName . $prevalentPartnershipName : ''; ?>
        </small>
        <?php endif; ?>
        

        <?php if (Yii::$app->user->id != $model->user_id) : ?>
            <?php if ($adminModule->enableUserContacts && !$adminModule->enableSendMessage) : ?>
                <?= ConnectToUserWidget::widget(['model' => $model, 'divClassBtnContainer' => $defaultButtonClass]) ?>
            <?php endif; ?>
            <?php if (!$adminModule->enableUserContacts && $adminModule->enableSendMessage) : ?>
                <?= SendMessageToUserWidget::widget(['model' => $model, 'divClassBtnContainer' => $defaultButtonClass]) ?>
            <?php endif; ?>
            <?php if ($adminModule->enableInviteUserToEvent) : ?>
                <?php
                /** @var \open20\amos\events\AmosEvents $eventsModule */
                $eventsModule = Yii::$app->getModule('events');
                ?>
                <?php if (!is_null($eventsModule) && $eventsModule->hasMethod('getInviteUserToEventWidget')) : ?>
                    <?= $eventsModule->getInviteUserToEventWidget($model) ?>
                <?php endif; ?>
            <?php endif; ?>
        <?php else : ?>
            <div class="<?= $defaultButtonClass ?>">
                <?= Html::a(
                    'Il mio profilo' . '<span class="mdi mdi-18px mdi-account-outline"></span>',
                    ['user-profile/view', 'id' => $model->user_id],
                    ['class' => ['btn btn-outline-tertiary']]
                )
                ?>
            </div>
        <?php endif; ?>

    </div>

</div>