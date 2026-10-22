<?php

require_once(__DIR__ . "/settings.php");

require_once(__DIR__ . "/../../autoloader.php");

$settings = [
  'credentials' => $uspw,
  'username' => "Stangbot",
  'power' => "User:Stangbot/Power",
  'script' => "Script 5",
  'url' => "https://pt.wikipedia.org/w/api.php",
  'maxlag' => 4,
  'file' => __DIR__ .  "/log.log",
  'replicasDB' => "ptwiki",
  'personalDB' => "s54852__stangbots"
];

$robot = new Bot();

$pages = array("Ajuda:Página de testes/1", "Ajuda:Página de testes/2", "Ajuda:Página de testes/3", "Ajuda:Página de testes/4", "Ajuda Discussão:Página de testes/1", "Ajuda Discussão:Página de testes/2", "Ajuda Discussão:Página de testes/3", "Ajuda Discussão:Página de testes/4");

$template = "<!--não apague esta linha-->{{página de testes}}<!--não apague esta linha-->
<!--Escreva abaixo da linha! -------------------------------- -->";

// Horas desde a última edição, menos de 24
$time = 2;

foreach ($pages as $key => $value) {

  $params = [
    "action" => "query",
    "prop" => "revisions",
    "titles" => $value,
    "rvprop" => "timestamp|content",
    "rvlimit" => "1",
    "rvslots" => "main"
  ];

  $result = $robot->api->request($params);

  if(isset($result['query']['pages']['-1'])){
    echo $robot->log->log("A página " . $value . " não existe. Pulando...\r\n");
    continue;
  }

  // Obtendo timestamp e conteúdo
  foreach ($result['query']['pages'] as $key => $value) {
    $lastedit = $result['query']['pages'][$key]['revisions']['0']['timestamp'];
    $content = $result['query']['pages'][$key]['revisions']['0']['slots']['main']['*'];
  }

  if($content==$template){
    echo $robot->log->log("A página " . $value . " já está vazia. Pulando...\r\n");
    continue;
  }

  // Checando intervalo da última edição
  $timenow = new DateTime(date("Y-m-d H:i:s"));
  $lastedit = new DateTime($lastedit);

  $timediff = $lastedit->diff($timenow);

  $hours = $timediff->h;
  $days = $timediff->d;

  if($hours<$time&&$days==0){
    echo $robot->log->log("A página " . $value . " foi editada pela última vez recentemente. Pulando...\r\n");
    continue;
  }

  // Editando
  $robot->edit($value, $template, "[[WP:Bot|bot]]: limpando página de testes", 1, 1);

}

// Fechar log
$robot->bye($robot->script . " concluído!\r\n");

?>