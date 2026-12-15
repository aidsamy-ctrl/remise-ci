<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/Remise.php';

class RemiseTest extends TestCase
{
    public function testCalculRemiseStandard(): void
    {
        $remise = new Remise();
        $this->assertEqualsWithDelta(10.0, $remise->calcul(100.0), 0.001);
        $this->assertEqualsWithDelta(5.5, $remise->calcul(55.0), 0.001);
    }

    public function testCalculRemiseZero(): void
    {
        $remise = new Remise();
        $this->assertEqualsWithDelta(0.0, $remise->calcul(0.0), 0.001);
    }
}
