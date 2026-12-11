<?php
// New public guestbook; historical private wishes.jsonl remains private.
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
function reply($status,$data){http_response_code($status);echo json_encode($data,JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE);exit;}
$method=$_SERVER['REQUEST_METHOD']??'';
if(!in_array($method,['GET','POST'],true)){header('Allow: GET, POST');reply(405,['ok'=>false]);}
$root=realpath($_SERVER['DOCUMENT_ROOT']??__DIR__)?:__DIR__;
$dir=getenv('WEDDING_WISH_DIR')?:dirname($root).'/wedding-private';
if(!is_dir($dir)&&!@mkdir($dir,0700,true)&&!is_dir($dir))reply(503,['ok'=>false]);
$real=realpath($dir);
if(!$real||$real===$root||str_starts_with($real,$root.DIRECTORY_SEPARATOR))reply(503,['ok'=>false]);
$file=$real.'/public-wishes.jsonl';
function wishes($file){
    if(!file_exists($file))return [];
    $fh=@fopen($file,'r');if(!$fh)reply(503,['ok'=>false]);
    if(!flock($fh,LOCK_SH)){fclose($fh);reply(503,['ok'=>false]);}
    $items=[];
    while(($line=fgets($fh))!==false){
        $entry=json_decode($line,true);
        if(is_array($entry)&&is_string($entry['name']??null)&&is_string($entry['message']??null)){
            $items[]=['name'=>$entry['name'],'message'=>$entry['message']];
        }
    }
    flock($fh,LOCK_UN);fclose($fh);return array_reverse($items);
}
if($method==='GET')reply(200,['ok'=>true,'wishes'=>wishes($file)]);
if((int)($_SERVER['CONTENT_LENGTH']??0)>16000)reply(413,['ok'=>false]);
$body=json_decode(file_get_contents('php://input',false,null,0,16001),true);
if(!is_array($body)||!empty($body['website'])||($body['public']??false)!==true)reply(400,['ok'=>false]);
$name=trim(is_string($body['name']??null)?$body['name']:'');
$message=trim(is_string($body['message']??null)?$body['message']:'');
if($name===''||$message===''||strlen($name)>480||strlen($message)>4000)reply(400,['ok'=>false]);
$entry=json_encode(['name'=>$name,'message'=>$message,'received_at'=>gmdate('c')],JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE);
if(@file_put_contents($file,$entry.PHP_EOL,FILE_APPEND|LOCK_EX)===false)reply(503,['ok'=>false]);
@chmod($file,0600);
reply(200,['ok'=>true,'wishes'=>wishes($file)]);
