<?php
$f="/var/www/html/classes/db/DbMySQLi.php";
$c=file_get_contents($f);
// remove old CA line
$c=preg_replace("/mysqli_ssl_set.*?;/","",$c);
// change 2048 -> 6144 (skip cert verify)
$c=str_replace(",2048)",",6144)",$c);
$c=str_replace("MYSQLI_CLIENT_SSL","6144",$c);
file_put_contents($f,$c);
echo "FIXED<br>";
echo strpos($c,"6144")!==false ? "FLAG 6144: YES" : "FLAG 6144: NO";
