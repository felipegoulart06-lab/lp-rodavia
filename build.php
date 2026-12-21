<?php
// Gera o site estático em /public (pronto para a Vercel). Uso: php build.php [preview]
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
