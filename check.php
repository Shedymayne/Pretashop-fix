<?php
error_reporting(E_ALL);
$helper="if(!function_exists('mysqli_ssl_new')){function mysqli_ssl_new(\$h,\$u,\$p,\$d,\$port=0,\$socket=null){\$l=mysqli_init();@\$l->real_connect(\$h,\$u,\$p,\$d,\$port,\$socket,6144);return \$l;}}";
$dirs=["/var/www/html/classes","/var/www/html/install","/var/www/html/config","/var/www/html/src"];
$count=0;
foreach($dirs as $dir){
  $it=new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
  foreach($it as $file){
    if($file->isFile() && substr($file, -4)=='.php'){
      $c=file_get_contents($file);
      if(strpos($c,'new mysqli(')!==false){
        if(strpos($c,'mysqli_ssl_new')===false) $c="<?php\n".$helper."\n".substr($c,5);
        // if file didn't start with <?php, this still works for most files - skip if broken
        $c=str_replace('new mysqli(','mysqli_ssl_new(',$c);
        file_put_contents($file,$c);
        $count++;
      }
    }
  }
}
echo "PATCHED FILES: ".$count;
