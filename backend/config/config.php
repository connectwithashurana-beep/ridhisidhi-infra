<?php
// Database and website address. Change only these 5 values.
require_once 'database.php';

$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'ridhisidhi';
$BASE_URL = 'http://localhost/ridhisidhi/'; // must end with /

$db = new Database($servername, $username, $password, $dbname);
$conn = $db;
