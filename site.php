<?php
// ===== CONFIG =====
$C=['nome'=>'Autogestão Rodavia','site'=>'https://sistema.rodavia.com.br','app'=>'https://autogestao.rodavia.com.br','whats'=>'5547991237643','fone'=>'(47) 9 9123-7643','tel'=>'+5547991237643','email'=>'contato@rodavia.com.br',
'logo'=>'https://pub-5bc586d6a24046319e70a4e90c3e2c07.r2.dev/imagens/plataforma/marca/83eaecc8c572775a38c50fa6f95ea7db.webp',
'img'=>'https://pub-5bc586d6a24046319e70a4e90c3e2c07.r2.dev/imagens/bfc65fcc-b305-4a1a-be9f-8957eb3dcf9e/veiculos/0db74362bb5916d6e4e1c39437c7eac1.webp'];
$PREVIEW=false;
function e($s){return htmlspecialchars($s,ENT_QUOTES,'UTF-8');}
function u($s){global $PREVIEW;return $PREVIEW?'#'.$s:($s=='inicio'?'/':'/'.$s);}
function wa($t='Olá! Quero conhecer o Autogestão Rodavia para minha loja.'){global $C;return 'https://wa.me/'.$C['whats'].'?text='.rawurlencode($t);}
function ic($d){return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="'.e($d).'"/></svg>';}
$P=[
'inicio'=>['Sistema para Loja de Carros e Revenda | Autogestão Rodavia','Sistema de gestão para lojas de carros: estoque, clientes, vendas, financiamentos, comissões, relatórios e site da loja. Planos a partir de R$ 29,90 por mês.','Início'],
'recursos'=>['Recursos do Sistema para Revenda de Veículos | Rodavia','Veja os recursos: controle de estoque de veículos, clientes, vendas, financiamentos, comissões, relatórios, Tabela FIPE e simulador de financiamento.','Recursos'],
'como-funciona'=>['Como Funciona o Sistema para Loja de Carros | Rodavia','Entenda em poucos passos como começar: crie a conta, cadastre o estoque, registre clientes e vendas e acompanhe os relatórios da sua revenda.','Como funciona'],
'site-da-loja'=>['Site para Loja de Carros com Estoque Integrado | Rodavia','Cada loja recebe um site com estoque, filtros, busca e WhatsApp, ligado ao mesmo cadastro do painel. Mais visitas e mais contatos para a sua revenda.','Site da loja'],
'planos'=>['Planos e Preços do Sistema para Loja de Carros | Rodavia','Plano Básico por R$ 29,90 e plano Pró por R$ 39,90 ao mês. Compare limites de veículos, funcionários, Tabela FIPE e integrações.','Planos'],
'duvidas'=>['Dúvidas sobre Sistema para Revenda de Carros | Rodavia','Tire dúvidas sobre preços, planos, site da loja, comissões, financiamentos e suporte. Guia para escolher o melhor sistema para loja de carros.','Dúvidas'],
'contato'=>['Contato e WhatsApp | Autogestão Rodavia','Fale com a equipe do Autogestão Rodavia pelo WhatsApp (47) 9 9123-7643 ou por e-mail e conheça o sistema na sua loja de veículos.','Contato'],
];
$mods=[
['Controle de estoque','Fotos, placa, km, preço e situação de cada veículo.','M5 17h14M6 17l1.5-6h9L18 17M7 17v2M17 17v2',['Fotos, placa, quilometragem e preço','Busca por marca, modelo ou placa','Situação: disponível, reservado ou vendido','Limite de 5 veículos no Básico e 30 no Pró'],'O estoque é o coração da revenda. Com tudo no painel, o vendedor responde o cliente na hora e a loja enxerga o que está parado.'],
['Clientes e funil','Cadastro de clientes e acompanhamento de cada negociação.','M16 11a4 4 0 1 0-8 0M4 20c0-4 4-6 8-6s8 2 8 6',['Nome, telefone, cidade e e-mail','Origem do contato (site, WhatsApp, indicação)','Funil para não esquecer nenhum lead','Busca rápida por nome ou telefone'],'Saber de onde vem cada cliente mostra onde vale investir. O funil mantém a equipe organizada e o retorno em dia.'],
['Painel de vendas','Registre vendas por forma de pagamento e período.','M6 7h12l-1 12H7L6 7zM9 7a3 3 0 0 1 6 0',['Venda à vista, financiada ou com troca','Filtro por período e forma de pagamento','Veículo baixado do estoque automaticamente','Histórico completo de cada cliente'],'Fechar o mês deixa de ser uma caça a papéis. Cada venda fica registrada com data, valor e forma de pagamento.'],
['Financiamentos e simulador','Propostas por banco, parcelas e situação.','M3 10l9-6 9 6M5 10v8M9 10v8M15 10v8M19 10v8M3 20h18',['Banco, número e valor das parcelas','Situação: em análise, aprovado e outras','Simulador para apresentar opções ao cliente','Cliente e veículo ligados à proposta'],'A maior parte das vendas de seminovos passa por financiamento. Centralizar as propostas evita perder prazo e cliente.'],
['Funcionários e comissões','Equipe cadastrada, comissão por vendedor e ranking.','M8 4h8v6a4 4 0 0 1-8 0V4zM12 14v4M8 20h8',['Cargo, perfil de acesso e percentual de comissão','Ranking de vendas do mês','Relatório de comissões por período','Até 3 funcionários no plano Pró'],'Comissão calculada pelo sistema acaba com a dúvida no fim do mês e motiva a equipe com um ranking claro.'],
['Relatórios','Estoque, vendas, lucro estimado e comissões.','M5 20V10M11 20V4M17 20v-7',['Estoque atual com placa, km e preço','Vendas e lucro estimado no período','Exportação em CSV e PDF','Visão de financiamentos em andamento'],'Decidir com números muda o resultado da loja. Os relatórios mostram o que vende, quanto sobra e onde ajustar.'],
['Financeiro e Tabela FIPE','Controle financeiro e consulta de preços de mercado.','M12 3v18M16 7H10a3 3 0 0 0 0 6h4a3 3 0 0 1 0 6H8',['Controle financeiro da loja','API da Tabela FIPE no plano Pró','Preço de compra e venda mais seguro','Base para calcular o lucro estimado'],'Com a Tabela FIPE na mão, você avalia melhor na compra e precifica com segurança na venda.'],
['Site e integrações','Site da loja ligado ao estoque do painel.','M3 12a9 9 0 1 0 18 0 9 9 0 0 0-18 0M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18',['Site com estoque, filtros e busca','Botões de WhatsApp, Instagram e e-mail','Domínio próprio da loja','Integrações no plano Pró'],'O carro cadastrado no painel aparece no site sem retrabalho, pronto para ser encontrado no Google.'],
];
$steps=[['Crie a conta da loja','Informe os dados da loja. O painel e o site são criados automaticamente.'],['Configure sua equipe','No plano Pró, cadastre vendedores e defina a comissão de cada um.'],['Cadastre o estoque','Adicione veículos com fotos e preço. Eles aparecem no site na hora.'],['Atenda e venda','Registre clientes, simule financiamentos e feche vendas pelo painel.'],['Acompanhe os resultados','Veja vendas, lucro estimado e comissões nos relatórios, em CSV ou PDF.']];
$plans=[
['Básico','Para começar a organizar a loja','R$ 29,90',['Cadastre até 5 veículos','Cadastre clientes','Painel de vendas','Obtenha relatórios','Controle financeiro','Simule financiamentos','-API Tabela FIPE','-Integrações','-Cadastro de funcionários'],false],
['Pró','Completo, com FIPE, integrações e equipe','R$ 39,90',['Cadastre até 30 veículos','Cadastre clientes','Painel de vendas','Obtenha relatórios','Controle financeiro','Simule financiamentos','API Tabela FIPE','Integrações','Cadastre até 3 funcionários'],true],
];
$faq=[
['O que é o Autogestão Rodavia?','É um sistema online para lojas de carros e revendas de seminovos. Reúne estoque, clientes, vendas, financiamentos, equipe, relatórios e o site da loja em um só painel.'],
['Quanto custa o sistema para loja de carros?','O plano Básico custa R$ 29,90 por mês, com até 5 veículos. O Pró custa R$ 39,90 por mês e inclui até 30 veículos, Tabela FIPE, integrações e até 3 funcionários.'],
['O sistema já vem com site para a minha loja?','Sim. Ao criar o cadastro, a loja recebe um site com seu estoque, filtros, busca e botões de WhatsApp. Ele entra no ar depois que você cadastra o domínio.'],
['Preciso instalar algum programa?','Não. Funciona no navegador, no computador ou no celular.'],
['Consigo controlar as comissões dos vendedores?','Sim. No plano Pró cada funcionário tem seu percentual de comissão, e o painel mostra o ranking do mês e o relatório de comissões.'],
['Posso controlar financiamentos de clientes?','Sim. Registre cliente, veículo, banco, parcelas e situação da proposta, como "em análise". Há também um simulador de financiamento.'],
['Qual a diferença entre o plano Básico e o Pró?','O Pró libera até 30 veículos, API da Tabela FIPE, integrações e cadastro de até 3 funcionários. O Básico atende até 5 veículos com painel de vendas, relatórios e controle financeiro.'],
['O sistema serve para revenda de seminovos e multimarcas?','Sim. Serve para lojas de seminovos, multimarcas, revendas e pequenas concessionárias que precisam controlar estoque e vendas.'],
['Posso exportar meus dados?','Sim. Os relatórios exportam estoque e vendas em CSV e o estoque em PDF.'],
['Como funciona o suporte?','A equipe acessa a sua loja em modo de suporte para resolver dúvidas e ajustar cadastros com você. Fale pelo WhatsApp (47) 9 9123-7643.'],
['Posso usar meu próprio domínio no site?','Sim. O site entra no ar assim que o domínio da loja é cadastrado nas integrações.'],
['O sistema funciona no celular?','Sim. O painel e o site da loja se adaptam a celular, tablet e computador.'],
];
$slides=[
['Veículos','Estoque completo com foto, placa, preço e situação. Busque por marca, modelo ou placa em segundos.',['Veículo','Ano','Placa','Preço','Situação'],[['Volkswagen T-Cross 1.4 TSI','2024','ABC1E32','R$ 85.900,00','DISPONÍVEL|g'],['Honda Civic EXL','2021','BRA2E19','R$ 112.500,00','RESERVADO|b'],['Jeep Compass Longitude','2022','QWE4R56','R$ 139.900,00','DISPONÍVEL|g']]],
['Clientes','Cadastro com telefone, cidade e origem do contato, mais o funil de negociação.',['Nome','Telefone','Cidade','Origem'],[['Marcos Silva','(47) 99999-0000','Balneário Camboriú','Site|b'],['Ana Pereira','(47) 98888-0000','Itajaí','WhatsApp|g'],['Rafael Costa','(47) 97777-0000','Camboriú','Indicação|b']]],
['Vendas','Cada venda com forma de pagamento, filtrada por período para fechar o mês sem planilha.',['Data','Veículo','Pagamento','Valor'],[['10/12/2026','Honda Civic EXL','Financiado','R$ 112.500,00'],['12/12/2026','VW T-Cross','À vista','R$ 85.900,00'],['15/12/2026','Jeep Compass','Troca + entrada','R$ 139.900,00']]],
['Financiamentos','Banco, parcelas e situação de cada proposta, da análise até a aprovação.',['Cliente','Veículo','Banco','Parcela','Situação'],[['Marcos Silva','VW T-Cross','Banco BMW','48x R$ 1.626,78','EM ANÁLISE|b'],['Ana Pereira','Honda Civic','Banco do Brasil','36x R$ 2.310,00','APROVADO|g']]],
['Funcionários','Equipe, comissão de cada vendedor e ranking do mês.',['Nome','Cargo','Perfil','Comissão','Situação'],[['Carla Souza','Vendedora','Vendedor','1,50%','ATIVO|g'],['Diego Lima','Gerente','Administrador','0,50%','ATIVO|g']]],
['Relatórios','Estoque, vendas, lucro estimado e comissões do período, com exportação.',['Relatório','Período','Exportar'],[['Estoque atual','01/12 a 19/12','CSV|PDF'],['Vendas no período','01/12 a 19/12','CSV|g'],['Lucro estimado','01/12 a 19/12','Ver|b']]],
];
$segs=[['Lojas de seminovos','Estoque rotativo, preço e tempo de pátio em um só lugar.'],['Revendas multimarcas','Várias marcas e modelos organizados com filtros e busca rápida.'],['Concessionárias pequenas','Equipe de vendas, comissões e relatórios gerenciais sem complicação.'],['Lojistas autônomos','Comece com até 5 veículos por R$ 29,90 e cresça no seu ritmo.'],['Grupos com várias lojas','Cada unidade com painel, site e acesso próprios.']];
$cmp=[['Estoque atualizado em tempo real','Não','Sim'],['Site da loja com o estoque','Não','Sim'],['Comissões calculadas','Manual','Automático'],['Controle de financiamentos','Disperso','Centralizado'],['Relatórios em CSV e PDF','Manual','Em 1 clique'],['Consulta à Tabela FIPE','Fora do sistema','Dentro do painel (Pró)'],['Acesso pelo celular','Limitado','Sim']];
$spages=[['Home','Banner, busca e vitrine do estoque.'],['Estoque','Todos os veículos com filtros por ano, preço, câmbio e combustível.'],['Avaliação','Formulário para o cliente pedir a avaliação do usado.'],['Financiamento','Página para captar interessados em financiar.'],['Empresa','Apresente a história e o endereço da sua loja.'],['Contato','Telefone, WhatsApp, e-mail e redes sociais.']];

// ===== PARTES =====
function hd($ey,$h,$l='',$c=false){return '<div class="hd'.($c?' c':'').'"><span class="ey">'.e($ey).'</span><h2>'.e($h).'</h2>'.($l?'<p class="lead">'.e($l).'</p>':'').'</div>';}
function car($items,$cls='',$auto=0,$tx=false,$dots=true){$n=count($items);$k=0;$lb=$cls=='herocar'?'Destaques':($cls=='multi'?'Lista de itens':'Recursos do sistema');$h='<div class="car '.$cls.'"'.($auto?' data-auto="'.$auto.'"':'').' role="region" aria-roledescription="carrossel" aria-label="'.e($lb).'"><div class="ct">';foreach($items as $i){$k++;$h.='<div class="ci" role="group" aria-roledescription="slide" aria-label="'.$k.' de '.$n.'" data-t="'.e($i[0]).'">'.$i[1].'</div>';}$h.='</div>';if($dots&&$tx)$h.='<div class="cd tx"></div>';$h.='<div class="cn"><button type="button" class="pv" aria-label="Anterior">‹</button>'.($dots&&!$tx?'<div class="cd"></div>':'').'<button type="button" class="nx" aria-label="Próximo">›</button></div></div>';return $h;}
function win($s){$h='<div class="win"><div class="dots"><i></i><i></i><i></i></div><table><thead><tr>';foreach($s[2] as $x)$h.='<th>'.e($x).'</th>';$h.='</tr></thead><tbody>';foreach($s[3] as $r){$h.='<tr>';foreach($r as $c){$x=explode('|',$c);if(isset($x[1])&&strlen($x[1])==1)$h.='<td><span class="tg '.($x[1]=='b'?'b':'').'">'.e($x[0]).'</span></td>';elseif(isset($x[1]))$h.='<td><span class="tg b">'.e($x[0]).'</span> <span class="tg">'.e($x[1]).'</span></td>';else $h.='<td>'.e($c).'</td>';}$h.='</tr>';}return $h.'</tbody></table></div>';}
function slides(){global $slides;$it=[];foreach($slides as $s)$it[]=[$s[0],'<div class="sl"><div><h3>'.e($s[0]).'</h3><p>'.e($s[1]).'</p><a class="btn" href="'.e(wa()).'">Quero ver no meu negócio</a></div>'.win($s).'</div>'];return '<div class="sld">'.car($it,'',6500,true).'</div>';}
function plancards(){global $plans;$h='<div class="grid g2">';foreach($plans as $p){$h.='<article class="pt'.($p[4]?' hot':'').'"><h3>'.e($p[0]).'</h3><p>'.e($p[1]).'</p><div class="pr">'.e($p[2]).'<small>/mês</small></div><ul class="chk">';foreach($p[3] as $i)$h.='<li'.($i[0]=='-'?' class="no"':'').'>'.e(ltrim($i,'-')).'</li>';$h.='</ul><a class="btn'.($p[4]?'':' o').'" href="'.e(wa('Olá! Quero contratar o plano '.$p[0].' do Autogestão Rodavia.')).'">Contratar '.e($p[0]).'</a></article>';}return $h.'</div>';}
function faqs($n=99){global $faq;$h='';foreach(array_slice($faq,0,$n) as $f)$h.='<details><summary>'.e($f[0]).'</summary><p>'.e($f[1]).'</p></details>';return $h;}
function ibox($m,$link=true){return '<article class="ib"><div class="ic">'.ic($m[2]).'</div><h3>'.e($m[0]).'</h3><p>'.e($m[1]).'</p></article>';}
function banner($h1,$sub,$cur){return '<section class="pb"><div class="w"><nav class="bc" aria-label="Breadcrumb"><a href="'.u('inicio').'">Início</a><span>/</span><span>'.e($cur).'</span></nav><h1>'.e($h1).'</h1><p>'.e($sub).'</p></div></section>';}
function cta(){return '<section class="cta"><div class="w"><div><h2>Pronto para organizar a sua loja de veículos?</h2><p>Fale com a equipe e veja o Autogestão Rodavia funcionando com o seu estoque.</p></div><div class="bt"><a class="btn" href="'.e(wa()).'">Chamar no WhatsApp</a><a class="btn o" href="'.u('planos').'">Ver planos</a></div></div></section>';}
function stats(){return '<section class="st"><div class="w"><div><b><span data-n="8">8</span></b><span>módulos em um painel</span></div><div><b>R$ <span data-n="29">29</span>,90</b><span>plano a partir de/mês</span></div><div><b><span data-n="30">30</span></b><span>veículos no plano Pró</span></div><div><b><span data-n="100">100</span>%</b><span>online, no PC e celular</span></div></div></section>';}
function sitemock(){global $C;return '<div class="site" role="img" aria-label="Exemplo de site de loja de carros gerado pelo sistema"><div class="top">PREMIUM MOTORS</div><div class="ban"><img src="'.e($C['img']).'" alt="" loading="lazy" onerror="this.remove()"><span>Seu próximo carro está neste estoque.</span></div><div class="car2"><b>Volkswagen T-Cross</b>2024 · 44.066 km · Automático<br><strong>R$ 85.900,00</strong></div></div>';}

// ===== PÁGINAS =====
function p_inicio(){global $C,$mods,$steps,$segs,$cmp;ob_start();?>
<section class="hero"><?php
$h1='<div class="hs h1s"><div class="w g"><div><span class="ey">Sistema de gestão para revenda de veículos</span><h1>Sistema para loja de carros: estoque, vendas e site no mesmo painel</h1><p class="lead">Organize estoque, clientes, financiamentos e comissões. A sua loja ainda recebe um site pronto para vender mais.</p><div class="bt"><a class="btn" href="'.e(wa()).'">Quero testar na minha loja</a><a class="btn o" href="'.u('recursos').'">Ver recursos</a></div></div><div class="mock" role="img" aria-label="Painel do Autogestão Rodavia"><div class="dots"><i></i><i></i><i></i></div><div class="ph"><img src="'.e($C['img']).'" alt="Volkswagen T-Cross 2024 no estoque do sistema" width="560" height="300" fetchpriority="high" onerror="this.style.display=\'none\'"><em>Volkswagen T-Cross · R$ 85.900</em></div><div class="row"><div class="kp"><span>Em estoque</span><b>24</b></div><div class="kp"><span>Vendas no mês</span><b>11</b></div><div class="kp"><span>Financiamentos</span><b>6</b></div></div></div></div></div>';
$h2='<div class="hs h2s"><div class="w g"><div><span class="ey">Site da loja incluso</span><p class="h2">Seu estoque no Google, com site próprio e WhatsApp</p><p class="lead">Cadastrou o veículo no painel? Ele já aparece no site da loja, com foto, preço e filtros.</p><div class="bt"><a class="btn" href="'.u('site-da-loja').'">Conhecer o site</a></div></div>'.sitemock().'</div></div>';
$h3='<div class="hs h3s"><div class="w g"><div><span class="ey">A partir de R$ 29,90 por mês</span><p class="h2">Planos simples para lojas de todos os tamanhos</p><p class="lead">Básico para começar, Pró com Tabela FIPE, integrações e equipe de vendas.</p><div class="bt"><a class="btn" href="'.u('planos').'">Comparar planos</a></div></div><div class="pk"><b>Pró</b><span>R$ 39,90<small>/mês</small></span><ul><li>Até 30 veículos</li><li>API Tabela FIPE</li><li>Integrações</li><li>Até 3 funcionários</li></ul></div></div></div>';
echo car([['',$h1],['',$h2],['',$h3]],'herocar',7000);?></section>
<?= stats() ?>
<section class="s"><div class="w two"><div><?= hd('Sobre o sistema','O sistema de gestão que a sua loja de carros precisava','O Autogestão Rodavia nasceu para lojas de veículos que querem sair da planilha sem complicação.') ?><p class="tx">Em um único painel você controla o estoque, atende clientes, registra vendas, acompanha financiamentos e paga comissões. Tudo funciona no navegador, no computador ou no celular, sem instalar nada.</p><ul class="chk"><li>Painel simples, feito para o dia a dia da revenda</li><li>Site da loja ligado ao mesmo cadastro</li><li>Relatórios em CSV e PDF</li><li>Suporte da equipe pelo WhatsApp</li></ul><a class="btn" href="<?= u('como-funciona') ?>">Como funciona</a></div><?= sitemock() ?></div></section>
<section class="s alt"><div class="w"><?= hd('Recursos','Tudo para vender e controlar a sua revenda de veículos','Do primeiro contato até o relatório de lucro, cada etapa tem seu lugar.',true) ?><div class="grid g4"><?php foreach($mods as $m) echo ibox($m); ?></div><p class="c" style="margin-top:40px"><a class="btn" href="<?= u('recursos') ?>">Ver todos os recursos</a></p></div></section>
<section class="s"><div class="w"><?= hd('Plataforma por dentro','Veja o sistema funcionando, tela por tela','Use as abas, as setas ou deslize. Os dados mostrados são de exemplo.',true) ?><?= slides() ?></div></section>
<section class="s alt"><div class="w"><?= hd('Para quem é','Software para revenda de veículos de todos os tamanhos','',true) ?><?php $it=[];foreach($segs as $g)$it[]=[$g[0],'<article class="ib"><h3>'.e($g[0]).'</h3><p>'.e($g[1]).'</p></article>'];echo car($it,'multi'); ?></div></section>
<section class="s"><div class="w"><?= hd('Passo a passo','Sua loja funcionando em cinco passos','',true) ?><ol class="tl5"><?php foreach($steps as $k=>$s): ?><li><b><?= $k+1 ?></b><h3><?= e($s[0]) ?></h3><p><?= e($s[1]) ?></p></li><?php endforeach; ?></ol></div></section>
<section class="s alt"><div class="w"><?= hd('Planos','Escolha o plano ideal para a sua loja','Valores mensais. Fale com a equipe para começar.',true) ?><?= plancards() ?></div></section>
<section class="s"><div class="w narrow"><?= hd('Dúvidas','Perguntas frequentes','',true) ?><?= faqs(5) ?><p class="c"><a class="btn o" href="<?= u('duvidas') ?>">Ver todas as dúvidas</a></p></div></section>
<?= cta() ?>
<?php return ob_get_clean();}

function p_recursos(){global $mods;ob_start();echo banner('Recursos do sistema para revenda de veículos','Oito módulos pensados para a rotina de quem vende carro.','Recursos');?>
<?php foreach($mods as $k=>$m): ?><section class="s<?= $k%2?' alt':'' ?>"><div class="w two<?= $k%2?' rev':'' ?>"><div><?= hd('Módulo '.($k+1),$m[0]) ?><p class="tx"><?= e($m[4]) ?></p><ul class="chk"><?php foreach($m[3] as $b): ?><li><?= e($b) ?></li><?php endforeach; ?></ul><a class="btn" href="<?= e(wa('Olá! Quero saber mais sobre '.$m[0].' no Autogestão Rodavia.')) ?>">Quero este recurso</a></div><div class="big"><div class="ic"><?= ic($m[2]) ?></div><b><?= e($m[0]) ?></b><span><?= e($m[1]) ?></span></div></div></section><?php endforeach; ?>
<section class="s"><div class="w"><?= hd('Plataforma por dentro','Conheça as telas do sistema','',true) ?><?= slides() ?></div></section>
<?= cta() ?>
<?php return ob_get_clean();}

function p_como(){global $steps,$cmp;ob_start();echo banner('Como funciona o sistema para loja de carros','Da criação da conta ao primeiro relatório, tudo em poucos passos.','Como funciona');?>
<section class="s"><div class="w"><?= hd('Passo a passo','Comece a usar em minutos','Ao criar o cadastro, a loja já recebe painel e site automaticamente.',true) ?><ol class="tl5"><?php foreach($steps as $k=>$s): ?><li><b><?= $k+1 ?></b><h3><?= e($s[0]) ?></h3><p><?= e($s[1]) ?></p></li><?php endforeach; ?></ol></div></section>
<section class="s alt"><div class="w two"><div><?= hd('Relatórios','Decida com números, não com achismo') ?><p class="tx">Os relatórios mostram o que a loja tem em estoque, o que vendeu no período, o lucro estimado e quanto cada vendedor ganhou de comissão.</p><ul class="chk"><li>Estoque atual com placa, km e preço</li><li>Vendas por período e forma de pagamento</li><li>Lucro estimado das vendas</li><li>Comissões por vendedor</li><li>Exportação em CSV e PDF</li></ul></div><?php global $slides;echo win($slides[5]); ?></div></section>
<section class="s"><div class="w"><?= hd('Comparativo','Planilha ou sistema de gestão para loja de carros?','',true) ?><div class="tb2"><table class="cm"><thead><tr><th>O que você precisa</th><th>Planilha</th><th>Autogestão Rodavia</th></tr></thead><tbody><?php foreach($cmp as $c): ?><tr><td><?= e($c[0]) ?></td><td><?= e($c[1]) ?></td><td><?= e($c[2]) ?></td></tr><?php endforeach; ?></tbody></table></div></div></section>
<?= cta() ?>
<?php return ob_get_clean();}

function p_site(){global $spages,$C;ob_start();echo banner('Site para loja de carros com estoque integrado','Seu estoque na internet, sem retrabalho e sem depender de agência.','Site da loja');?>
<section class="s"><div class="w two"><?= sitemock() ?><div><?= hd('Site incluso','Site da loja pronto, com o mesmo cadastro do painel') ?><p class="tx">Cadastrou o veículo no painel? Ele aparece no site com foto, preço e botão de WhatsApp. O layout é responsivo e abre bem no celular, onde a maioria dos clientes pesquisa.</p><ul class="chk"><li>Filtros por ano, preço, câmbio e combustível</li><li>Busca por veículo</li><li>Botões de WhatsApp, Instagram, Facebook e e-mail</li><li>Domínio próprio da sua loja</li></ul><a class="btn" href="<?= e(wa('Olá! Quero o site da minha loja com o Autogestão Rodavia.')) ?>">Quero o site da minha loja</a></div></div></section>
<section class="s alt"><div class="w"><?= hd('Páginas do site','O que o site da sua loja tem','',true) ?><?php $it=[];foreach($spages as $g)$it[]=[$g[0],'<article class="ib"><h3>'.e($g[0]).'</h3><p>'.e($g[1]).'</p></article>'];echo car($it,'multi'); ?></div></section>
<section class="s"><div class="w"><?= hd('Por que ter site','Mais visitas e mais contatos para a sua revenda','',true) ?><div class="grid g3"><article class="ib"><h3>Seja encontrado no Google</h3><p>Cada veículo vira uma página indexável, com modelo, ano e preço, para quem pesquisa carro seminovo na sua cidade.</p></article><article class="ib"><h3>Menos retrabalho</h3><p>O estoque é um só. Atualizou no painel, atualizou no site.</p></article><article class="ib"><h3>Contato direto</h3><p>O cliente chama no WhatsApp com um toque e o vendedor já sabe qual carro interessou.</p></article></div></div></section>
<?= cta() ?>
<?php return ob_get_clean();}

function p_planos(){ob_start();echo banner('Planos e preços do sistema para loja de carros','Dois planos simples, com valor mensal e sem surpresa.','Planos');?>
<section class="s"><div class="w"><?= hd('Escolha o plano','Básico para começar, Pró para crescer','',true) ?><?= plancards() ?></div></section>
<section class="s alt"><div class="w narrow"><?= hd('Compare','Diferenças entre Básico e Pró','',true) ?><div class="tb2"><table class="cm"><thead><tr><th>Recurso</th><th>Básico</th><th>Pró</th></tr></thead><tbody><tr><td>Veículos</td><td>Até 5</td><td>Até 30</td></tr><tr><td>Clientes e painel de vendas</td><td>Sim</td><td>Sim</td></tr><tr><td>Relatórios e controle financeiro</td><td>Sim</td><td>Sim</td></tr><tr><td>Simulador de financiamento</td><td>Sim</td><td>Sim</td></tr><tr><td>API Tabela FIPE</td><td>Não</td><td>Sim</td></tr><tr><td>Integrações</td><td>Não</td><td>Sim</td></tr><tr><td>Funcionários</td><td>Não</td><td>Até 3</td></tr><tr><td>Preço mensal</td><td>R$ 29,90</td><td>R$ 39,90</td></tr></tbody></table></div></div></section>
<section class="s"><div class="w narrow"><?= hd('Dúvidas sobre planos','Perguntas sobre preços','',true) ?><?= faqs(2) ?></div></section>
<?= cta() ?>
<?php return ob_get_clean();}

function p_duvidas(){ob_start();echo banner('Perguntas frequentes sobre o sistema para revenda de carros','Respostas diretas sobre planos, site, comissões e suporte.','Dúvidas');?>
<section class="s"><div class="w narrow"><?= faqs() ?></div></section>
<section class="s alt"><div class="w art"><h2>Como escolher o melhor sistema para loja de carros</h2><p class="lead">Um bom sistema para revenda de veículos economiza tempo da equipe, evita erro de preço e mostra quanto a loja realmente lucra. Veja o que avaliar antes de contratar.</p>
<h3>1. Controle de estoque de veículos</h3><p>O estoque precisa mostrar placa, quilometragem, preço, fotos e situação de cada carro. Assim o vendedor responde o cliente sem procurar em planilha, e a loja sabe quais carros estão parados.</p>
<h3>2. Gestão de clientes e funil de vendas</h3><p>Anotar telefone, cidade e origem do cliente ajuda a saber de onde vêm as melhores vendas. Com o funil, nenhum contato fica esquecido.</p>
<h3>3. Financiamento de veículos sob controle</h3><p>Muitas vendas dependem de banco. Registrar banco, parcela e situação da proposta evita perder prazo e dá previsibilidade ao caixa.</p>
<h3>4. Comissões e relatórios gerenciais</h3><p>Comissão calculada por vendedor acaba com a discussão no fim do mês. Relatórios de vendas e lucro estimado mostram onde a loja ganha dinheiro.</p>
<h3>5. Site da loja integrado ao estoque</h3><p>Um site que usa o mesmo cadastro do painel evita trabalho duplicado. O carro entra no sistema e já aparece para quem pesquisa no Google. Veja a página <a href="<?= u('site-da-loja') ?>">site da loja</a> e os <a href="<?= u('planos') ?>">planos</a>.</p></div></section>
<?= cta() ?>
<?php return ob_get_clean();}

function p_contato(){global $C;ob_start();echo banner('Fale com a equipe do Autogestão Rodavia','Tire dúvidas, peça uma demonstração ou contrate o seu plano.','Contato');?>
<section class="s"><div class="w"><div class="grid g3"><a class="ib" href="<?= e(wa()) ?>"><h3>WhatsApp</h3><p><?= e($C['fone']) ?></p></a><a class="ib" href="tel:<?= e($C['tel']) ?>"><h3>Telefone</h3><p><?= e($C['fone']) ?></p></a><a class="ib" href="mailto:<?= e($C['email']) ?>"><h3>E-mail</h3><p><?= e($C['email']) ?></p></a></div></div></section>
<section class="s alt"><div class="w narrow"><?= hd('Mensagem','Peça uma demonstração para a sua loja','Preencha e envie. A conversa continua pelo WhatsApp.',true) ?><form id="fw" class="fm"><label>Seu nome<input name="n" required autocomplete="name"></label><label>Nome da loja<input name="l" autocomplete="organization"></label><label>Mensagem<textarea name="m" rows="4">Quero conhecer o Autogestão Rodavia.</textarea></label><button class="btn" type="submit">Enviar pelo WhatsApp</button></form></div></section>
<?php return ob_get_clean();}

$FN=['inicio'=>'p_inicio','recursos'=>'p_recursos','como-funciona'=>'p_como','site-da-loja'=>'p_site','planos'=>'p_planos','duvidas'=>'p_duvidas','contato'=>'p_contato'];

function schema($slug){global $C,$P,$faq,$mods;$b=$C['site'];$url=$b.($slug=='inicio'?'/':'/'.$slug);
$g=[['@type'=>'Organization','@id'=>$b.'/#org','name'=>$C['nome'],'url'=>$b,'logo'=>['@type'=>'ImageObject','url'=>$C['logo']],'image'=>$C['img'],'email'=>$C['email'],'telephone'=>$C['tel'],'contactPoint'=>[['@type'=>'ContactPoint','contactType'=>'customer support','telephone'=>$C['tel'],'email'=>$C['email'],'availableLanguage'=>'pt-BR','areaServed'=>'BR']]],
['@type'=>'WebSite','@id'=>$b.'/#site','url'=>$b,'name'=>$C['nome'],'inLanguage'=>'pt-BR','publisher'=>['@id'=>$b.'/#org']],
['@type'=>$slug=='contato'?'ContactPage':'WebPage','@id'=>$url.'#webpage','url'=>$url,'name'=>$P[$slug][0],'description'=>$P[$slug][1],'inLanguage'=>'pt-BR','isPartOf'=>['@id'=>$b.'/#site'],'primaryImageOfPage'=>['@type'=>'ImageObject','url'=>$C['img']]]];
if(in_array($slug,['inicio','planos','recursos']))$g[]=['@type'=>'SoftwareApplication','@id'=>$b.'/#app','name'=>$C['nome'],'description'=>'Sistema de gestão para lojas de carros e revendas de veículos: estoque, clientes, vendas, financiamentos, comissões, relatórios e site da loja.','applicationCategory'=>'BusinessApplication','operatingSystem'=>'Web','url'=>$b,'image'=>$C['img'],'inLanguage'=>'pt-BR','featureList'=>array_values(array_column($mods,0)),'publisher'=>['@id'=>$b.'/#org'],'offers'=>[['@type'=>'Offer','name'=>'Básico','price'=>'29.90','priceCurrency'=>'BRL','url'=>$b.'/planos','availability'=>'https://schema.org/InStock'],['@type'=>'Offer','name'=>'Pró','price'=>'39.90','priceCurrency'=>'BRL','url'=>$b.'/planos','availability'=>'https://schema.org/InStock']]];
if(in_array($slug,['inicio','duvidas']))$g[]=['@type'=>'FAQPage','@id'=>$url.'#faq','mainEntity'=>array_map(fn($f)=>['@type'=>'Question','name'=>$f[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$f[1]]],$faq)];
if($slug!='inicio')$g[]=['@type'=>'BreadcrumbList','itemListElement'=>[['@type'=>'ListItem','position'=>1,'name'=>'Início','item'=>$b.'/'],['@type'=>'ListItem','position'=>2,'name'=>$P[$slug][2],'item'=>$url]]];
return json_encode(['@context'=>'https://schema.org','@graph'=>$g],JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);}

function top(){global $C;return '<div class="tp"><div class="w"><span>'.ic('M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2').'<a href="tel:'.e($C['tel']).'">'.e($C['fone']).'</a></span><span class="hm"><a href="mailto:'.e($C['email']).'">'.e($C['email']).'</a></span><span><a href="'.e($C['app']).'/" rel="noopener">Entrar no sistema</a></span></div></div>';}
function header_($act){global $C,$P;$n='';foreach($P as $s=>$m){if($s=='contato')continue;$n.='<li><a href="'.u($s).'"'.($s==$act?' class="on"':'').'>'.e($m[2]).'</a></li>';}
return '<header class="mh"><div class="w nav"><a class="logo" href="'.u('inicio').'" aria-label="'.e($C['nome']).'"><b>AR<img src="'.e($C['logo']).'" alt="" width="46" height="46" onerror="this.remove()"></b><span>AUTOGESTÃO<br>RODAVIA</span></a><button class="mb" aria-label="Abrir menu" aria-expanded="false">☰</button><nav id="mn" aria-label="Principal"><ul>'.$n.'<li><a href="'.u('contato').'"'.('contato'==$act?' class="on"':'').'>Contato</a></li><li><a class="btn sm" href="'.e(wa()).'">Teste grátis</a></li></ul></nav></div></header>';}
function footer_(){global $C,$P;$l='';foreach($P as $s=>$m)$l.='<li><a href="'.u($s).'">'.e($m[2]).'</a></li>';
return '<footer><div class="w fg"><div><div class="logo"><b>AR</b><span>AUTOGESTÃO<br>RODAVIA</span></div><p>Gestão simples para lojas de veículos: estoque, clientes, vendas, financiamentos e site em um só painel.</p></div><div><h4>Páginas</h4><ul>'.$l.'</ul></div><div><h4>Planos</h4><ul><li>Básico · R$ 29,90/mês</li><li>Pró · R$ 39,90/mês</li><li><a href="'.u('planos').'">Comparar planos</a></li></ul></div><div><h4>Contato</h4><ul><li><a href="tel:'.e($C['tel']).'">'.e($C['fone']).'</a></li><li><a href="mailto:'.e($C['email']).'">'.e($C['email']).'</a></li><li><a href="'.e($C['app']).'/" rel="noopener">Entrar no sistema</a></li></ul></div></div><div class="cp"><div class="w"><span>© '.date('Y').' '.e($C['nome']).'. Todos os direitos reservados.</span><span>Sistema para loja de carros e revenda de veículos</span></div></div></footer><a class="wa" href="'.e(wa()).'" aria-label="Falar no WhatsApp"><svg viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.1-1.3A10 10 0 1 0 12 2zm5.8 14.1c-.2.7-1.4 1.3-1.9 1.3-.5.1-1.1.1-3.6-.9-3-1.3-4.9-4.3-5-4.5-.1-.2-1.2-1.6-1.2-3s.7-2.1 1-2.4c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.9 2.2c.1.2.1.4 0 .6l-.4.6c-.1.2-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.1 1 2.1 1.3 2.4 1.4.3.2.5.1.6-.1l.8-1c.2-.3.4-.2.7-.1l2 1c.3.1.5.2.5.3.1.2.1.8-.1 1.5z"/></svg></a>';}

function shell($title,$desc,$canon,$ld,$body,$act,$pv=false,$noindex=false){global $C,$CSS,$JS;$ih=parse_url($C['img'],PHP_URL_HOST);$rb=$noindex?'noindex,follow':'index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1';$alt='Painel do Autogestão Rodavia com estoque de veículos';
return '<!DOCTYPE html><html lang="pt-BR"><head><meta charset="utf-8"><title>'.e($title).'</title>'.($pv?'<meta name="claude:search" content="Site institucional em português do Autogestão Rodavia, sistema de gestão para lojas de carros. Sete páginas: início, recursos, como funciona, site da loja, planos, dúvidas e contato. Visual flat cinza e vermelho, parecido com Elementor do WordPress, com carrosséis.">':'').'
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"><meta name="description" content="'.e($desc).'"><meta name="robots" content="'.$rb.'"><meta name="author" content="'.e($C['nome']).'"><meta name="theme-color" content="#1d2128">
'.($noindex?'':'<link rel="canonical" href="'.e($canon).'"><link rel="alternate" hreflang="pt-BR" href="'.e($canon).'"><link rel="alternate" hreflang="x-default" href="'.e($canon).'">').'<link rel="icon" href="'.e($C['logo']).'" type="image/webp"><link rel="apple-touch-icon" href="'.e($C['logo']).'">
<meta property="og:type" content="website"><meta property="og:locale" content="pt_BR"><meta property="og:site_name" content="'.e($C['nome']).'"><meta property="og:title" content="'.e($title).'"><meta property="og:description" content="'.e($desc).'">'.($noindex?'':'<meta property="og:url" content="'.e($canon).'">').'<meta property="og:image" content="'.e($C['img']).'"><meta property="og:image:alt" content="'.e($alt).'">
<meta name="twitter:card" content="summary_large_image"><meta name="twitter:title" content="'.e($title).'"><meta name="twitter:description" content="'.e($desc).'"><meta name="twitter:image" content="'.e($C['img']).'"><meta name="twitter:image:alt" content="'.e($alt).'">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>'.($ih?'<link rel="preconnect" href="https://'.e($ih).'" crossorigin>':'').($act=='inicio'?'<link rel="preload" as="image" href="'.e($C['img']).'" fetchpriority="high">':'').'
<link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" onload="this.onload=null;this.rel=\'stylesheet\'"><noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"></noscript>
'.($ld?'<script type="application/ld+json">'.$ld.'</script>':'').'<script>try{if(sessionStorage.getItem("ld")){document.documentElement.classList.add("ldn");sessionStorage.removeItem("ld")}}catch(e){}</script><style>'.$CSS.'</style></head><body'.($pv?' data-pv="1"':'').'><a class="sk" href="#main">Pular para o conteúdo</a><div class="ld" id="ld" role="status" aria-hidden="true"><div class="ld-b"></div><div class="ld-m"><div class="ld-s"><i></i><i></i><i></i></div></div></div>'.top().header_($act).'<main id="main">'.$body.'</main>'.footer_().'<script>'.$JS.'</script></body></html>';}
function doc($slug){global $P,$FN,$C;return shell($P[$slug][0],$P[$slug][1],$C['site'].($slug=='inicio'?'/':'/'.$slug),schema($slug),$FN[$slug](),$slug);}
function doc404(){global $C;return shell('Página não encontrada | Autogestão Rodavia','A página que você procura não existe ou foi movida. Volte ao início do Autogestão Rodavia.','','', banner('Página não encontrada','O endereço que você acessou não existe.','404').'<section class="s"><div class="w c"><a class="btn" href="/">Voltar ao início</a> <a class="btn o" href="/planos">Ver planos</a></div></section>','',false,true).'';}
function preview(){global $P,$FN,$C;$b='';foreach($P as $s=>$m)$b.='<div class="pg" data-p="'.$s.'" data-title="'.e($m[0]).'" hidden>'.$FN[$s]().'</div>';return shell($P['inicio'][0],$P['inicio'][1],$C['site'].'/','',$b,'inicio',true);}

$CSS=<<<'CSS'
:root{--bg:#eceff2;--sf:#fff;--tx:#1d2128;--mu:#59626e;--bd:#d3d8de;--ac:#d4272e;--ad:#aa1c22;--dk:#1d2128;--dk2:#2a2f38;box-sizing:border-box;padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px)}
@media(prefers-color-scheme:dark){:root:not([data-theme="light"]){--bg:#14171c;--sf:#1d2128;--tx:#eef0f3;--mu:#a2abb7;--bd:#2f353e;--ac:#e5333b;--ad:#c4262d;--dk:#0d0f13;--dk2:#1d2128}}
:root[data-theme="dark"]{--bg:#14171c;--sf:#1d2128;--tx:#eef0f3;--mu:#a2abb7;--bd:#2f353e;--ac:#e5333b;--ad:#c4262d;--dk:#0d0f13;--dk2:#1d2128}
*,*::before,*::after{box-sizing:inherit}[hidden]{display:none!important}
html{scroll-behavior:smooth;scroll-padding-top:calc(130px + env(safe-area-inset-top,0px));height:100%}
body{margin:0;font-family:'Poppins',system-ui,sans-serif;background:var(--bg);color:var(--tx);line-height:1.7;font-size:17px}
body::before{content:"";position:fixed;inset:0 0 auto;height:env(safe-area-inset-top,0px);background:var(--dk);z-index:99}
h1,h2,h3,h4,p,ul,ol{margin:0}ul,ol{padding:0;list-style:none}a{color:inherit}img{max-width:100%}
.w{width:min(1260px,100% - 48px);margin-inline:auto}.narrow{max-width:900px}.c{text-align:center}
h1{font-size:clamp(2.2rem,5vw,3.7rem);line-height:1.1;font-weight:800;letter-spacing:-.02em}
h2,.h2{font-size:clamp(1.8rem,3.6vw,2.7rem);line-height:1.18;font-weight:700;letter-spacing:-.01em;display:block}
h3{font-size:1.2rem;font-weight:600;line-height:1.35}h4{font-size:1rem;font-weight:600;margin-bottom:16px;text-transform:uppercase;letter-spacing:.08em}
.lead{color:var(--mu);font-size:clamp(1.02rem,1.5vw,1.18rem);max-width:62ch;margin-top:16px}.tx{color:var(--mu);margin:16px 0}
.ey{display:inline-block;position:relative;padding-left:44px;color:var(--ac);font-weight:600;font-size:.78rem;letter-spacing:.18em;text-transform:uppercase;margin-bottom:14px}
.ey::before{content:"";position:absolute;left:0;top:50%;width:32px;height:2px;background:var(--ac)}
.hd{max-width:760px;margin-bottom:52px}.hd.c{margin-inline:auto}.hd.c .lead{margin-inline:auto}
section.s{padding:clamp(64px,9vw,128px) 0}.alt{background:var(--sf);border-block:1px solid var(--bd)}
.btn{display:inline-flex;align-items:center;justify-content:center;min-height:56px;padding:15px 36px;background:var(--ac);color:#fff;border:2px solid var(--ac);border-radius:2px;font:600 .82rem 'Poppins',sans-serif;letter-spacing:.1em;text-transform:uppercase;text-decoration:none;cursor:pointer;transition:background .2s,transform .2s}
.btn:hover{background:var(--ad);border-color:var(--ad);transform:translateY(-2px)}.btn.o{background:transparent;color:inherit;border-color:currentColor}.btn.o:hover{background:var(--tx);border-color:var(--tx);color:var(--sf)}
.btn.sm{min-height:46px;padding:10px 24px}.bt{display:flex;gap:14px;flex-wrap:wrap;margin-top:30px}
:focus-visible{outline:3px solid var(--ac);outline-offset:3px}
.tp{background:var(--dk);color:#c9d0da;font-size:.82rem}.tp .w{display:flex;justify-content:space-between;gap:16px;min-height:42px;align-items:center}.tp svg{width:15px;height:15px;stroke:var(--ac);fill:none;stroke-width:2;vertical-align:-2px;margin-right:8px}.tp a{text-decoration:none}.tp a:hover{color:#fff}
header.mh{position:sticky;top:env(safe-area-inset-top,0px);z-index:90;background:var(--sf);border-bottom:1px solid var(--bd);transition:box-shadow .3s}header.sc{box-shadow:0 8px 30px rgba(0,0,0,.12)}
.nav{display:flex;align-items:center;justify-content:space-between;min-height:92px;gap:20px;transition:min-height .3s}header.sc .nav{min-height:72px}
.logo{display:flex;align-items:center;gap:12px;font-weight:700;font-size:.92rem;line-height:1.15;letter-spacing:.06em;text-decoration:none}
.logo b{position:relative;overflow:hidden;display:grid;place-items:center;width:46px;height:46px;border-radius:2px;background:var(--tx);color:var(--sf);font-weight:800}.logo b img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;background:var(--sf)}
nav ul{display:flex;gap:6px;align-items:center}nav a{display:block;padding:12px 14px;text-decoration:none;font-size:.8rem;font-weight:600;letter-spacing:.08em;text-transform:uppercase;position:relative}
nav a:not(.btn)::after{content:"";position:absolute;left:14px;right:14px;bottom:4px;height:2px;background:var(--ac);transform:scaleX(0);transition:transform .25s}nav a:not(.btn):hover::after,nav a.on::after{transform:scaleX(1)}nav a.on{color:var(--ac)}
nav a.btn{color:#fff;margin-left:10px}.mb{display:none;background:none;border:2px solid var(--bd);border-radius:2px;color:var(--tx);font-size:1.5rem;min-width:48px;min-height:48px;cursor:pointer}
.pb{background:linear-gradient(135deg,var(--dk) 0 62%,var(--dk2));color:#fff;padding:clamp(56px,8vw,96px) 0;position:relative;overflow:hidden}.pb::after{content:"";position:absolute;right:-60px;top:0;bottom:0;width:340px;background:var(--ac);transform:skewX(-18deg);opacity:.9}
.pb .w{position:relative;z-index:1}.pb p{color:#c0c8d3;margin-top:14px;font-size:1.1rem;max-width:56ch}.bc{display:flex;gap:10px;font-size:.82rem;margin-bottom:18px;color:#aab3bf}.bc a{text-decoration:none;color:#fff}
.car{position:relative}.ct{display:flex;overflow-x:auto;scroll-snap-type:x mandatory;scroll-behavior:smooth;scrollbar-width:none}.ct::-webkit-scrollbar{display:none}.ci{flex:0 0 100%;scroll-snap-align:start;min-width:0}
.cn{display:flex;gap:10px;justify-content:center;align-items:center;margin-top:28px}.cn button{width:52px;height:52px;border:0;border-radius:2px;background:var(--dk);color:#fff;font-size:1.6rem;cursor:pointer;transition:background .2s}.cn button:hover{background:var(--ac)}
.cd{display:flex;gap:8px;justify-content:center;flex-wrap:wrap}.cd button{width:34px;height:6px;padding:0;background:#aab1bb}.cd button.on{background:var(--ac)}
.cd.tx{margin-bottom:22px;justify-content:flex-start;overflow-x:auto;flex-wrap:nowrap}.cd.tx button{width:auto;height:auto;padding:11px 22px;background:transparent;border:1px solid #444c58;color:#cfd5de;font:500 .82rem 'Poppins';text-transform:uppercase;letter-spacing:.08em;flex:none}.cd.tx button.on{background:var(--ac);border-color:var(--ac);color:#fff}
.multi .ci{flex:0 0 calc((100% - 48px)/3);margin-right:24px}
.herocar .cn{position:absolute;inset:50% 0 auto;margin:0;justify-content:space-between;padding:0 14px;pointer-events:none;transform:translateY(-50%)}.herocar .cn button{pointer-events:auto;background:rgba(0,0,0,.55)}.herocar .cd{position:absolute;left:0;right:0;bottom:22px}
.hs{min-height:clamp(560px,82vh,760px);display:flex;align-items:center;padding:70px 0 90px;color:#fff}.hs .g{display:grid;grid-template-columns:1.05fr .95fr;gap:56px;align-items:center}
.h1s{background:radial-gradient(800px 500px at 90% 10%,color-mix(in srgb,var(--ac) 22%,transparent),transparent),var(--bg);color:var(--tx)}.h1s .lead{color:var(--mu)}
.h2s{background:linear-gradient(135deg,#14171c,#2a2f38)}.h2s .lead{color:#b8c0cb}.h3s{background:linear-gradient(135deg,var(--ac),#7d1317)}.h3s .lead{color:#ffe3e4}.h3s .ey{color:#fff}.h3s .ey::before{background:#fff}.h3s .btn{background:#fff;color:var(--ac);border-color:#fff}.h2s .ey,.h2s .btn.o{color:#fff}
.hs .lead{margin:18px 0 0}.pk{background:#fff;color:var(--tx);padding:36px;border-top:6px solid var(--dk)}.pk b{font-size:1.2rem}.pk span{display:block;font-size:2.3rem;font-weight:700;color:var(--ac)}.pk small{font-size:.9rem;color:var(--mu)}.pk ul{margin-top:14px}.pk li{padding:8px 0;border-top:1px solid var(--bd)}
.mock{background:var(--dk2);border:1px solid #3a414c;border-radius:2px;padding:18px;box-shadow:0 30px 70px rgba(0,0,0,.4);color:#f2f4f7;transition:transform .2s}
.dots{display:flex;gap:6px;margin-bottom:12px}.dots i{width:10px;height:10px;background:#4a5362}
.ph{position:relative;height:190px;margin-bottom:12px;overflow:hidden;background:linear-gradient(120deg,#586274,#2a3140)}.ph img{width:100%;height:100%;object-fit:cover;display:block}.ph em{position:absolute;left:12px;bottom:12px;background:var(--ac);color:#fff;font:600 .78rem 'Poppins';font-style:normal;padding:5px 14px}
.row{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}.kp{background:#14171c;padding:14px}.kp span{font-size:.72rem;color:#b4bdc9}.kp b{display:block;font-size:1.3rem;color:#fff}
.st{background:var(--dk);color:#fff;padding:54px 0}.st .w{display:grid;grid-template-columns:repeat(4,1fr);gap:24px;text-align:center}.st .w>div{border-left:1px solid #39404b;padding:6px}.st .w>div:first-child{border:0}.st b{display:block;font-size:2.6rem;font-weight:700;line-height:1.2}.st span{color:#a8b1bd;font-size:.9rem}.st b span{color:inherit;font-size:inherit}
.grid{display:grid;gap:28px}.g4{grid-template-columns:repeat(4,1fr)}.g3{grid-template-columns:repeat(3,1fr)}.g2{grid-template-columns:repeat(2,1fr);max-width:960px;margin-inline:auto}
.ib{display:block;background:var(--sf);border:1px solid var(--bd);border-top:4px solid var(--ac);border-radius:2px;padding:36px 30px;text-decoration:none;transition:background .3s,color .3s,transform .3s}.alt .ib{background:var(--bg)}
.ib p{color:var(--mu);margin-top:10px;font-size:.95rem;transition:color .3s}.ib:hover{background:var(--ac);color:#fff;transform:translateY(-6px)}.ib:hover p{color:#ffe9ea}
.multi .ib{height:100%}.ic{width:60px;height:60px;border-radius:2px;background:color-mix(in srgb,var(--ac) 12%,transparent);display:grid;place-items:center;margin-bottom:20px}.ic svg{width:28px;height:28px;stroke:var(--ac);fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}.ib:hover .ic{background:rgba(255,255,255,.2)}.ib:hover .ic svg{stroke:#fff}
.two{display:grid;grid-template-columns:1fr 1fr;gap:72px;align-items:center}.two.rev>:first-child{order:2}
.big{background:var(--dk);color:#fff;padding:64px 40px;text-align:center;border-bottom:6px solid var(--ac)}.big .ic{margin:0 auto 20px;width:84px;height:84px;background:var(--ac)}.big .ic svg{stroke:#fff;width:40px;height:40px}.big b{display:block;font-size:1.5rem}.big span{color:#b4bcc7}
.chk{margin:22px 0 28px}.chk li{padding:9px 0 9px 34px;position:relative;border-bottom:1px dashed var(--bd)}.chk li::before{content:"✓";position:absolute;left:0;top:9px;width:22px;height:22px;display:grid;place-items:center;background:var(--ac);color:#fff;font-size:.75rem;font-weight:700}.chk li.no{opacity:.5;text-decoration:line-through}.chk li.no::before{content:"✕";background:var(--mu)}
.tl5{display:grid;grid-template-columns:repeat(5,1fr);gap:24px;counter-reset:x;position:relative}.tl5 li{position:relative;padding-top:78px;text-align:center}.tl5 b{position:absolute;top:0;left:50%;transform:translateX(-50%);width:60px;height:60px;display:grid;place-items:center;background:var(--ac);color:#fff;font-size:1.4rem;z-index:1}.tl5 li::before{content:"";position:absolute;top:29px;left:-12px;right:-12px;height:2px;background:var(--bd)}.tl5 li:first-child::before{left:50%}.tl5 li:last-child::before{right:50%}.tl5 p{color:var(--mu);font-size:.93rem;margin-top:8px}
.sld{background:var(--dk);color:#fff;padding:clamp(20px,3.4vw,48px);border-radius:2px;border-bottom:6px solid var(--ac)}.sld .cn{justify-content:flex-start}.sld .cn button{background:var(--dk2);border:1px solid #444c58}
.sl{display:grid;grid-template-columns:.8fr 1.2fr;gap:44px;align-items:center;min-height:360px}.sl p{color:#b9c1cc;margin:12px 0 26px}.sl h3{font-size:1.7rem}
.win{background:#14171c;border:1px solid #333a45;padding:16px;overflow-x:auto;color:#eef0f3}.win table{width:100%;border-collapse:collapse;font-size:.85rem;min-width:440px}.win th{text-align:left;color:#9aa4b2;font-weight:600;padding:9px;font-size:.72rem;text-transform:uppercase}.win td{padding:13px 9px;border-top:1px solid #262c35;white-space:nowrap}
.tg{display:inline-block;padding:3px 9px;font-size:.68rem;font-weight:600;background:#0b4d3a;color:#4ee0a8}.tg.b{background:#173a7a;color:#9fc0ff}
.pt{background:var(--sf);border:1px solid var(--bd);border-radius:2px;padding:44px 38px;display:flex;flex-direction:column;position:relative}.pt.hot{border:2px solid var(--ac);box-shadow:0 24px 60px rgba(0,0,0,.14)}.pt.hot::before{content:"Mais completo";position:absolute;top:-1px;right:-1px;background:var(--ac);color:#fff;font-size:.72rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase;padding:6px 16px}
.pt p{color:var(--mu)}.pr{font-size:3rem;font-weight:800;margin-top:14px;line-height:1.1}.pr small{font-size:1rem;font-weight:500;color:var(--mu)}.pt .btn{margin-top:auto}
.alt .pt{background:var(--bg)}
details{background:var(--sf);border:1px solid var(--bd);border-left:4px solid var(--ac);border-radius:2px;padding:0 26px;margin-bottom:14px}.alt details{background:var(--bg)}
summary{cursor:pointer;font-weight:600;padding:22px 0;list-style:none;display:flex;justify-content:space-between;gap:16px}summary::after{content:"+";color:var(--ac);font-size:1.6rem;line-height:1}details[open] summary::after{content:"–"}details p{color:var(--mu);padding-bottom:22px}
.cm{width:100%;border-collapse:collapse;background:var(--sf);border:1px solid var(--bd)}.cm th,.cm td{padding:18px 22px;text-align:left;border-bottom:1px solid var(--bd)}.cm th{background:var(--dk);color:#fff;font-size:.82rem;text-transform:uppercase;letter-spacing:.08em}.cm td:last-child{color:var(--ac);font-weight:600}.tb2{overflow-x:auto}
.site{border:1px solid var(--bd);background:var(--sf);overflow:hidden}.site .top{background:#000;color:#fff;padding:14px 18px;font-size:.78rem;font-weight:600;letter-spacing:.16em}.site .ban{position:relative;height:210px;background:linear-gradient(120deg,#586274,#2a3140);color:#fff;font-weight:700;font-size:1.4rem}.site .ban img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}.site .ban span{position:absolute;left:20px;bottom:18px;max-width:70%;text-shadow:0 2px 10px #000}.car2{padding:18px;font-size:.9rem}.car2 b{display:block;font-size:1.05rem}
.art{max-width:860px}.art h3{margin:34px 0 8px;font-size:1.3rem}.art p{color:var(--mu);margin-bottom:12px}.art a{color:var(--ac)}
.fm{display:grid;gap:18px}.fm label{display:grid;gap:6px;font-weight:600;font-size:.9rem}.fm input,.fm textarea{font:400 1rem 'Poppins';padding:15px 16px;border:1px solid var(--bd);border-radius:2px;background:var(--bg);color:var(--tx)}
.cta{background:var(--ac);color:#fff;padding:72px 0;position:relative;overflow:hidden}.cta::before{content:"";position:absolute;inset:0;background:repeating-linear-gradient(135deg,rgba(255,255,255,.06) 0 14px,transparent 14px 28px)}.cta .w{position:relative;display:flex;justify-content:space-between;align-items:center;gap:32px;flex-wrap:wrap}.cta p{margin-top:8px;color:#ffe3e4}.cta .bt{margin:0}.cta .btn{background:#fff;color:var(--ac);border-color:#fff}.cta .btn.o{background:transparent;color:#fff}.cta .btn:hover{background:var(--dk);border-color:var(--dk);color:#fff}
footer{background:var(--dk);color:#a8b1bd;font-size:.92rem}.fg{display:grid;grid-template-columns:1.4fr 1fr 1fr 1.2fr;gap:44px;padding:72px 0 52px}footer .logo{color:#fff;margin-bottom:16px}footer h4{color:#fff}footer li{padding:5px 0}footer a{text-decoration:none}footer a:hover{color:#fff}
.cp{border-top:1px solid #2a303a;padding:22px 0 calc(22px + env(safe-area-inset-bottom,0px));font-size:.82rem}.cp .w{display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap}
.wa{position:fixed;right:18px;bottom:calc(18px + env(safe-area-inset-bottom,0px));z-index:80;width:60px;height:60px;background:#25d366;display:grid;place-items:center;border-radius:2px;box-shadow:0 8px 24px rgba(0,0,0,.35)}.wa svg{width:32px;height:32px;fill:#fff}
.rv{opacity:0;transform:translateY(28px);transition:opacity .7s,transform .7s}.rv.in{opacity:1;transform:none}
@media(max-width:1060px){.g4{grid-template-columns:repeat(2,1fr)}.tl5{grid-template-columns:1fr 1fr}.tl5 li::before{display:none}.fg{grid-template-columns:1fr 1fr}.multi .ci{flex-basis:calc((100% - 24px)/2)}}
@media(max-width:900px){.mb{display:block}nav{position:absolute;top:100%;left:0;right:0;background:var(--sf);border-bottom:1px solid var(--bd);display:none;padding:10px 24px 22px}nav.open{display:block}nav ul{flex-direction:column;align-items:stretch}nav a.btn{margin:10px 0 0}.hs .g,.two,.sl{grid-template-columns:1fr}.two.rev>:first-child{order:0}.two{gap:40px}.g3,.g2{grid-template-columns:1fr}.st .w{grid-template-columns:1fr 1fr}.cta .w{flex-direction:column;align-items:flex-start}.hm{display:none}.pb::after{width:120px}}
@media(max-width:600px){body{font-size:16px}.g4,.tl5,.fg{grid-template-columns:1fr}.multi .ci{flex-basis:100%;margin-right:16px}.btn{width:100%}.hs{padding:48px 0 80px}.herocar .cn{display:none}}
@media(prefers-reduced-motion:reduce){*{transition:none!important;animation:none!important;scroll-behavior:auto!important}}
/* ===== v3: correções do slide e responsividade ===== */
.w{width:min(1260px,100% - 48px - env(safe-area-inset-left,0px) - env(safe-area-inset-right,0px))}
html,body{overflow-x:clip}
.ci{scroll-snap-stop:always}.ct{overscroll-behavior-x:contain;-webkit-overflow-scrolling:touch}
.ib.rv.in:hover{transform:translateY(-6px)}
.hs{padding-bottom:128px}
.herocar .cn{position:absolute;left:50%;right:auto;top:auto;bottom:28px;transform:translateX(-50%);width:min(1260px,100% - 48px);margin:0;padding:0;justify-content:space-between;pointer-events:none}
.herocar .cn button{pointer-events:auto;background:var(--dk);border:1px solid #444c58}.herocar .cn button:hover{background:var(--ac)}
.herocar .cd{position:static;flex:none;height:52px;padding:0 22px;align-items:center;background:var(--dk)}
.herocar .cd button{background:#7b8492}.herocar .cd button.on{background:var(--ac)}
@media(max-width:900px){
 .hs{min-height:0;padding:56px 0 128px}.hs .g{gap:36px}.mock{max-width:620px}.sld{padding:24px}.pb::after{width:150px}
 nav{max-height:calc(100dvh - 130px);overflow-y:auto}nav a{padding:14px 4px}nav a:not(.btn)::after{left:4px;right:4px}
 .tp .w{justify-content:center}.tp .w span:last-child{display:none}
}
@media(max-width:700px){
 .multi .ci{flex:0 0 86%;margin-right:14px}.pb::after{width:70px;right:-28px}
}
@media(max-width:600px){
 .tp{font-size:.76rem}.tp .w{min-height:38px}
 .nav{min-height:68px}header.sc .nav{min-height:60px}.logo{font-size:.8rem}.logo b{width:40px;height:40px}
 h1{font-size:clamp(1.95rem,8.4vw,2.6rem)}h2,.h2{font-size:clamp(1.55rem,6.6vw,2rem)}.lead{font-size:1rem}
 .ey{font-size:.7rem;letter-spacing:.12em;padding-left:34px}.ey::before{width:24px}
 .hd{margin-bottom:34px}section.s{padding:52px 0}
 .hs{padding:44px 0 124px}.mock{padding:12px}.ph{height:150px}.row{gap:6px}.kp{padding:10px}.kp b{font-size:1.05rem}
 .pk{padding:26px}.herocar .cn{bottom:20px}.herocar .cn button{width:46px;height:46px}.herocar .cd{height:46px;padding:0 14px}.cd button{width:22px}
 .ib{padding:28px 22px}.pt{padding:32px 24px}.pr{font-size:2.5rem}.big{padding:44px 24px}
 .tl5{gap:0}.tl5 li{text-align:left;padding:0 0 30px 78px;min-height:60px}.tl5 b{left:0;transform:none}
 .tl5 li::before{display:block;top:60px;bottom:0;left:29px;right:auto;width:2px;height:auto}.tl5 li:first-child::before{left:29px}.tl5 li:last-child::before{display:none}
 .sld{padding:18px}.sl{min-height:0;gap:24px}.sl h3{font-size:1.4rem}.cd.tx button{padding:10px 16px;font-size:.74rem}.cn button{width:46px;height:46px}
 .st{padding:40px 0}.st .w{gap:20px 0}.st b{font-size:2rem}.st .w>div:nth-child(odd){border-left:0}
 .cm th,.cm td{padding:12px 14px;font-size:.84rem}details{padding:0 18px}summary{padding:18px 0;font-size:.95rem}
 .cta{padding:52px 0}.cta .bt{width:100%}.fg{grid-template-columns:1fr;gap:30px;padding:48px 0 30px}.cp .w{flex-direction:column}
 .wa{width:54px;height:54px;right:14px;bottom:calc(14px + env(safe-area-inset-bottom,0px))}.wa svg{width:28px;height:28px}
 .site .ban{height:170px}.site .ban span{font-size:1.1rem}.pb{padding:44px 0}.pb p{font-size:1rem}.bc{font-size:.76rem;margin-bottom:12px}
}
@media(max-width:380px){.btn{padding:14px 18px;letter-spacing:.06em}.logo span{display:none}.row{grid-template-columns:1fr 1fr}.row .kp:last-child{display:none}}
@media(max-height:520px) and (orientation:landscape){.hs{min-height:0;padding:36px 0 110px}header.mh{position:static}}
@media(hover:none){.ib:hover,.btn:hover{transform:none}.ib:hover{background:var(--sf);color:var(--tx)}.alt .ib:hover{background:var(--bg)}.ib:hover p{color:var(--mu)}.ib:hover .ic{background:color-mix(in srgb,var(--ac) 12%,transparent)}.ib:hover .ic svg{stroke:var(--ac)}}
.cd:not(.tx) button{font-size:0;line-height:0;color:transparent;position:relative;border:0;cursor:pointer}.cd:not(.tx) button::after{content:"";position:absolute;inset:-14px -3px}
.car button:focus-visible,.sk:focus-visible{outline:3px solid var(--ac);outline-offset:3px}
.sk{position:absolute;left:-9999px;top:0;z-index:300;background:#fff;color:#1d2128;padding:12px 18px;font-weight:600}.sk:focus{left:12px;top:12px}
@media(prefers-reduced-motion:reduce){.ct{scroll-behavior:auto}html{scroll-behavior:auto}*{animation-duration:.01ms!important;transition-duration:.01ms!important}}
.ld{position:fixed;inset:0;z-index:999;display:grid;place-items:center;background:rgba(236,239,242,.95);opacity:0;visibility:hidden;transition:opacity .22s,visibility .22s}
.ld.on,.ldn .ld{opacity:1;visibility:visible}
.ld-b{position:absolute;top:0;left:0;height:4px;width:100%;background:var(--ac);transform:scaleX(0);transform-origin:left}
.ld.on .ld-b{animation:ldb .75s cubic-bezier(.3,.6,.3,1) forwards}
.ld-m{display:flex;flex-direction:column;align-items:center;gap:16px;color:var(--mu);font:500 .8rem 'Poppins',sans-serif;letter-spacing:.14em;text-transform:uppercase}
.ld-m::after{content:"Carregando"}
.ld-s{display:flex;gap:8px}.ld-s i{width:16px;height:16px;background:var(--ac);animation:lds 1s infinite ease-in-out}.ld-s i:nth-child(2){animation-delay:.15s}.ld-s i:nth-child(3){animation-delay:.3s}
@keyframes ldb{to{transform:scaleX(.92)}}
@keyframes lds{0%,80%,100%{opacity:.25;transform:scale(.65)}40%{opacity:1;transform:scale(1)}}
.ldn .ld{transition:none}.ldn .ld-b{transform:scaleX(.92)}
.ldn.ldd .ld{opacity:0;visibility:hidden;transition:opacity .3s,visibility .3s}.ldn.ldd .ld-b{transform:scaleX(1);transition:transform .2s}
CSS;
$JS=<<<'JS'
(function(){var d=document,q=function(s,r){return[].slice.call((r||d).querySelectorAll(s))};
var h=q('header.mh')[0];addEventListener('scroll',function(){h&&h.classList.toggle('sc',scrollY>40)},{passive:true});
var mb=q('.mb')[0],nv=q('#mn')[0];if(mb)mb.onclick=function(){mb.setAttribute('aria-expanded',nv.classList.toggle('open'))};
q('.car').forEach(function(c){var t=q('.ct',c)[0],it=q('.ci',c),cd=q('.cd',c)[0],tx=!!cd&&cd.classList.contains('tx'),bs=[],rm=matchMedia('(prefers-reduced-motion: reduce)').matches;
function st(){return it[1]?it[1].offsetLeft-it[0].offsetLeft:t.clientWidth}
function pp(){var s=st();return s>0?Math.max(1,Math.round(t.clientWidth/s)):1}
function mx(){return Math.max(0,it.length-pp())}
function ix(){var s=st();if(!s)return 0;if(t.scrollLeft>=t.scrollWidth-t.clientWidth-4)return mx();return Math.min(mx(),Math.round(t.scrollLeft/s))}
function go(i){i=Math.min(Math.max(i,0),mx());t.scrollTo({left:it[i].offsetLeft-it[0].offsetLeft,behavior:rm?'auto':'smooth'})}
function nx(){var i=ix();go(i>=mx()?0:i+1)}
function pv(){var i=ix();go(i<=0?mx():i-1)}
function up(){var i=ix();bs.forEach(function(b,k){var on=k==Math.min(i,bs.length-1);b.classList.toggle('on',on);if(on)b.setAttribute('aria-current','true');else b.removeAttribute('aria-current')})}
function bd(){if(!cd)return;var n=tx?it.length:mx()+1;if(bs.length==n)return;cd.textContent='';bs=[];for(var i=0;i<n;i++)(function(i){var b=d.createElement('button');b.type='button';if(tx)b.textContent=it[i].dataset.t||'';b.setAttribute('aria-label',tx?(it[i].dataset.t||'Slide '+(i+1)):'Ir para o grupo '+(i+1)+' de '+n);b.onclick=function(){go(i)};cd.appendChild(b);bs.push(b)})(i)}
q('.nx',c)[0].onclick=nx;q('.pv',c)[0].onclick=pv;
bd();up();t.addEventListener('scroll',up,{passive:true});
var rz;addEventListener('resize',function(){clearTimeout(rz);rz=setTimeout(function(){bd();go(ix());up()},120)});
var a=+c.dataset.auto,hv=0;if(a&&!rm){c.onmouseenter=function(){hv=1};c.onmouseleave=function(){hv=0};c.addEventListener('focusin',function(){hv=1});c.addEventListener('focusout',function(){hv=0});setInterval(function(){if(!hv&&!d.hidden&&c.offsetParent)nx()},a)}});
var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target)}})},{threshold:.1});
q('.ib,.pt,.hd,.tl5 li,details,.cm,.art h3,.site').forEach(function(x){if(x.closest('.ct'))return;x.classList.add('rv');io.observe(x)});
var co=new IntersectionObserver(function(es){es.forEach(function(e){if(!e.isIntersecting)return;co.unobserve(e.target);var n=+e.target.dataset.n,s=null;function f(ts){s=s||ts;var p=Math.min((ts-s)/1400,1);e.target.textContent=Math.round(n*p);if(p<1)requestAnimationFrame(f)}requestAnimationFrame(f)})});
q('[data-n]').forEach(function(x){co.observe(x)});
var m=q('.mock')[0];if(m&&matchMedia('(pointer:fine)').matches){m.onmousemove=function(e){var r=m.getBoundingClientRect(),x=(e.clientX-r.left)/r.width-.5,y=(e.clientY-r.top)/r.height-.5;m.style.transform='perspective(900px) rotateY('+x*9+'deg) rotateX('+-y*9+'deg)'};m.onmouseleave=function(){m.style.transform=''}}
var f=q('#fw')[0];if(f)f.onsubmit=function(e){e.preventDefault();var v=new FormData(f);var t='Olá! Sou '+v.get('n')+(v.get('l')?' da loja '+v.get('l'):'')+'. '+v.get('m');window.open('https://wa.me/'+q('.wa')[0].href.split('wa.me/')[1].split('?')[0]+'?text='+encodeURIComponent(t),'_blank','noopener')};
if(d.body.dataset.pv){var pg=q('.pg');var r=function(){var s=(location.hash||'#inicio').slice(1);if(!q('.pg[data-p="'+s+'"]').length)s='inicio';pg.forEach(function(p){p.hidden=p.dataset.p!==s;if(p.dataset.p==s)d.title=p.dataset.title});q('#mn a').forEach(function(a){a.classList.toggle('on',a.getAttribute('href')=='#'+s)});scrollTo({top:0,behavior:'instant'});q('.pg:not([hidden]) .ct').forEach(function(t){t.scrollLeft=0});if(mb&&nv)nv.classList.remove('open')};addEventListener('hashchange',r);r()}

var ld=d.getElementById('ld'),de=d.documentElement,dl=matchMedia('(prefers-reduced-motion: reduce)').matches?120:650;
function ldOff(){de.classList.add('ldd');setTimeout(function(){de.classList.remove('ldn','ldd')},320)}
if(de.classList.contains('ldn')){addEventListener('load',function(){setTimeout(ldOff,150)});setTimeout(ldOff,2500)}
addEventListener('pageshow',function(e){if(e.persisted){if(ld)ld.classList.remove('on');de.classList.remove('ldn','ldd')}});
d.addEventListener('click',function(e){var a=e.target.closest&&e.target.closest('a[href]');
if(!a||!ld||e.defaultPrevented||e.button||e.metaKey||e.ctrlKey||e.shiftKey||e.altKey||a.target=='_blank'||a.hasAttribute('download'))return;
var h=a.getAttribute('href')||'',pv=d.body.dataset.pv;
if(pv){if(h.charAt(0)!='#'||h.length<2||!q('.pg[data-p="'+h.slice(1)+'"]').length||h=='#'+(location.hash||'#inicio').slice(1))return}
else{var u;try{u=new URL(a.href,location.href)}catch(x){return}if(u.origin!=location.origin||(u.pathname==location.pathname&&u.search==location.search))return}
e.preventDefault();if(mb&&nv){nv.classList.remove('open');mb.setAttribute('aria-expanded','false')}
ld.classList.add('on');
setTimeout(function(){if(pv){location.hash=h;setTimeout(function(){ld.classList.remove('on')},200)}else{try{sessionStorage.setItem('ld','1')}catch(x){}location.href=a.href}},dl)});
})();
JS;
