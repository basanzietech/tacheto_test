<?php
require_once __DIR__ . '/env.php';
require_once __DIR__ . '/helpers.php';

function db() {
  static $pdo = null;
  global $MYSQL_HOST,$MYSQL_PORT,$MYSQL_USER,$MYSQL_PASSWORD,$MYSQL_DATABASE,$MYSQL_CHARSET;
  if ($pdo === null) {
		try {
    $dsn = "mysql:host={$MYSQL_HOST};port={$MYSQL_PORT};dbname={$MYSQL_DATABASE};charset={$MYSQL_CHARSET}";
    $pdo = new PDO($dsn, $MYSQL_USER, $MYSQL_PASSWORD, [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES => false,
    ]);
		} catch (Throwable $e) {
			http_response_code(500);
			render('errors/500', [
				'title' => 'Hitilafu ya Mfumo',
				'message' => 'Haiwezi kuunganishwa na hifadhidata. Tafadhali jaribu tena baadae au wasiliana na msimamizi.',
			]);
			exit;
		}
  }
  return $pdo;
}

function q_one($sql,$params=[]) { $st = db()->prepare($sql); $st->execute($params); $r=$st->fetch(); return $r?:null; }
function q_all($sql,$params=[]) { $st = db()->prepare($sql); $st->execute($params); return $st->fetchAll(); }
function q_run($sql,$params=[]) { $st = db()->prepare($sql); return $st->execute($params); } 