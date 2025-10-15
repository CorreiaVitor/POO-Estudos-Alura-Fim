<?php
require_once __DIR__ . '/autoload.php';

use ScreenMatch\Model\{
    Filme,
    Serie,
    Episodio,
    Genero
};

use ScreenMatch\Calculos\{
    CalculadoraDeMaratona,
    ConversorNotaEstrela
};

$filme = new Filme('Thor', 2011, Genero::SuperHeroi, 180);

// var_dump($filme);

$filme->avalia(6);
$filme->avalia(6);
$filme->avalia(6);
$filme->avalia(6);

echo $filme->media() . PHP_EOL;

$serie = new Serie('friends', 1997, Genero::Comedia, 10, 20, 30);

$episodio = new Episodio($serie, 'piloto', 1);

echo $episodio->nome . PHP_EOL;

$serie->avalia(10);
$serie->avalia(10);
$serie->avalia(10);
$serie->avalia(10);

echo $serie->media() . PHP_EOL;

$calculadora = new CalculadoraDeMaratona();
$calculadora->inclui($filme);
$calculadora->inclui($serie);

$duracao = $calculadora->duracao();

echo $duracao . PHP_EOL;

$conversor = new ConversorNotaEstrela();

echo $conversor->converte($serie) . PHP_EOL . $conversor->converte($filme) . PHP_EOL;


