<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Producto;
use App\Models\Categoria;

class ProductoApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_puede_guardar_un_producto()
    {
        $categoria = Categoria::factory()->create();

        $data = [
            'nombre' => 'Laptop Gamer',
            'descripcion' => 'Laptop con GPU dedicada',
            'precio' => 1599.99,
            'stock' => 5,
            'sku' => 'LP-001',
            'activo' => true,
            'categoria_id' => $categoria->id,
        ];

        $response = $this->postJson('/api/guardar-productos', $data);

        $response->assertStatus(201)
                 ->assertJsonStructure(['id', 'nombre', 'precio', 'categoria_id']);

        $this->assertDatabaseHas('productos', ['nombre' => 'Laptop Gamer']);
    }

    public function test_puede_mostrar_un_producto()
    {
        $producto = Producto::factory()->create(['nombre' => 'Teclado Mecánico']);

        $response = $this->getJson("/api/consultar-un-productos/{$producto->id}");

        $response->assertStatus(200)
                 ->assertJson([
                     'id' => $producto->id,
                     'nombre' => $producto->nombre,
                 ]);
    }

    public function test_puede_eliminar_un_producto()
    {
        $producto = Producto::factory()->create();

        $response = $this->deleteJson("/api/eliminar-productos/{$producto->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('productos', ['id' => $producto->id]);
    }
}