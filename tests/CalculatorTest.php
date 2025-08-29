<?php
use PHPUnit\Framework\TestCase;

use App\Calculator;

class CalculatorTest extends TestCase
{
    private $calculator;

    protected function setUp(): void
    {
        $this->calculator = new Calculator();
    }

    public function testSomar()
    {
        $a = 5;
        $b = 10;
        $esperado = 15; 
        $resultado = $this->calculator->somar($a, $b);
        $this->assertEquals($esperado, $resultado);
    }

    public function testSomarNumerosNegativos()
    {
        $a = -5;
        $b = -10;
        $esperado = -15;
        $resultado = $this->calculator->somar($a, $b);
        $this->assertEquals($esperado, $resultado);
    }

    public function testSomarComzero()
    {
        $a = 10;
        $b = 0;
        $esperado = 10;
        $resultado = $this->calculator->somar($a, $b);
        $this->assertEquals($esperado, $resultado);
    }
    public function testSubtrair()
    {
        $a = 10;
        $b = 5;
        $esperado = 5;
        $resultado = $this->calculator->subtrair($a, $b);
        $this->assertEquals($esperado, $resultado);
    }
        public function testSubtrairresultadozero()
    {
        $a = 10;
        $b = 10;
        $esperado = 0;
        $resultado = $this->calculator->subtrair($a, $b);
        $this->assertEquals($esperado, $resultado);
    }
    public function testMultiplicar()
    {
        $a = 5;
        $b = 10;
        $esperado = 50;
        // $a = 2;
        // $b = -3;
        // $esperado = 6;
        $resultado = $this->calculator->multiplicar($a, $b);
        $this->assertEquals($esperado, $resultado);
    }
        public function testMultiplicarNeg()
    {
        $a = 2;
        $b = -3;
        $esperado = -6;
        $resultado = $this->calculator->multiplicar($a, $b);
        $this->assertEquals($esperado, $resultado);
    }
    public function testDividir()
    {
        $a = 10;
        $b = 2;
        $esperado = 5;
        // $a = 5;
        // $b = 2;
        // $esperado = 2.5;
        // $a = 10;
        // $b = 0; // Deve lançar exceção       
        if ($b != 0) {
            $resultado = $this->calculator->dividir($a, $b);
            $this->assertEquals($esperado, $resultado);
        } else {
            $this->expectException(\InvalidArgumentException::class);
            $this->calculator->dividir($a, $b);
        }
    }
    public function testDividirresulvirgula()
    {
        $a = 5;
        $b = 2;
        $esperado = 2.5;
        // $a = 10;
        // $b = 0; // Deve lançar exceção       
        if ($b != 0) {
            $resultado = $this->calculator->dividir($a, $b);
            $this->assertEquals($esperado, $resultado);
        } else {
            $this->expectException(\InvalidArgumentException::class);
            $this->calculator->dividir($a, $b);
        }
    }
    public function testDividirzero()
    {
        $a = 10;
        $b = 0; // Deve lançar exceção
        $this->expectException(\InvalidArgumentException::class);
        $this->calculator->dividir($a, $b);
    }
    public function testPotencia()
    {
        $base = 2;
        $expoente = 3;
        $esperado = 8;
        // $base = 2;
        // $expoente = -2;
        // $esperado = 0.25;
        // $base = 3;
        // $expoente = 0;
        // $esperado = 1; 
        $resultado = $this->calculator->potencia($base, $expoente);
        $this->assertEquals($esperado, $resultado);
    }
    public function testPotenciaNegativa()
    {
        $base = 2;
        $expoente = -2;
        $esperado = 0.25;
        // $base = 3;
        // $expoente = 0;
        // $esperado = 1; 
        $resultado = $this->calculator->potencia($base, $expoente);
        $this->assertEquals($esperado, $resultado);
    }
        public function testPotenciazero()
    {
        $base = 3;
        $expoente = 0;
        $esperado = 1; 
        $resultado = $this->calculator->potencia($base, $expoente);
        $this->assertEquals($esperado, $resultado);
    }
    public function testRaizQuadrada()
    {
        $numero = 16;
        $esperado = 4;
        // $numero = 0;
        // $esperado = 0;
        // $numero = -16;
        // $esperado = -4; 

        if ($numero < 0) {
            $this->expectException(\InvalidArgumentException::class);
            $this->calculator->raizQuadrada($numero);
        } else {
            $resultado = $this->calculator->raizQuadrada($numero);
            $this->assertEquals($esperado, $resultado);
        }
    }
    public function testRaizQuadradaZero()
    {
        $numero = 0;
        $esperado = 0;
        // $numero = -16;
        // $esperado = -4; 

        if ($numero < 0) {
            $this->expectException(\InvalidArgumentException::class);
            $this->calculator->raizQuadrada($numero);
        } else {
            $resultado = $this->calculator->raizQuadrada($numero);
            $this->assertEquals($esperado, $resultado);
        }
    }
        public function testRaizQuadradaneg()
    {
        $numero = -16;
        $esperado = -4; 

        if ($numero < 0) {
            $this->expectException(\InvalidArgumentException::class);
            $this->calculator->raizQuadrada($numero);
        } else {
            $resultado = $this->calculator->raizQuadrada($numero);
            $this->assertEquals($esperado, $resultado);
        }
    }
    public function testFatorial()
    {
        $numero = 5;
        $esperado = 120;
        // $numero = 0;
        // $esperado = 1;
        // $numero = -5; // Deve lançar exceção
        if ($numero < 0) {
            $this->expectException(\InvalidArgumentException::class);
            $this->calculator->fatorial($numero);
        } else {
            $resultado = $this->calculator->fatorial($numero);
            $this->assertEquals($esperado, $resultado);
        }
    }
    public function testFatorialneg()
    {
        $numero = -5;
        $esperado = -1;
        // $numero = 0;
        // $esperado = 1;
        // $numero = -5; // Deve lançar exceção
        if ($numero < 0) {
            $this->expectException(\InvalidArgumentException::class);
            $this->calculator->fatorial($numero);
        } else {
            $resultado = $this->calculator->fatorial($numero);
            $this->assertEquals($esperado, $resultado);
        }
    }
    public function testFatorialzero()
    {
        $numero = 0;
        $esperado = 1;
        // $numero = -5; // Deve lançar exceção
        if ($numero < 0) {
            $this->expectException(\InvalidArgumentException::class);
            $this->calculator->fatorial($numero);
        } else {
            $resultado = $this->calculator->fatorial($numero);
            $this->assertEquals($esperado, $resultado);
        }
    }
    public function testFatorialNegativo()
    {
        $numero = -5; // Deve lançar exceção
        $this->expectException(\InvalidArgumentException::class);
        $this->calculator->fatorial($numero);
    }

