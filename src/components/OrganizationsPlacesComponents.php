<?php

/**
 * Aria S.p.A.
 * OPEN 2.0
 *
 * @package   open20\amos\organizzazioni\components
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

namespace open20\amos\organizzazioni\components;

use open20\amos\core\components\PlacesComponents;
use open20\amos\core\models\MapWidgetPlaces;
use open20\amos\organizzazioni\models\OrganizationsPlaces;
use open20\amos\organizzazioni\Module;
use yii\base\InvalidConfigException;
use yii\helpers\Json;
use \Yii;

/**
 * Class OrganizationsPlacesComponents
 * @package open20\amos\organizzazioni\components
 */
class OrganizationsPlacesComponents extends PlacesComponents
{

    public static function getPlace($place_id, $modelClass = MapWidgetPlaces::class) {
        if (!empty($place_id)) {
            $model = Module::instance()->createModel('OrganizationsPlaces')->className();
            $placeObj = $model::find()
                ->where(["place_id" => $place_id])
                ->one();
            return $placeObj;
        }
        return false;
    }


    public static function checkPlace($place_id, $modelClass = MapWidgetPlaces::class) {
        $placeObj = self::getPlace($place_id, $modelClass);
        if (!$placeObj) {
            return self::getGoogleResponseByPlaceId($place_id, true, false, false, $modelClass);
        }
        return true;
    }


    /**
     * @param string $place_id
     * @param bool $trySave
     * @param bool $returnAddress
     * @param bool $formatted
     * @param $modelClass
     * @return bool
     * @throws \yii\base\InvalidConfigException
     */
    public static function getGoogleResponseByPlaceId($place_id, $trySave = true, $returnAddress = false, $formatted = false, $modelClass = MapWidgetPlaces::class) {
        //get the google place key
        $googleMapsApiKey = self::getApiKey();

        if (empty($googleMapsApiKey)) {
            throw new InvalidConfigException("Missing Google PLACE API key");
        }

        $lang = substr(Yii::$app->language, 0, 2);
        $place_id = urlencode($place_id);
        $UrlGeocoder = "https://places.googleapis.com/v1/places/$place_id?languageCode=$lang";
        $client = new \yii\httpclient\Client([
            'transport' => 'yii\httpclient\CurlTransport'
        ]);
        $response = $client->createRequest()
            ->setMethod('GET')
            ->setFormat(\yii\httpclient\Client::FORMAT_JSON)
            ->setUrl($UrlGeocoder)
            ->setHeaders([
                "X-Goog-Api-Key" => $googleMapsApiKey,
                "X-Goog-FieldMask" => "*",
                'Referer' => \Yii::$app->params['platform']['frontendUrl'],
            ])
            ->send();

        if ($response->isOk) {
            $ResultGeocoding = $response->getData();
            if ($trySave) {
                self::saveOrganizationPlace($place_id, $ResultGeocoding, 'place', $modelClass);
            }
            if ($returnAddress) {
                if ($formatted) {
                    return $ResultGeocoding['formattedAddress'];
                } else {
                    return $ResultGeocoding['adrFormatAddress'];
                }
            } else {
                return $place_id;
            }
        } else {
            \Yii::getLogger()->log(print_r($response, 1), \yii\log\Logger::LEVEL_ERROR);
        }

        return false;
    }

    public static function getGoogleResponseByPlaceIdLatLong($place_id, $trySave = true, $modelClass = MapWidgetPlaces::class) {
        //get the google place key
        $googleMapsApiKey = self::getApiKey();

        if (empty($googleMapsApiKey)) {
            throw new InvalidConfigException("Missing Google PLACE API key");
        }

        $lang = substr(Yii::$app->language, 0, 2);
        $place_id = urlencode($place_id);
        $UrlGeocoder = "https://places.googleapis.com/v1/places/$place_id?languageCode=$lang";
        $client = new \yii\httpclient\Client([
            'transport' => 'yii\httpclient\CurlTransport'
        ]);
        $response = $client->createRequest()
            ->setMethod('GET')
            ->setFormat(\yii\httpclient\Client::FORMAT_JSON)
            ->setUrl($UrlGeocoder)
            ->setHeaders([
                "X-Goog-Api-Key" => $googleMapsApiKey,
                "X-Goog-FieldMask" => "*",
                'Referer' => \Yii::$app->params['platform']['frontendUrl'],
            ])
            ->send();

        if ($response->isOk) {
            $ResultGeocoding = $response->getData();
            if ($trySave) {
                self::saveOrganizationPlace($place_id, $ResultGeocoding, 'place', $modelClass);
            }

            if (!empty($ResultGeocoding['location'])) {
                return [$ResultGeocoding['location']['latitude'], $ResultGeocoding['location']['longitude']];
            }
        } else {
            \Yii::getLogger()->log(print_r($response, 1), \yii\log\Logger::LEVEL_ERROR);
        }

        return false;
    }

