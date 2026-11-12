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

use open20\amos\core\helpers\Html;
use open20\amos\organizzazioni\Module;
use kartik\widgets\FileInput;
use yii\bootstrap\Modal;

Modal::begin([
    'header' => '<h2>' . Module::t('amosorganizzazioni', '#import_organizations') . '</h2>',
    'size' => Modal::SIZE_LARGE,
    'id' => 'modalImport',
    'footer' => Html::button(
        Module::t('amosorganizzazioni', '#import'),
        [
            'class' => 'btn btn-primary',
            'value' => 'import',
            'type' => 'submit',
            'name' => 'submit-import',
            'id' => 'submitImport'
        ]
    )
]);

$linkDownload = Html::a(Module::t('amosorganizzazioni', '#here'), ['download-import-template']);

echo '<br>' . Module::t('amosorganizzazioni', '#message-import-row-1');
echo '<ol>';
echo '<li>' . Module::t('amosorganizzazioni', '#message-import-row-2', ['linkdownload' => $linkDownload]) . '</li>';
echo '<li>' . Module::t('amosorganizzazioni', '#message-import-row-3') . '</li>';
echo '<li>' . Module::t('amosorganizzazioni', '#message-import-row-4') . '</li>';
echo '<li>' . Module::t('amosorganizzazioni', '#message-import-row-5') . '</li>';
echo '</ol>';

echo '<br><label class="control-label">' . Module::t('amosorganizzazioni', '#upload_file') . '</label>';
echo FileInput::widget([
    'name' => 'import-file',
    'pluginOptions' => [
        'showPreview' => false,
        'showCaption' => true,
        'showRemove' => true,
        'showUpload' => false
    ]
]);

Modal::end();
