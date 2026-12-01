<?php
$f="/var/www/html/classes/db/DbMySQLi.php";
echo "EXISTS: ".(file_exists($f)?"YES":"NO")."<br>";
$c=file_get_contents($f);
echo "HAS_PATCH: ".(strpos($c,'mysqli_init_ssl_connect')!==false?"YES":"NO")."<br><br>";
// Show the connect part
$i=strpos($c,'function connect');
echo "<pre>".htmlspecialchars(substr($c,$i,2000))."</pre>";