    public function testehpar()
    {
        $numero = 4;
        $esperado = true;
        // $numero = 5;
        // $esperado = false; 
        $resultado = $this->calculator->ehPar($numero);
        $this->assertEquals($esperado, $resultado);
    }
    public function testehparImpar()
    {
        $numero = 5;
        $esperado = false;
        $resultado = $this->calculator->ehPar($numero);
        $resultado = $this->calculator->ehPar($numero);
        $this->assertEquals($esperado, $resultado);
    }

    public function testeMedia()
    {
        $a = 10;
        $b = 20;
        $esperado = 15;
        $resultado = $this->calculator->media([$a, $b]);
        // $b = 5;
        $resultado = $this->calculator->media([$a, $b]);
        $this->assertEquals($esperado, $resultado);
        // $this->expectException(\InvalidArgumentException::class);
        // $this->calculator->media([]);
    }
    public function testeMediaVazia()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->calculator->media([]);
    }
    public function testeMediaComValores()
    {
        $a = 10;
        $b = 20;
        $esperado = 15;
        $resultado = $this->calculator->media([$a, $b]);
        $this->assertEquals($esperado, $resultado);
        // $this->expectException(\InvalidArgumentException::class);
    }
       
    public function testeMaior()
    {
        $positivos = [1, 2, 3, 10, 5];
        $this->assertEquals(10, $this->calculator->maiorNumero($positivos));
        // $negativos = [-1, -2, -3, -10, -5];
        // $this->assertEquals(-1, $this->calculator->maiorNumero($negativos));
        // $misto = [-10, 0, 5, -2, 8];
        // $this->assertEquals(8, $this->calculator->maiorNumero($misto));
        $this->expectException(\InvalidArgumentException::class);
        $this->calculator->maiorNumero([]);
    }
     public function testeMaiorneg()
    {
        $negativos = [-1, -2, -3, -10, -5];
        $this->assertEquals(-1, $this->calculator->maiorNumero($negativos));
        // $misto = [-10, 0, 5, -2, 8];
        // $this->assertEquals(8, $this->calculator->maiorNumero($misto));
        $this->expectException(\InvalidArgumentException::class);
        $this->calculator->maiorNumero([]);
    }
         public function testeMaiorMisto()
    {
        $misto = [-10, 0, 5, -2, 8];
        $this->assertEquals(8, $this->calculator->maiorNumero($misto));
        $this->expectException(\InvalidArgumentException::class);
        $this->calculator->maiorNumero([]);
    }
}
