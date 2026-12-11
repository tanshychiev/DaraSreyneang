<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
function respond($status,$data){http_response_code($status);echo json_encode($data,JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE);exit;}
if(($_SERVER['REQUEST_METHOD']??'')!=='GET')respond(405,['ok'=>false]);
$code=$_GET['code']??'';
if(!is_string($code)||!preg_match('/^[A-HJ-NP-Z2-9]{8}$/D',$code))respond(404,['ok'=>false]);
$root=realpath($_SERVER['DOCUMENT_ROOT']??__DIR__)?:__DIR__;
$dir=getenv('WEDDING_WISH_DIR')?:dirname($root).'/wedding-private';
$real=realpath($dir);
if(!$real||$real===$root||str_starts_with($real,$root.DIRECTORY_SEPARATOR))respond(503,['ok'=>false]);
$file=$real.'/guests.csv';
$resolved=realpath($file);
if(!$resolved||!str_starts_with($resolved,$real.DIRECTORY_SEPARATOR)||!is_readable($resolved))respond(503,['ok'=>false]);
$fh=fopen($resolved,'r');if(!$fh)respond(503,['ok'=>false]);
while(($row=fgetcsv($fh,0,',','"',''))!==false){
 if(count($row)<2||!is_string($row[0]))continue;
 if(trim($row[0])===$code){$name=trim($row[1]??'');fclose($fh);if($name!==''&&strlen($name)<=480)respond(200,['ok'=>true,'name'=>$name]);respond(404,['ok'=>false]);}
}
fclose($fh);respond(404,['ok'=>false]);
