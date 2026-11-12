<?php
/**
 * Aria S.p.A.
 * OPEN 2.0
 *
 * @package   open20\amos-organizzazioni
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

/**
 * LOGICA COPIATA DA AMOS-LAYOUT ORGANIZZAZIONI_NETWORK_SCOPE CHE STAMPA LO STESSO LINK
 */

use open20\amos\community\AmosCommunity;
use open20\amos\community\utilities\CommunityUtil;
use open20\amos\community\models\CommunityUserMm;
use open20\amos\community\models\CommunityType;
use open20\amos\layout\Module;
use open20\amos\core\user\User;
use yii\helpers\Url;
use open20\amos\core\helpers\Html;
use open20\amos\community\widgets\JoinCommunityWidget;


$operativeHeadquarter = $organization->operativeHeadquarter;
$legalHeadquarter = $organization->legalHeadquarter;
$sameHeadquarter = $organization->la_sede_legale_e_la_stessa_del;

$legalRepresentative = $organization->rappresentanteLegale;
$legalRepresentativeExists = (!is_null($legalRepresentative));
$operativeReferee = $organization->referenteOperativo;
$operativeRefereeExists = (!is_null($operativeReferee));


/** @var AmosCommunity $moduleCommunity */
$moduleCommunity = Yii::$app->getModule('community');
$organizzazioniModule = Yii::$app->getModule('organizzazioni');
$loggedUserId = Yii::$app->user->id;

$showButton = false;
$waitingOkUser = false;
$button = [
    'title' => '',
    'url' => '#',
    'options' => [
        'class' => 'cta-link-all ml-auto',
    ]
];
$communityPresent = (!is_null($organization->community) && is_null($organization->community->deleted_at));

if ($organizzazioniModule->enableCommunityCreation) {
    if (!$communityPresent) {
        if (in_array($loggedUserId, [$organization->rappresentante_legale, $organization->referente_operativo])) {
            $button['title'] = Module::t('amosorganizzazioni', '#create_community_for_organization');
            $button['url'] = ['/' . Module::getModuleName() . '/profilo/create-community/', 'id' => $organization->id];
            $button['options'] = [
                'class' => 'btn btn-secondary',
                'title' => Module::t('amosorganizzazioni', '#create_community_for_organization_title'),
                'data-confirm' => Module::t('amosorganizzazioni', '#create_community_for_organization_question')
            ];
            $showButton = true;
        }
    } else {
        $userInList = false;
        foreach ($organization->communityUserMm as $userCommunity) { // User not yet subscribed to the event
            if ($userCommunity->user_id == $loggedUserId) {
                $userInList = true;
                $userStatus = $userCommunity->status;
                break;
            }
        }

        if ($userInList === true) {
            $showButton = true;
            switch ($userStatus) {
                case CommunityUserMm::STATUS_WAITING_OK_COMMUNITY_MANAGER:
                    $button['title'] = Module::t('amosorganizzazioni', '#request_sent');
                    $button['options']['class'] .= ' disabled';
                    break;
                case CommunityUserMm::STATUS_WAITING_OK_USER:
                    $waitingOkUser = true;
                    $button['title'] = Module::t('amosorganizzazioni', '#accept_invitation');
                    $button['url'] = [
                        '/community/community/accept-user',
                        'communityId' => $organization->community_id,
                        'userId' => $loggedUserId
                    ];
                    $button['options']['data']['confirm'] = Module::t('amosorganizzazioni', '#accept_invitation_question');
                    break;
                case CommunityUserMm::STATUS_ACTIVE:
                    $createUrlParams = [
                        '/community/join/open-join',
                        'id' => $organization->community_id
                    ];
                    $button['title'] = '<span>' . Module::t('amosorganizzazioni', '#visit_community_btn_title') . '</span>' . '<span class="mdi mdi-arrow-right-circle-outline"></span>';
                    $button['url'] = \Yii::$app->urlManager->createUrl($createUrlParams);
                    break;
            }
        } else if ($community->community_type_id == CommunityType::COMMUNITY_TYPE_PRIVATE) {
            $showButton = true;
            $isCommunityParticipant = CommunityUserMm::findOne([
                'user_id' => Yii::$app->user->id,
                'community_id' => $organization->community_id
            ]);
            if (!$isCommunityParticipant) {
                $createUrlParams = [
                    '/community/community/join-community',
                    'communityId' => $organization->community_id,
                    'redirectAction' => Yii::$app->request->url
                ];
                $button['title'] = Module::t('amoscommunity', 'Iscriviti alla community');
                $button['url'] = \Yii::$app->urlManager->createUrl($createUrlParams);
                $button['options'] = [
                    'class' => 'btn btn-primary btn-xs my-3 align-self-start',
                    'title' => Module::t('amoscommunity', 'Richiedi l\'iscrizione alla community dedicata a {organizationName}', ['organizationName' => $organization->name])
                ];
            } else {
                $createUrlParams = [
                    '/community/join/open-join',
                    'id' => $organization->community_id,
                ];
                $button['title'] = '<span>' . Module::t('amosorganizzazioni', '#visit_community_btn_title') . '</span>' . '<span class="mdi mdi-arrow-right-circle-outline"></span>';
                $button['url'] = \Yii::$app->urlManager->createUrl($createUrlParams);
                $button['options'] = [
                    'title' => Module::t('amoscommunity', 'Accedi alla community dedicata a {organizationName}', ['organizationName' => $organization->name])
                ];
            }
        }
    }
}

