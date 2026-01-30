<?php

/**
 * Aria S.p.A.
 * OPEN 2.0
 *
 *
 * @package    open20\amos\admin\events
 * @category   CategoryName
 */

namespace open20\amos\organizzazioni\events;

use Yii;
use yii\base\Event;
use open20\amos\organizzazioni\models\ProfiloUserMm;
use open20\amos\admin\models\UserContact;
use open20\amos\organizzazioni\Module;

/**
 * Class AdminWorkflowEvent
 * @package open20\amos\admin\events
 */
class EventWorkflow {

    /**
     * @param Event $event
     */
    public function afterEnterStatusActive(Event $event) {
        $profileUserMm = $event->data;
        $enable = Module::instance()->automaticAddUserToNetwork;
        if ($enable && $profileUserMm->status = ProfiloUserMm::STATUS_ACTIVE) {

            $allUsers = ProfiloUserMm::find()
                            ->andWhere(['profilo_id' => $profileUserMm->profilo_id])
                            ->andWhere(['<>', 'user_id', $profileUserMm->user_id])
                            ->asArray()->all();
            foreach ($allUsers as $v) {
                $contact = UserContact::find()
                                ->andWhere(['or',
                                    ['user_id' => $v['user_id']],
                                    ['contact_id' => $v['user_id']]
                                ])
                                ->asArray()->one();
                if (!empty($contact) && $contact['status'] != UserContact::STATUS_ACCEPTED) {
                    \Yii::$app->createCommand("update profilo_user_mm set status = '" . UserContact::STATUS_ACCEPTED . "' where id = " . $contact['id'])
                            ->execute();
                } else {
                    \Yii::$app->createCommand("isert into profilo_user_mm (user_id, contact_id, status, created_at, created_by, updated_at, updated_by) "
                                    . " value (" . $profileUserMm->user_id . "," . $v['user_id'] . ", '" . UserContact::STATUS_ACCEPTED . "', now(), " . \Yii::$app->user->id . ", now()," . \Yii::$app->user->id . ");")
                            ->execute();
                }
            }
        }
    }
}
