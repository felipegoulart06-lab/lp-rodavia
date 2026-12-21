<?php
// Uso em hospedagem PHP (Apache/Nginx). Na Vercel, use a pasta /public gerada por build.php.
require __DIR__.'/site.php';
$s=trim(parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH),'/');
if($s==='inicio'||$s==='index.php'||$s==='index.html'){header('Location: /',true,301);exit;}
$s=$s?:'inicio';
header('Content-Type: text/html; charset=utf-8');
if(!isset($P[$s])){ http_response_code(404); header('X-Robots-Tag: noindex'); echo doc404(); exit; }
header('Cache-Control: public, max-age=0, s-maxage=3600, stale-while-revalidate=86400');
echo doc($s);
