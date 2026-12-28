<?php

$dictionary = array(
	'MILIGHT_PAGES' => 'Сторінки:',
	'MILIGHT_PROTOCOL' => 'Протокол:',
	'MILIGHT_PROTOCOL_V1' => 'Старий (V1)',
	'MILIGHT_PROTOCOL_V6' => 'Новий (V6)',
	'MILIGHT_ZONE_CHANNEL' => 'Зона/Канал:',
	'MILIGHT_TYPE_WHITE' => 'Білий',
	'MILIGHT_TYPE_BRIDGE' => 'Міст',
	'MILIGHT_LOG_V6' => 'Протокол %s зона %s v6type: %s команда: %s значення: %s',
	'MILIGHT_LOG_V1' => 'Протокол %s зона %s команда: %s значення: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
