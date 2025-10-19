<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CategoriaModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_puede_crear_una_categoria_con_varios_productos()
    {
        $categoria = Categoria::factory()->create();

        $productos = Producto::factory()->count(3)->create([
            'categoria_id' => $categoria->id,
        ]);

        $this->assertEquals(3, $categoria->productos()->count());
        $this->assertInstanceOf(Producto::class, $categoria->productos()->first());
    }

    public function test_puede_consultar_todos_los_productos_de_una_categoria()
    {
        $categoria = Categoria::factory()->create();
        $productos = Producto::factory()->count(2)->create([
            'categoria_id' => $categoria->id,
        ]);

        $productosRelacionados = $categoria->productos;
        $this->assertCount(2, $productosRelacionados);
    }
}