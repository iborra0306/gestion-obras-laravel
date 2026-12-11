<?php

namespace Tests\Feature;

use App\Models\Obra;
use App\Models\ParteEspecialista;
use App\Models\ParteProveedor;
use App\Models\Proveedor;
use App\Models\Trabajador;
use App\Models\User;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Errores encontrados tras cerrar el bloque 6: que no vuelvan a aparecer. */
class CorreccionesTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_semilla_crea_tres_usuarios_distintos()
    {
        config(['app.admin.email' => 'admin@test.com']);

        $this->seed(UsersTableSeeder::class);

        $this->assertSame(3, User::count());
        $this->assertSame('Jefe', User::where('email', 'jefe@test.com')->value('name'));
    }

    public function test_un_parte_de_especialista_puede_estar_pagado()
    {
        $parte = ParteEspecialista::factory()->create(['estado_pago' => 'pagado']);

        $this->assertSame('pagado', $parte->fresh()->estado_pago);
    }

    public function test_se_pueden_subir_archivos_a_un_trabajador()
    {
        Storage::fake();
        $this->actingAs(User::factory()->create());
        $trabajador = Trabajador::factory()->create();

        $this->post(route('bitacoras.archivos', ['trabajadores', $trabajador->id]), [
            'archivo' => UploadedFile::fake()->create('contrato.pdf', 5, 'application/pdf'),
        ])->assertRedirect();

        $this->assertSame(1, $trabajador->archivos()->count());
    }

    public function test_se_pueden_anadir_observaciones_a_la_ficha_de_gastos()
    {
        $this->actingAs(User::factory()->create());
        $gasto = Obra::factory()->create()->gasto;   // la ficha se crea con la obra

        $this->post(route('bitacoras.observaciones', ['gastos', $gasto->id]), ['texto' => 'Licencia pedida'])
            ->assertRedirect();

        $this->assertSame(1, $gasto->observaciones()->count());
    }

    public function test_el_listado_de_proveedores_suma_el_importe_de_sus_partes()
    {
        $this->actingAs(User::factory()->create());
        $proveedor = Proveedor::factory()->create();
        ParteProveedor::factory()->create(['proveedor_id' => $proveedor->id, 'importe' => 1000]);
        ParteProveedor::factory()->create(['proveedor_id' => $proveedor->id, 'importe' => 250.5]);

        $this->get(route('proveedores.index'))->assertOk()->assertSee('1.250,50 €');
    }
}
