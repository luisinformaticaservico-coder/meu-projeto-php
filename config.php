<?php
date_default_timezone_set('America/Sao_Paulo');

$appName = getenv('APP_NAME') ?: ($_ENV['APP_NAME'] ?? 'Bom Demais Marmitaria');
$whatsappNumber = getenv('WHATSAPP_NUMBER') ?: ($_ENV['WHATSAPP_NUMBER'] ?? '5511970141821'); // DDI + DDD + Número (só números)
