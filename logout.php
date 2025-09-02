<?php 

require_once 'database.php';
require_once 'auth.php';

$db = (new database())->getConnection();
$auth = new auth($db);

$auth->logout();
header('Location: login.php');
exit;

?>