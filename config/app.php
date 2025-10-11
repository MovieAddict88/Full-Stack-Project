<?php
return [
    'name' => 'DocuTrack',
    'base_url' => getenv('APP_BASE_URL') ?: '',
    'timezone' => getenv('APP_TIMEZONE') ?: 'UTC',
    'upload_dir' => realpath(__DIR__ . '/../storage/uploads') ?: __DIR__ . '/../storage/uploads',
    'log_dir' => realpath(__DIR__ . '/../storage/logs') ?: __DIR__ . '/../storage/logs',
    'session_name' => 'doctrack_sess',
    'debug' => getenv('APP_DEBUG') === '1',
];
