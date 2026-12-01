<?php
$f="/var/www/html/classes/db/DbMySQLi.php";
$c=file_get_contents($f);
// Replace normal connect with SSL connect
$c=str_replace(
  '@mysqli_connect',
  '@mysqli_init_ssl_connect',
  $c
);
// Add helper function at top if not exists
if(strpos($c,'function mysqli_init_ssl_connect')===false){
  $helper='function mysqli_init_ssl_connect($h,$u,$p,$d,$port){ $l=mysqli_init(); mysqli_ssl_set($l,NULL,NULL,"/etc/ssl/certs/isrgrootx1.pem",NULL,NULL); $ok=@mysqli_real_connect($l,$h,$u,$p,$d,$port,NULL,MYSQLI_CLIENT_SSL); if(!$ok) return false; return $l; }'."\n";
  $c=$helper.$c;
}
file_put_contents($f,$c);
echo "patched";
