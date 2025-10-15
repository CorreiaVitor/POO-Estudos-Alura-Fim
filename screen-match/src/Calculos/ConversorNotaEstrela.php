<?php

namespace ScreenMatch\Calculos;

use screenMatch\Model\Avaliavel;

class ConversorNotaEstrela
{

   public function converte(Avaliavel $avaliavel): float
   {
      try {
         $nota = $avaliavel->media();

        return round($nota) / 2;
      } catch (\Throwable $th) {
         echo $th->getMessage();
         return 0;
      }
   }
}
