<?php

namespace Tests\Feature;

use App\Models\Producto;
use App\Models\User;
use App\Models\Venta;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Qase\PHPUnitReporter\Attributes\QaseId;
use Tests\TestCase;

class PosRegresionTest extends TestCase
{
    use DatabaseTransactions;

    #[QaseId(10)]
    public function test_cp_r1_bloquea_venta_de_medicamento_controlado_sin_receta(): void
    {
        $cajero = User::where('email', 'cajero@mibotica.test')->firstOrFail();
        $producto = Producto::where('activo', true)->where('stock', '>=', 2)->firstOrFail();
        $producto->update(['requiere_receta' => true]);

        $stockInicial = (int) $producto->stock;
        $ventasIniciales = Venta::count();

        $response = $this->actingAs($cajero)->post(route('pos.store'), [
            'items_json' => json_encode([
                ['id' => $producto->id, 'cantidad' => 1],
            ]),
            'metodo_pago' => 'Efectivo',
            'tipo_comprobante' => 'boleta',
            'descuento' => 0,
            'con_receta' => false,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');

        $producto->refresh();
        $this->assertSame($stockInicial, (int) $producto->stock);
        $this->assertSame($ventasIniciales, Venta::count());
    }

    #[QaseId(11)]
    public function test_cp_r2_rechaza_cantidades_cero_o_negativas_en_pos(): void
    {
        $cajero = User::where('email', 'cajero@mibotica.test')->firstOrFail();
        $producto = Producto::where('activo', true)->where('stock', '>=', 5)->firstOrFail();

        $stockInicial = (int) $producto->stock;
        $ventasIniciales = Venta::count();

        foreach ([0, -3] as $cantidadInvalida) {
            $response = $this->actingAs($cajero)->post(route('pos.store'), [
                'items_json' => json_encode([
                    ['id' => $producto->id, 'cantidad' => $cantidadInvalida],
                ]),
                'metodo_pago' => 'Efectivo',
                'tipo_comprobante' => 'ticket',
                'descuento' => 0,
                'con_receta' => true,
            ]);

            $response->assertRedirect();
            $response->assertSessionHas('error');
        }

        $producto->refresh();
        $this->assertSame($stockInicial, (int) $producto->stock);
        $this->assertSame($ventasIniciales, Venta::count());
    }
}