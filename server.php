<?php


$host = '127.0.0.1';
$port = 8081;

$socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
socket_set_option($socket, SOL_SOCKET, SO_REUSEADDR, 1);
socket_bind($socket, $host, $port);
socket_listen($socket);

echo "Servidor aguardando conexão em $host:$port\n";

$client = socket_accept($socket);

$questions = [
  [
    "question" => "Qual país é conhecido como 'Terra do Sol Nascente'?",
    "options" => ["Japão", "China", "Tailândia", "Coreia do Sul"],
    "answer" => 0
  ],
  [
    "question" => "Qual especiaria é amplamente usada na culinária indiana e conhecida por sua cor amarela?",
    "options" => ["Canela", "Cardamomo", "Cúrcuma", "Pimenta-do-reino"],
    "answer" => 2
  ],
];

$results = [];
$score = 0;

foreach ($questions as $index => $q) {
  $msg = "Pergunta " . ($index + 1) . ": " . $q["question"] . "\n";
  foreach ($q["options"] as $i => $opt) {
    $msg .= ($i + 1) . ") $opt\n";
  }
  socket_write($client, $msg, strlen($msg));

  $answer = trim(socket_read($client, 1024));
  if (((int)$answer - 1) === $q["answer"]) {
    $results[] = "Questão " . ($index + 1) . ": Correta";
    $score++;
  } else {
    $results[] = "Questão " . ($index + 1) . ": Errada";
  }
}

$finalMsg = "Você acertou $score de " . count($questions) . " questões\n";
$finalMsg .= implode("\n", $results);
socket_write($client, $finalMsg, strlen($finalMsg));

socket_close($client);
socket_close($socket);
