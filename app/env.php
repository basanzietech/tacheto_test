<?php
// Basic env
$APP_URL = getenv('APP_URL') ?: '';
$MYSQL_HOST = getenv('MYSQL_HOST') ?: 'localhost';
$MYSQL_PORT = (int)(getenv('MYSQL_PORT') ?: 3306);
$MYSQL_USER = getenv('MYSQL_USER') ?: 'bkxlcxmcen_admin';
$MYSQL_PASSWORD = getenv('MYSQL_PASSWORD') ?: 'Basanzie@2000';
$MYSQL_DATABASE = getenv('MYSQL_DATABASE') ?: 'bkxlcxmcen_tacheto';
$MYSQL_CHARSET = 'utf8mb4';
$UPLOAD_DIR = __DIR__ . '/../public/uploads';
if (!is_dir($UPLOAD_DIR)) @mkdir($UPLOAD_DIR, 0775, true); 