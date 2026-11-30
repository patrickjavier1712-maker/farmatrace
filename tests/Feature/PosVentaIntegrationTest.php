<?php

namespace Tests\Feature;

use App\Models\Producto;
use App\Models\User;
use App\Models\Venta;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Qase\PHPUnitReporter\Attributes\QaseId;
use Tests\TestCase;

class PosVentaIntegrationTest extends TestCase
{
    use DatabaseTransactions;

    #[QaseId(6)]
    public function test_cp_i1_persistencia_de_venta_pos_y_descuento_atomico_de_stock(): void
    {
        $cajero = User::where('email', 'cajero@mibotica.test')->firstOrFail();
        $producto = Producto::where('activo', true)->where('stock', '>=', 5)->firstOrFail();
        $stockInicial = (int) $producto->stock;
        $cantidadVendida = 2;

        $response = $this->actingAs($cajero)->post(route('pos.store'), [
            'items_json' => json_encode([
                ['id' => $producto->id, 'cantidad' => $cantidadVendida],
            ]),
            'metodo_pago' => 'Efectivo',
            'tipo_comprobante' => 'boleta',
            'descuento' => 0,
            'con_receta' => true,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('ok');

        $producto->refresh();
        $this->assertSame($stockInicial - $cantidadVendida, (int) $producto->stock);

        $ultimaVenta = Venta::latest('id')->first();
        $this->assertNotNull($ultimaVenta);
        $this->assertSame('pagada', $ultimaVenta->estado);
        $this->assertEquals(round((float) $producto->precio_venta * $cantidadVendida, 2), (float) $ultimaVenta->total);
    }

    #[QaseId(7)]
    public function test_cp_i2_rollback_transaccional_al_superar_stock_disponible(): void
    {
        $cajero = User::where('email', 'cajero@mibotica.test')->firstOrFail();
        $producto = Producto::where('activo', true)->where('stock', '>=', 1)->firstOrFail();
        $stockInicial = (int) $producto->stock;
        $ventasIniciales = Venta::count();

        $response = $this->actingAs($cajero)->post(route('pos.store'), [
            'items_json' => json_encode([
                ['id' => $producto->id, 'cantidad' => $stockInicial + 1],
            ]),
            'metodo_pago' => 'Yape',
            'tipo_comprobante' => 'ticket',
            'descuento' => 0,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');

        $producto->refresh();
        $this->assertSame($stockInicial, (int) $producto->stock);
        $this->assertSame($ventasIniciales, Venta::count());
    }

    #[QaseId(9)]
    public function test_cp_f2_control_de_acceso_rbac_en_gestion_de_personal(): void
    {
        $cajero = User::where('email', 'cajero@mibotica.test')->firstOrFail();
        $admin = User::where('email', 'admin@mibotica.test')->firstOrFail();

        $this->actingAs($cajero)
            ->get(route('personal.index'))
            ->assertStatus(403);

        $this->actingAs($admin)
            ->get(route('personal.index'))
            ->assertStatus(200);
    }
}