<?php
ini_set('display_errors',1); error_reporting(E_ALL);
$host="gateway01.ap-northeast-1.prod.aws.tidbcloud.com";
$user="3AJq1SbeREuWGDR.root";
$pass="bx9RrwQdstH2cHfS";
$db="prestashop_db";

echo "Test 1 - MySQLi + SSL (5s timeout):<br>"; flush();
$c=mysqli_init();
mysqli_options($c, MYSQLI_OPT_CONNECT_TIMEOUT, 5);
mysqli_ssl_set($c, NULL, NULL, "/etc/ssl/certs/isrgrootx1.pem", NULL, NULL);
if(@mysqli_real_connect($c,$host,$user,$pass,$db,4000)){ echo "CONNECTED OK"; } else { echo "FAIL: ".mysqli_connect_error()." (".mysqli_connect_errno().")"; }

echo "<br><br>Test 2 - MySQLi NO SSL (5s timeout):<br>"; flush();
$c2=mysqli_init();
mysqli_options($c2, MYSQLI_OPT_CONNECT_TIMEOUT, 5);
if(@mysqli_real_connect($c2,$host,$user,$pass,$db,4000)){ echo "CONNECTED OK"; } else { echo "FAIL: ".mysqli_connect_error()." (".mysqli_connect_errno().")"; }
