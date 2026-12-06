<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Pedido;
use App\Models\PedidoLinea;
use App\Models\Producto;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * El detalle del pedido pinta la miniatura de cada línea, así que el
 * controlador debe traer lineas.producto. Sin eso, en local —donde
 * preventLazyLoading está activo— la ficha responde 500.
 *
 * El mecanismo de lazy loading prohibido no se dispara dentro del ciclo de
 * petición de las pruebas, así que se mide el síntoma: una sola consulta a
 * `producto` para todas las líneas, en vez de una por línea.
 */
class PedidoDetalleTest extends TestCase
{
    use RefreshDatabase;

    private Usuario $cliente;

    private Usuario $admin;

    private Pedido $pedido;

    protected function setUp(): void
    {
        parent::setUp();

        Rol::insert([
            ['rol_id' => 1, 'nombre' => 'Administrador'],
            ['rol_id' => 2, 'nombre' => 'Cliente'],
        ]);
        Categoria::insert([['categoria_id' => 1, 'nombre' => 'Ternos']]);

        $this->cliente = Usuario::create([
            'nombre_usuario' => 'cliente1',
            'nombre_completo' => 'Cliente Uno',
            'password' => Hash::make('secret123'),
            'rol_id' => 2,
            'direccion' => 'Calle 1',
            'correo' => 'cliente1@example.com',
        ]);

        $this->admin = Usuario::create([
            'nombre_usuario' => 'admin1',
            'nombre_completo' => 'Admin Uno',
            'password' => Hash::make('secret123'),
            'rol_id' => 1,
            'direccion' => 'Calle 2',
            'correo' => 'admin1@example.com',
        ]);

        $this->pedido = Pedido::create([
            'usuario_id' => $this->cliente->usuario_id,
            'subtotal' => 200,
            'iva' => 30,
            'total' => 230,
            'estado' => Pedido::ESTADO_PENDIENTE,
            'numero_comprobante' => '001-001-000000001',
        ]);

        foreach ([['Terno de prueba', 'terno-2p-caballero.jpg'], ['Saco de prueba', 'saco-sastre-caballero.jpg']] as $i => [$nombre, $imagen]) {
            $producto = Producto::create([
                'nombre' => $nombre,
                'precio' => 100,
                'categoria_id' => 1,
                'imagen_url' => 'img/productos/modelos/' . $imagen,
            ]);

            PedidoLinea::create([
                'pedido_id' => $this->pedido->pedido_id,
                'producto_id' => $producto->producto_id,
                'tipo' => 'talla',
                'producto_nombre' => $nombre,
                'talla' => (string) (40 + $i),
                'cantidad' => 1,
                'precio_unitario' => 100,
                'subtotal' => 100,
            ]);
        }
    }

    /**
     * @return array<int, string>
     */
    private function consultasAProducto(): array
    {
        return collect(DB::getQueryLog())
            ->pluck('query')
            ->filter(fn (string $sql) => str_contains($sql, 'from "producto"'))
            ->values()
            ->all();
    }

    public function test_el_cliente_ve_el_detalle_con_una_sola_consulta_de_producto(): void
    {
        DB::flushQueryLog();
        DB::enableQueryLog();

        $response = $this->actingAs($this->cliente)
            ->get(route('pedidos.show', $this->pedido->pedido_id));

        DB::disableQueryLog();

        $response->assertOk()
            ->assertSee('Terno de prueba')
            ->assertSee('Saco de prueba')
            ->assertSee('terno-2p-caballero.jpg')
            ->assertSee('saco-sastre-caballero.jpg');

        $this->assertCount(
            1,
            $this->consultasAProducto(),
            'Las dos líneas deben resolverse con una sola consulta a producto (lineas.producto).'
        );
    }

    public function test_el_panel_ve_el_detalle_con_una_sola_consulta_de_producto(): void
    {
        DB::flushQueryLog();
        DB::enableQueryLog();

        $response = $this->actingAs($this->admin)
            ->get(route('admin.pedidos.show', $this->pedido->pedido_id));

        DB::disableQueryLog();

        $response->assertOk()
            ->assertSee('Terno de prueba')
            ->assertSee('Saco de prueba');

        $this->assertCount(
            1,
            $this->consultasAProducto(),
            'El detalle del panel también pinta miniaturas: necesita lineas.producto.'
        );
    }
}
