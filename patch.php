<?php
$f="/var/www/html/classes/db/DbMySQLi.php";
$c=file_get_contents($f);
if(strpos($c,'function mysqli_ssl_new')===false){
$helper='function mysqli_ssl_new($h,$u,$p,$d,$port=0,$socket=null){ $l=mysqli_init(); mysqli_ssl_set($l,NULL,NULL,"/etc/ssl/certs/isrgrootx1.pem",NULL,NULL); @$l->real_connect($h,$u,$p,$d,$port,$socket,MYSQLI_CLIENT_SSL); return $l; }'."\n";
$c=$helper.$c;
}
$c=str_replace('new mysqli(','mysqli_ssl_new(',$c);
$c=str_replace('new \\mysqli(','mysqli_ssl_new(',$c);
file_put_contents($f,$c);
echo "patched";
