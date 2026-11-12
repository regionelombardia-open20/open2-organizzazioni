<?php

/**
 * Aria S.p.A.
 * OPEN 2.0
 *
 * @package   open20\amos\organizzazioni\views\profilo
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

use open20\amos\comuni\widgets\helpers\AmosComuniWidget;

/**
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var \open20\amos\core\forms\ActiveForm $form
 * @var open20\amos\organizzazioni\models\ProfiloSedi $modelSedi
 * @var bool $isView
 */

?>

<div class="col-xs-10">
    <?= $form->field($modelSedi, 'address_text')->textInput(['maxlength' => true]) ?>
</div>
<div class="col-xs-2">
    <?= $form->field($modelSedi, 'cap_text')->textInput(['maxlength' => true]) ?>
</div>
<?= AmosComuniWidget::widget([
    'form' => $form,
    'model' => $modelSedi,
    // TODO COUNTRIES DISABLED decommentare la sezione della nazione se si devono abilitare le nazioni nell'indirizzo
//    'nazioneConfig' => [
//        'attribute' => 'country_id',
//        'class' => 'col-lg-4 col-sm-4'
//    ],
    'provinciaConfig' => [
        'attribute' => 'province_id',
        'class' => 'col-lg-4 col-sm-4'
    ],
    'comuneConfig' => [
        'attribute' => 'city_id',
        'class' => 'col-lg-4 col-sm-4'
    ]
]); ?>
