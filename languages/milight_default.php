<?php

$dictionary = array(
	'MILIGHT_PAGES' => 'Pages:',
	'MILIGHT_PROTOCOL' => 'Protocol:',
	'MILIGHT_PROTOCOL_V1' => 'Old (V1)',
	'MILIGHT_PROTOCOL_V6' => 'New (V6)',
	'MILIGHT_ZONE_CHANNEL' => 'Zone/Channel:',
	'MILIGHT_TYPE_WHITE' => 'White',
	'MILIGHT_TYPE_BRIDGE' => 'Bridge',
	'MILIGHT_LOG_V6' => 'Protocol %s zone %s v6type: %s command: %s value: %s',
	'MILIGHT_LOG_V1' => 'Protocol %s zone %s command: %s value: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
