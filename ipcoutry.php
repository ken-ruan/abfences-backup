<?php


function getIpAddress() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}

$clientIP = getIpAddress();

    
require 'geoip2.phar';
use GeoIp2\Database\Reader;

// This creates the Reader object, which should be reused across
// lookups.
$cityDbReader = new Reader('./GeoLite2-City.mmdb');

// Replace "city" with the appropriate method for your database, e.g.,
// "country".
$record = $cityDbReader->city('128.101.101.101');

print($record->country->isoCode . "\n"); // 'US'
print($record->country->name . "\n"); // 'United States'国家
print($record->country->names['zh-CN'] . "\n"); // '美国'

print($record->mostSpecificSubdivision->name . "\n"); // 'Minnesota'地区
print($record->mostSpecificSubdivision->isoCode . "\n"); // 'MN'

print($record->city->name . "\n"); // 'Minneapolis'城市

print($record->postal->code . "\n"); // '55455'

print($record->location->latitude . "\n"); // 44.9733
print($record->location->longitude . "\n"); // -93.2323

print($record->traits->network . "\n"); // '128.101.101.101/32'

function getGeoLocation($ip) {
    try {
           
// This creates the Reader object, which should be reused across
// lookups.
$cityDbReader = new Reader('./GeoLite2-City.mmdb');
// Replace "city" with the appropriate method for your database, e.g.,
// "country".
$record = $cityDbReader->city($ip);
        
        return [
            'country' => $record->country->name,
            'regionName' => $record->mostSpecificSubdivision->name,
            'city' => $record->city->name,
            'postal' => $record->postal->code,
            'latitude' => $record->location->latitude,
            'longitude' => $record->location->longitude
        ];
    } catch (Exception $e) {
        return ['error' => $e->getMessage()];
    }
}

$location = getGeoLocation($clientIP);
print_r($location);

?>
