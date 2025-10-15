<?php

namespace ScreenMatch\Model;

use ScreenMatch\Exception\NotaInvalidaException;

trait ComAvaliacao
{
    protected array $notas;

    /**
     * @throws \NotaInvalidaException nota precisa ser entre 0 e 10
     */
    public function avalia(float $nota): void
    {
        if ($nota < 0 || $nota > 10) {
            throw new NotaInvalidaException("Nota precisa ser entre 0 e 10");
        }
        $this->notas[] = $nota;
    }

    public function media(): float
    {
        $somaDasNotas = array_sum($this->notas);
        $quantidaDedeNotas = count($this->notas);

        return $somaDasNotas / $quantidaDedeNotas;
    }
}
