<?php

namespace Tests\Unit;

use App\Support\NumeroALetras;
use PHPUnit\Framework\TestCase;
use Qase\PHPUnitReporter\Attributes\QaseId;

class NumeroALetrasTest extends TestCase
{
    #[QaseId(4)]
    public function test_cp_u1_valida_valores_limite_inferiores_y_centena_exacta(): void
    {
        $this->assertSame('CERO CON 00/100', NumeroALetras::soles(0.00));
        $this->assertSame('CIEN CON 00/100', NumeroALetras::soles(100.00));
    }

    #[QaseId(5)]
    public function test_cp_u2_valida_particion_de_equivalencia_en_importes_compuestos_y_miles(): void
    {
        $this->assertSame('CIENTO VEINTITRES CON 45/100', NumeroALetras::soles(123.45));
        $this->assertSame('MIL CON 50/100', NumeroALetras::soles(1000.50));
    }
}