?>

<?php if (isset($this->params['CommunityParams']['outsideCommunity']) && $this->params['CommunityParams']['outsideCommunity']) : ?>

    <?php if (!$organizzazioniModule->enableWorkflow || ($organizzazioniModule->enableWorkflow && ($organization->status == $organization->getValidatedStatus()))) : ?>
        <?php if ($showButton) : ?>
            <?php if ($waitingOkUser) : ?>
                <?= JoinCommunityWidget::widget(['model' => $organization->community]); ?>
            <?php else : ?>
                <?= Html::a($button['title'], $button['url'], $button['options']); ?>
            <?php endif; ?>
        <?php endif; ?>
    <?php endif; ?>

<?php else : ?>
    <?php
    $isOpenCommunity = false;
    $isClosedCommunity = false;
    $isPrivateCommunity = false;
    $isWaitingToSigned = false;

    $loggedUserId = Yii::$app->getUser()->getId();
    if (!empty($loggedUserId)) {
        $userProfile = User::findOne($loggedUserId)->getProfile();
        $userCommunity = CommunityUtil::getMemberCommunityLogged($community->id);
    }
    if (!empty($userProfile) && !is_null($userCommunity)) {
        if (in_array($userCommunity->status, [CommunityUserMm::STATUS_WAITING_OK_COMMUNITY_MANAGER, CommunityUserMm::STATUS_WAITING_OK_USER])) {
            $isWaitingToSigned = true;
        } else {
            $isSigned = true;
        }
    } else {
        $isSigned = false;
    }

    if ($community->community_type_id == CommunityType::COMMUNITY_TYPE_OPEN) {
        $isOpenCommunity = true;
    } else if ($community->community_type_id == CommunityType::COMMUNITY_TYPE_CLOSED) {
        $isClosedCommunity = true;
    } else if ($community->community_type_id == CommunityType::COMMUNITY_TYPE_PRIVATE) {
        $isPrivateCommunity = true;
    } else {
    }
    ?>

    <?php $isCreatorCommunity = ($community->created_by == \Yii::$app->user->id) && !\Yii::$app->user->can("ADMIN"); ?>
    <?php // ---------  IS ACTIVE PARTICIPANT  --------
    ?>
    <?php if ($isSigned) : ?>
        <?php if (!$isCreatorCommunity) { ?>
            <small>
                <?= Module::t('amoscommunity', 'Sei iscritto alla community come') . ' ' . Module::t('amoslayout', "{$community->getRoleByUser()}") . ' | ' ?>
                <a class="text-danger ml-4" href="<?= Url::to(['/community/community/elimina-m2m', 'id' => $community->id, 'targetId' => \Yii::$app->user->id, 'redirectAction' => \Yii::$app->request->url]) ?>" title="<?= Module::t('amoscommunity', 'Disiscriviti dalla community') . $community->title ?>">
                    <?= Module::t('amoscommunity', 'disiscriviti') ?>
                </a>
            </small>
        <?php } ?>
        <?php // ---------- IS NOT PARTICIPANT  --------
        ?>
    <?php else : ?>
        <?php if ($userProfile && $userProfile->validato_almeno_una_volta) { ?>
            <?php if ($isOpenCommunity) : ?>
                <a class="btn btn-primary btn-xs my-3 align-self-start" href="<?= Url::to(['/community/community/join-community', 'communityId' => $community->id, 'redirectAction' => Yii::$app->request->url]) ?>" title="<?= Module::t('amoscommunity', 'Iscriviti alla community') ?> <?= $community->title ?>">
                    <?= Module::t('amoscommunity', 'Iscriviti alla community') ?>
                </a>
            <?php elseif ($isPrivateCommunity) : ?>
                <?php if ($isWaitingToSigned) : ?>
                    <div class="button-container w-100 d-flex justify-content-center border-top">
                        <p class="d-flex align-items-end text-muted mt-4">
                            <?= Module::t('amoscommunity', 'Richiesta iscrizione inviata') ?>
                            <a href="javascript::void(0)" class="bi-form-field-tooltip-info m-l-5" data-toggle="tooltip" data-html="true" data-original-title="<?= Module::t('amoscommunity', 'Sei in attesa che un community manager convalidi la richiesta per poter accedere alla community') ?>">
                                <span class="am am-info-outline"></span>
                                <span class="sr-only"><?= Module::t('amoscommunity', 'Sei in attesa che un community manager convalidi la richiesta per poter accedere alla community') ?></span>
                            </a>
                        </p>
                    </div>
                <?php else : ?>
                    <a class="btn btn-primary btn-xs my-3 align-self-start" href="<?= Url::to(['/community/community/join-community', 'communityId' => $community->id, 'redirectAction' => Yii::$app->request->url]) ?>" title="<?= Module::t('amoscommunity', 'Iscriviti alla community') ?> <?= $community->title ?>">
                        <?= Module::t('amoscommunity', 'Iscriviti alla community') ?>
                    </a>
                <?php endif; ?>
            <?php else : ?>
                <?php if ($isWaitingToSigned) : ?>
                    <small>
                        <?= Module::t('amoscommunity', 'Sei stato invitato nella community come') . ' ' . Module::t('amoslayout', "{$community->getRoleByUser()}") . ':' ?>
                        <a class="btn btn-xs btn-success" href="<?= Url::to(['/community/community/join-community', 'communityId' => $community->id, 'accept' => '1', 'redirectAction' => '/community/join/open-join?id=' . $community->id]) ?>" title="<?= Module::t('amoscommunity', 'Accetta invito di iscrizione alla community') . ' ' . $community->title ?>">
                            <?= Module::t('amoscommunity', 'Accetta') ?>
                        </a>
                        <a class="btn btn-xs btn-danger" href="<?= Url::to(['/community/community/join-community', 'communityId' => $community->id, 'accept' => '0', 'redirectAction' => Yii::$app->request->url]) ?>" title="<?= Module::t('amoscommunity', 'Rifiuta invito di iscrizione alla community') . ' ' . $community->title ?>">
                            <?= Module::t('amoscommunity', 'Rifiuta') ?>
                        </a>
                    </small>
                <?php else : ?>
                    <!-- -->
                <?php endif ?>
            <?php endif; ?>
        <?php } else { ?>
            <a class="btn btn-primary btn-xs my-3 align-self-start" disabled="true" href="<?= 'javascript:void(0)' ?>" title="<?= Module::t('amoscommunity', "Devi essere validato per poter effettuare l'iscrizione alla community") ?> <?= $community->title ?>">
                <?= Module::t('amoscommunity', 'Iscriviti alla community') ?>
            </a>
        <?php } ?>

    <?php endif; ?>
<?php endif; ?>