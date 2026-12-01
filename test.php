<?php
$host="gateway01.ap-northeast-1.prod.aws.tidbcloud.com";
$user="3AJq1SbeREuWGDR.root";
$pass="bx9RrwQdstH2cHfS";
$db="prestashop_db";
echo "Test 1 - MySQLi + SSL:<br>";
$c=mysqli_init();
mysqli_ssl_set($c, NULL, NULL, "/etc/ssl/certs/isrgrootx1.pem", NULL, NULL);
if(@mysqli_real_connect($c,$host,$user,$pass,$db,4000)){ echo "CONNECTED OK"; } else { echo "FAIL: ".mysqli_connect_error()." (".mysqli_connect_errno().")"; }
echo "<br><br>Test 2 - PDO + SSL:<br>";
try{
  $pdo=new PDO("mysql:host=$host;port=4000;dbname=$db", $user, $pass, [PDO::MYSQL_ATTR_SSL_CA=>"/etc/ssl/certs/isrgrootx1.pem"]);
  echo "CONNECTED OK";
}catch(Exception $e){ echo "FAIL: ".$e->getMessage(); }
