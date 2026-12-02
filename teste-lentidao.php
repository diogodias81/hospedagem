<?php
$url = 'http://' . '127.0.0.1' . ':8080' . '/hospedagens';

for ($i = 1; $i <= 3; $i++) {
    $inicio = microtime(true);
    $resposta = @file_get_contents($url);
    $tempo = round(microtime(true) - $inicio, 3);
    echo "Teste $i: $tempo segundos" . PHP_EOL;
}
