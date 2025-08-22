<?php

use PHPUnit\Framework\TestCase;
use App\Calculator;


class CalculatorTest extends TestCase {
    private $calculator;

    protected function setUp(): void {
        $this->$calculator = new Calculator();
    }

    public function testSomar(){
        $a = 5;
        $b = 3;
        $esperado = 8;
        $resultado = $this->$calculator->somar($a, $b);
        $this->assertEquals($esperado, $resultado);
    }

    public function testSubtrair(){
        $a = 10;
        $b = 4;
        $esperado = 6;
        $resultado = $this->$calculator->subtrair($a, $b);
        $this->assertEquals($esperado, $resultado);
    }

    public function testMultiplicar(){
        $a = 7;
        $b = 6;
        $esperado = 42;
        $resultado = $this->$calculator->multiplicar($a, $b);
        $this->assertEquals($esperado, $resultado);
    }

    public function testDividir(){
        $a = 20;
        $b = 4;
        $esperado = 5;
        $resultado = $this->$calculator->dividir($a, $b);
        $this->assertEquals($esperado, $resultado);
    }

    public function testPotencia (){ //teste de potência
        $a = 3;
        $b = 3;
        $esperado = 27;
        $resultado = $this->$calculator->potencia($a, $b);
        $this->assertEquals($esperado, $resultado);
    }

    public function testeRaizQuadrada(){ //teste de raiz quadrada
        $a = 49;
        $esperado = 7;
        $resultado = $this->$calculator->raizQuadrada($a);
        $this->assertEquals($esperado, $resultado);
    }

    pub
    
}

    