    /**
     * @param OrganizationsPlaces $placeDataObj
     * @return string
     */
    public static function getGeocodeString($placeDataObj)
    {
        //identifica i parametri per costruire la stringa
        $GeoCoderParams = [];
        if ($placeDataObj->address || $placeDataObj->street_number) {
            $tmp_params = [];

            if ($placeDataObj->address) {
                $tmp_params[] = $placeDataObj->address;
            }

            if ($placeDataObj->address && $placeDataObj->street_number) {
                $tmp_params[] = $placeDataObj->street_number;
            }

            $GeoCoderParams[] = implode(" ", $tmp_params);
        }

        if ($placeDataObj->postal_code || $placeDataObj->city || $placeDataObj->province) {
            $tmp_params = [];
            if ($placeDataObj->postal_code) {
                $tmp_params[] = $placeDataObj->postal_code;
            }

            if ($placeDataObj->city) {
                $tmp_params[] = $placeDataObj->city;
            }

            if ($placeDataObj->province) {
                $tmp_params[] = $placeDataObj->province;
            }

            $GeoCoderParams[] = implode(" ", $tmp_params);
        }

        if ($placeDataObj->region) {
            $GeoCoderParams[] = $placeDataObj->region;
        }

        if ($placeDataObj->country) {
            $GeoCoderParams[] = $placeDataObj->country;
        }

        return (count($GeoCoderParams) ? implode(", ", $GeoCoderParams) : "");
    }

    public static function getGoogleResponseByGeocodeString($geocodeString, $trySave = false, $modelClass = MapWidgetPlaces::class) {
        //get the google place key
        $googleMapsApiKey = self::getApiKey();

        if (empty($googleMapsApiKey)) {
            throw new InvalidConfigException("Missing Google PLACE API key");
        }

        $UrlGeocoder = "https://places.googleapis.com/v1/places:searchText";

        $client = new \yii\httpclient\Client([
            'transport' => 'yii\httpclient\CurlTransport'
        ]);

        $response = $client->createRequest()
            ->setMethod('POST')
            ->setFormat(\yii\httpclient\Client::FORMAT_JSON)
            ->setData([
                "textQuery" => $geocodeString,
            ])
            ->setUrl($UrlGeocoder)
            ->setHeaders([
                "X-Goog-Api-Key" => $googleMapsApiKey,
                "X-Goog-FieldMask" => "*",
                'Referer' => \Yii::$app->params['platform']['frontendUrl'],
            ])
            ->send();

        if ($response->isOk) {
            $ResultGeocoding = $response->getData();
            if (!empty($ResultGeocoding['places'])) {
                $info = $ResultGeocoding['places'][0];
                $place_id = $info['id'];

                if ($trySave) {
                    self::saveOrganizationPlace($place_id, $info, 'geocode', $modelClass);
                }

                return $place_id;
            }
        } else {
            \Yii::getLogger()->log(print_r($response, 1), \yii\log\Logger::LEVEL_ERROR);
        }

        return false;
    }



    /**
     * @param string $place_id
     * @param array $ResultGeocoding
     * @param string $from
     * @throws \yii\base\InvalidConfigException
     */
    public static function saveOrganizationPlace($place_id, $ResultGeocoding, $from = 'geocode')
    {
        /** @var OrganizationsPlaces $model */
        $model = Module::instance()->createModel('OrganizationsPlaces');
        /** @var OrganizationsPlaces $placeObj */
        $placeObj = $model::find()
            ->where(["place_id" => $place_id])
            ->one();

        if (!$placeObj) {
            $placeObj = Module::instance()->createModel('OrganizationsPlaces');
            $placeObj->place_id = $place_id;
            $placeObj->place_response = Json::encode($ResultGeocoding);
            $placeObj->place_type = "google";

            //get the result
            $googleResult = ($from == 'geocode' ? $ResultGeocoding['results'][0] : $ResultGeocoding['result']);

            $geometry = $googleResult['geometry'];
            if ($geometry) {
                if (isset($geometry['location'])) {
                    $Location = $geometry['location'];

                    if (isset($Location['lat'])) {
                        $placeObj->latitude = (String)$Location['lat'];
                    }
                    if (isset($Location['lng'])) {
                        $placeObj->longitude = (String)$Location['lng'];
                    }
                }
            }

            $address_components = $googleResult['address_components'];
            if ($address_components) {
                foreach ($address_components as $address_component) {
                    if (in_array('country', $address_component['types'])) {
                        $placeObj->country = (String)$address_component['long_name'];
                    }
                    if (!$placeObj->city && in_array('locality', $address_component['types'])) {
                        $placeObj->city = (String)$address_component['short_name'];
                    }
                    if (in_array('administrative_area_level_3', $address_component['types'])) {
                        $placeObj->city = (String)$address_component['short_name'];
                    }
                    if (in_array('administrative_area_level_2', $address_component['types'])) {
                        $placeObj->province = (String)$address_component['short_name'];
                    }
                    if (in_array('administrative_area_level_1', $address_component['types'])) {
                        $placeObj->region = (String)$address_component['short_name'];
                    }
                    if (in_array('street_number', $address_component['types'])) {
                        $placeObj->street_number = (String)$address_component['short_name'];
                    }
                    if (in_array('postal_code', $address_component['types'])) {
                        $placeObj->postal_code = (String)$address_component['short_name'];
                    }
                    if (in_array('route', $address_component['types'])) {
                        $placeObj->address = (String)$address_component['short_name'];
                    }
                }
            }

            if ($placeObj->validate()) {
                $placeObj->detachBehaviors();
                $placeObj->save();
            } else {
                print_r($placeObj->getErrors());
                die();
            }
        }
    }
}
