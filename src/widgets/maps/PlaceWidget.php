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

namespace open20\amos\organizzazioni\widgets\maps;

use Yii;
use yii\base\Widget;
use yii\helpers\Html;
use yii\base\Model;
use yii\base\InvalidConfigException;
use yii\web\View;
use open20\amos\organizzazioni\components\OrganizationsPlacesComponents;

class PlaceWidget extends Widget {

    /**
     * @var Model the data model that this widget is associated with.
     */
    public $model;

    /**
     * @var string the model attribute that this widget is associated with.
     */
    public $attribute;

    /**
     * @var string the input name. This must be set if [[model]] and [[attribute]] are not set.
     */
    public $name;

    /**
     * @var string the hasOne relation name in [[model]] for place
     */
    public $placeAlias;

    /**
     * @var float $lat
     */
    public $lat = 41.909986;

    /**
     * @var float $lng
     */
    public $lng = 12.3959155;

    /**
     * @var int $zoom
     */
    public $zoom = 10;
    public $hideOtherLocations = false;

    /**
     * @var array Options of jQuery plugin.
     */
    public $pluginOptions = [];
    public $options = [
        'id' => 'autocomplete'
    ];

    /**
     * @inheritdoc
     * @throws InvalidConfigException
     */
    public function init() {
        //init name
        $this->name = !isset($this->options['name']) ? Html::getInputName($this->model, $this->attribute) : $this->options['name'];

        if (!isset($this->options['id'])) {
            $this->options['id'] = $this->hasModel() ? Html::getInputId($this->model, $this->attribute) : false;
        }
        parent::init();

        PlaceAssets::register($this->view);

        $this->options = array_merge([
            'onFocus' => 'geolocate()'
                ], $this->options);

        $this->pluginOptions = array_merge([
                ], $this->pluginOptions);

        $gpJsLink = 'https://maps.googleapis.com/maps/api/js?' . http_build_query(array(
                    'key' => Yii::$app->params['google-maps']['key'],
                    'libraries' => 'places',
                    'callback' => 'initMaps'
        ));
        $js = <<<JS
var map_{$this->attribute} = null;
var input_{$this->attribute} = null;
var autocomplete_{$this->attribute} = null;
var infowindow_{$this->attribute} = null;
var marker_{$this->attribute} = null;
var geocoder_{$this->attribute} = null;

function initMap_{$this->attribute}() {
    //init map
    map_{$this->attribute} = new google.maps.Map(document.getElementById('map-{$this->attribute}'), {
        center: {lat: {$this->lat}, lng: {$this->lng}},
        zoom: {$this->zoom},
        styles: '{$this->hideOtherLocations}' ? [{
            featureType: "poi",
            elementType: "labels",
            stylers:
                [
                    {
                        visibility: "off"
                    }
                ]
        }] : []
    });

    //init the geocoder
    geocoder_{$this->attribute} = new google.maps.Geocoder;
    
    //bind the input for the autocomplete and put it in the map
    input_{$this->attribute} = document.getElementById('pac-input-{$this->attribute}');
    autocomplete_{$this->attribute} = new google.maps.places.Autocomplete(input_{$this->attribute});
    autocomplete_{$this->attribute}.bindTo('bounds', map_{$this->attribute});
    map_{$this->attribute}.controls[google.maps.ControlPosition.TOP_LEFT].push(input_{$this->attribute});

    infowindow_{$this->attribute} = new google.maps.InfoWindow();
    marker_{$this->attribute} = new google.maps.Marker({
        map: map_{$this->attribute}
    });
    marker_{$this->attribute}.addListener('click', function() {
        infowindow_{$this->attribute}.open(map_{$this->attribute}, marker_{$this->attribute});
    });

    if(document.getElementById('place-id-{$this->attribute}').value){
        var placeId = document.getElementById('place-id-{$this->attribute}').value;
        updateMarkerByPlaceId(placeId, '$this->attribute');
    }

    google.maps.event.addListenerOnce(map_{$this->attribute}, 'idle', function(){
        document.getElementById('map-loader-{$this->attribute}').classList.add("hidden");
        document.getElementById('pac-input-{$this->attribute}').classList.remove("hidden");
    });
    
    autocomplete_{$this->attribute}.addListener('place_changed', function() {
        infowindow_{$this->attribute}.close();
        var place = autocomplete_{$this->attribute}.getPlace();
        if (!place.geometry) {
            return;
        }

        //save the new place value
        document.getElementById('place-id-{$this->attribute}').value = place.place_id;
        updateMarkerInfo('{$this->attribute}', place.place_id, place.geometry.location);

        //update the marker
        marker_{$this->attribute}.setVisible(true);
        updateInfoWindow('{$this->attribute}', place.formatted_address);
    });
    
    addCurrentLocationButton('$this->attribute');
}
JS;

        $this->view->registerJs($js, View::POS_HEAD);

        $this->view->registerJsFile($gpJsLink, [
            'depends' => PlaceAssets::className(),
            'async' => 'async',
            'defe' => 'defe'
        ]);
    }

    /**
     * @return boolean whether this widget is associated with a data model.
     */
    protected function hasModel() {
        return $this->model instanceof Model && $this->attribute !== null;
    }

    /**
     * @inheritdoc
     */
    public function run() {
        //get the place data
        $place_hash_string = $this->model->{$this->placeAlias};

        $place_id = OrganizationsPlacesComponents::getGoogleResponseByPlaceId($place_hash_string, false);

        return
                Html::hiddenInput($this->name, $place_id, [
                    'id' => 'place-id-' . $this->attribute,
                ]) .
                Html::textInput('tmp-pac-input_' . $this->attribute, "", [
                    'id' => 'pac-input-' . $this->attribute,
                    'class' => 'controls hidden'
                ]) .
                Html::tag('div', Yii::t('amosorganizzazioni', 'Caricamento mappa in corso') . "<br /><div id=\"progress-" . $this->attribute . "\" class=\"progress\"><div class=\"progress-bar progress-bar-striped active\" role=\"progressbar\" aria-valuenow=\"100\" aria-valuemin=\"0\" aria-valuemax=\"100\" style=\"width:100%\"></div></div>", [
                    'id' => 'map-loader-' . $this->attribute,
                    'class' => 'map-loader'
                ]) .
                Html::tag('div', null, [
                    'id' => 'map-' . $this->attribute,
                    'class' => 'map',
                    'data' => [
                        'attribute' => $this->attribute
                    ]
        ]);
    }
}
