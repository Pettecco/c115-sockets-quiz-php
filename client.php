<?php

$host = "127.0.0.1";
$port = 8081;

$socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
socket_connect($socket, $host, $port);

for ($i = 0; $i < 2; $i++) {
  $msg = socket_read($socket, 1024);
  echo $msg . "\n";

  $answer = readline("Digite sua resposta (1-4): ");
  socket_write($socket, $answer, strlen($answer));
}

$result = socket_read($socket, 1024);

echo "\n=== Resultado ===\n";
echo $result . "\n";

socket_close($socket);
