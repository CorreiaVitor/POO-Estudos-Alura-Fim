<?php
require __DIR__ . '/autoload.php';

use ScreenMatch\Calculos\ConversorNotaEstrela;
use ScreenMatch\Exception\NotaInvalidaException;
use ScreenMatch\Model\Episodio;
use ScreenMatch\Model\Genero;
use ScreenMatch\Model\Serie;


$serie = new Serie('friends', 1997, Genero::Comedia, 10, 20, 30);
$episodio = new Episodio($serie, 'piloto', 1);

try {
    $episodio->avalia(10);
    $episodio->avalia(45);

    $conversor = new ConversorNotaEstrela();

    echo $conversor->converte($episodio) . PHP_EOL;
} catch (NotaInvalidaException $e) {
    echo 'Um problema aconteceu: ' . $e->getMessage() . PHP_EOL;
}
