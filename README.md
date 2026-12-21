# Site Autogestão Rodavia

1. Edite `site.php` (topo): `site` (domínio final), e-mail, textos, planos.
2. Gere o site: `php build.php` -> cria `/public` (7 páginas + sitemap.xml + robots.txt + 404).
3. Vercel: `vercel --prod` na pasta do projeto, com Output Directory = `public` (Framework: Other, sem build command), ou envie a pasta `public` por Git.
4. Depois do deploy, envie `https://SEU-DOMINIO/sitemap.xml` no Google Search Console.
Hospedagem com PHP: use `index.php` + `.htaccess` direto.
