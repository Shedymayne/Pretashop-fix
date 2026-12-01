<?php
include "/tmp/patch.php";
$f="/var/www/html/classes/db/DbMySQLi.php";
$c=file_get_contents($f);
echo "HAS_PATCH: ".(strpos($c,'mysqli_ssl_new')!==false?"YES":"NO")."<br><br>";
$i=strpos($c,'function connect');
echo "<pre>".htmlspecialchars(substr($c,$i,1200))."</pre>";
