<?php
require __DIR__.'/utils.php';
start_session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf_token($_POST['csrf_token'] ?? '')) {
	http_response_code(405);
	echo 'Invalid logout request.';
	exit;
}

$_SESSION = [];
session_regenerate_id(true);
session_destroy();
header('Location: index.php');
exit;