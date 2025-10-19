<?php

namespace Tests\Feature;

use App\Models\Producto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProductoTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }


   
    public function puede_listar_productos()
    {
        Producto::factory()->count(3)->create();

        $response = $this->getJson('/api/productos');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'message',
                     'data' => [
                         '*' => ['id', 'nombre', 'precio', 'descripcion', 'created_at', 'updated_at']
                     ]
                 ]);
    }

   
    public function crear_producto()
    {
        $productoData = [
            'nombre' => 'Producto Test',
            'precio' => 100.50,
            'descripcion' => 'Descripción de prueba'
        ];

        $response = $this->postJson('/api/productos', $productoData);

        $response->assertStatus(200)
                 ->assertJson([
                     'message' => 'Producto guardado correctamente',
                     'producto' => [
                         'nombre' => 'Producto Test',
                         'precio' => 100.50,
                         'descripcion' => 'Descripción de prueba'
                     ]
                 ]);

        $this->assertDatabaseHas('productos', ['nombre' => 'Producto Test']);
    }

   
    public function actualizar_producto()
    {
        $producto = Producto::factory()->create([
            'nombre' => 'Producto Original',
            'precio' => 50,
        ]);

        $updateData = [
            'nombre' => 'Producto Actualizado',
            'precio' => 75,
            'descripcion' => 'Nueva descripción'
        ];

        $response = $this->putJson("/api/productos/{$producto->id}", $updateData);

        $response->assertStatus(200)
                 ->assertJson([
                     'message' => 'Producto actualizado correctamente',
                     'producto' => [
                         'nombre' => 'Producto Actualizado',
                         'precio' => 75,
                         'descripcion' => 'Nueva descripción'
                     ]
                 ]);

        $this->assertDatabaseHas('productos', ['nombre' => 'Producto Actualizado']);
    }

   
    public function eliminar_producto()
    {
        $producto = Producto::factory()->create();

        $response = $this->deleteJson("/api/productos/{$producto->id}");

        $response->assertStatus(200)
                 ->assertJson(['message' => 'Producto eliminado']);

        $this->assertDatabaseMissing('productos', ['id' => $producto->id]);
    }

   
    public function obtener_producto_id()
    {
        $producto = Producto::factory()->create();

        $response = $this->getJson("/api/productos/{$producto->id}");

        $response->assertStatus(200)
                 ->assertJson([
                     'id' => $producto->id,
                     'nombre' => $producto->nombre,
                     'precio' => $producto->precio,
                     'descripcion' => $producto->descripcion
                 ]);
    }
}