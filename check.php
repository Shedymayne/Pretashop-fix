<?php
error_reporting(E_ALL);
$f="/var/www/html/classes/db/DbMySQLi.php";
echo "WRITABLE: ".(is_writable($f)?"YES":"NO")."<br>";
$c=file_get_contents($f);
echo "BEFORE: ".(strpos($c,'mysqli_ssl_new')!==false?"YES":"NO")."<br>";
$helper="function mysqli_ssl_new(\$h,\$u,\$p,\$d,\$port=0,\$socket=null){\$l=mysqli_init();mysqli_ssl_set(\$l,null,null,'/etc/ssl/certs/isrgrootx1.pem',null,null);@\$l->real_connect(\$h,\$u,\$p,\$d,\$port,\$socket,2048);return \$l;}";
$c=$helper."\n".$c;
$c=str_replace('new mysqli(','mysqli_ssl_new(',$c);
$r=file_put_contents($f,$c);
echo "SAVED BYTES: ".$r."<br>";
$c2=file_get_contents($f);
echo "AFTER: ".(strpos($c2,'mysqli_ssl_new')!==false?"YES":"NO")."<br>";
