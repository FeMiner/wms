<?php
	include "../conn/conn.php";

	$backupDir = realpath(__DIR__ . "/sql");
	$fileName = isset($_POST['r_name']) ? basename($_POST['r_name']) : '';

	if ($backupDir === false || !preg_match('/^[A-Za-z0-9_.-]+\.sql$/', $fileName)) {
		echo "<script>alert('Invalid backup file');history.back();</script>";
		exit;
	}

	$filePath = realpath($backupDir . DIRECTORY_SEPARATOR . $fileName);
	if ($filePath === false || strpos($filePath, $backupDir . DIRECTORY_SEPARATOR) !== 0) {
		echo "<script>alert('Invalid backup file');history.back();</script>";
		exit;
	}

	$mysqlstr = "mysql -uroot -phust db_wms<" . escapeshellarg($filePath);
	exec($mysqlstr, $output, $status);
	if ($status !== 0) {
		echo "<script>alert('Restore failed');history.back();</script>";
		exit;
	}
	echo "<script>alert('»Ö¸´³É¹¦');location='../desk.php'</script>";
?>