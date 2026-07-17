<?php
$dbPath = dirname(__DIR__) . '/db/ipcam.db';
$konek = new SQLite3($dbPath) or die('Koneksi Gagal! ');


if (!function_exists('db_query')) {
	function db_query($konek, $sql) {
		return $konek->query($sql);
	}
}

if (!function_exists('db_exec')) {
	function db_exec($konek, $sql) {
		return $konek->exec($sql);
	}
}

if (!function_exists('db_fetch_all')) {
	function db_fetch_all($result, $mode = SQLITE3_ASSOC) {
		$rows = array();
		if ($result) {
			while ($row = $result->fetchArray($mode)) {
				$rows[] = $row;
			}
		}
		return $rows;
	}
}

if (!function_exists('db_fetch_one')) {
	function db_fetch_one($result, $mode = SQLITE3_ASSOC) {
		if (!$result) {
			return false;
		}
		return $result->fetchArray($mode);
	}
}

if (!function_exists('db_free_result')) {
	function db_free_result($result) {
		if ($result instanceof SQLite3Result) {
			$result->finalize();
		}
	}
}
?>
