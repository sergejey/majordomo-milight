<?php

$dictionary = array(
	'MILIGHT_PAGES' => 'Страницы:',
	'MILIGHT_PROTOCOL' => 'Протокол:',
	'MILIGHT_PROTOCOL_V1' => 'Старый (V1)',
	'MILIGHT_PROTOCOL_V6' => 'Новый (V6)',
	'MILIGHT_ZONE_CHANNEL' => 'Зона/Канал:',
	'MILIGHT_TYPE_WHITE' => 'Белый',
	'MILIGHT_TYPE_BRIDGE' => 'Мост',
	'MILIGHT_LOG_V6' => 'Протокол %s зона %s v6type: %s команда: %s значение: %s',
	'MILIGHT_LOG_V1' => 'Протокол %s зона %s команда: %s значение: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
