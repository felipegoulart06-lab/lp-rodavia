<?php
// Gera o site estático em /public (pronto para a Vercel). Uso: php build.php [preview] [ghpages=/nome-do-repo]
// ghpages=/repo gera /ghpages (arquivos soltos na raiz + .nojekyll) com links ajustados para github.io/repo/
require __DIR__.'/site.php';
$out=__DIR__.'/public'; @mkdir($out,0777,true);
foreach($P as $slug=>$m){ file_put_contents($out.'/'.($slug=='inicio'?'index':$slug).'.html', doc($slug)); }
file_put_contents($out.'/404.html', doc404());
$x='<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
foreach($P as $slug=>$m){ $x.='  <url><loc>'.$C['site'].($slug=='inicio'?'/':'/'.$slug).'</loc><lastmod>'.date('Y-m-d').'</lastmod><changefreq>'.($slug=='inicio'?'weekly':'monthly').'</changefreq><priority>'.($slug=='inicio'?'1.0':'0.8').'</priority></url>'."\n"; }
file_put_contents($out.'/sitemap.xml',$x.'</urlset>'."\n");
file_put_contents($out.'/robots.txt',"User-agent: *\nAllow: /\nSitemap: ".$C['site']."/sitemap.xml\n");
if(in_array('preview',$argv)){ $PREVIEW=true; file_put_contents(__DIR__.'/preview.html', preview()); }
echo "OK: ".count($P)." páginas em /public\n";

foreach($argv as $a){ if(strpos($a,'ghpages=')===0){
  $base=rtrim(substr($a,8),'/'); $gh=__DIR__.'/ghpages'; @mkdir($gh,0777,true);
  $fix=function($h)use($base){ return preg_replace_callback('#(href|src)="/([^"/\#?][^"]*|)"#',function($m)use($base){
    $p=$m[2]; preg_match('#^([^\#?]*)(.*)$#',$p,$mm); $path=$mm[1]; $rest=$mm[2];
    if($path==='') return $m[1].'="'.$base.'/'.$rest.'"';
    if(preg_match('#\.(xml|txt|webp|png|jpg|jpeg|svg|ico|css|js)$#',$path)) return $m[1].'="'.$base.'/'.$path.$rest.'"';
    return $m[1].'="'.$base.'/'.$path.'.html'.$rest.'"'; },$h); };
  foreach(glob($out.'/*.html') as $f){ file_put_contents($gh.'/'.basename($f), $fix(file_get_contents($f))); }
  copy($out.'/sitemap.xml',$gh.'/sitemap.xml'); copy($out.'/robots.txt',$gh.'/robots.txt'); file_put_contents($gh.'/.nojekyll','');
  echo "OK: GitHub Pages em /ghpages (base $base)\n"; } }
