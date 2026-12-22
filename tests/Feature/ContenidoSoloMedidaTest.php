<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContenidoSoloMedidaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_la_portada_no_muestra_precios(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertDontSee('$');
    }

    public function test_el_catalogo_filtra_solo_por_publico_y_prenda(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertDontSee('categorias/', false);
        $response->assertSee('publico=caballero', false);
        $response->assertSee('tipo_prenda=abrigo', false);

        $catalogo = $this->get(route('catalogo'));
        $catalogo->assertOk();
        $catalogo->assertSee('Hechura desde');
        $catalogo->assertDontSee('categorias/', false);

        $this->get('/categorias/1')->assertRedirect(route('catalogo'));
    }

    public function test_la_home_explica_el_proceso_a_medida(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Eliges la prenda y la tela');
        $response->assertSee('Tomamos tus medidas');
        $response->assertSee('Prueba con hilvanes');
        $response->assertSee('Entrega');
        $response->assertDontSee('por talla');
    }

    public function test_la_ayuda_es_una_guia_de_medidas_por_patron(): void
    {
        $response = $this->get(route('ayuda'));

        $response->assertOk();
        $response->assertSee('Guía de medidas por patrón');
        $response->assertSee('Caballero');
        $response->assertSee('Dama');
        $response->assertSee('Niño');
        $response->assertSee('Cómo tomar cada medida');
        $response->assertDontSee('Guía de tallas');
    }

    public function test_las_politicas_son_solo_a_medida(): void
    {
        $response = $this->get(route('politicas'));

        $response->assertOk();
        $response->assertSee('Las prendas confeccionadas a medida no admiten devolución');
        $response->assertSee('15 días');
        $response->assertSee('se pide un anticipo');
        $response->assertDontSee('Ternos por talla');
    }

    public function test_los_terminos_separan_hechura_iva_y_anticipo(): void
    {
        $response = $this->get(route('terminos'));

        $response->assertOk();
        $response->assertSee('no incluyen IVA');
        $response->assertSee('se pide un anticipo');
    }

    public function test_quienes_somos_se_presenta_como_demostracion(): void
    {
        $response = $this->get(route('quienes.somos'));

        $response->assertOk();
        $response->assertSee('proyecto personal de demostración');
        $response->assertDontSee('Doña');
    }

    public function test_ninguna_pagina_publica_muestra_textos_pendientes(): void
    {
        foreach (['home', 'catalogo', 'quienes.somos', 'ayuda', 'politicas', 'terminos', 'login', 'register'] as $ruta) {
            $this->get(route($ruta))
                ->assertOk()
                ->assertSee('Proyecto de demostración.')
                ->assertDontSee('[COMPLETAR')
                ->assertDontSee('[REVISAR')
                ->assertDontSee('pendiente de configurar');
        }
    }

    public function test_el_aviso_de_demostracion_se_puede_desactivar(): void
    {
        config(['app.demo' => false]);

        $this->get(route('register'))
            ->assertOk()
            ->assertDontSee('Proyecto de demostración.')
            ->assertDontSee('Esta tienda es una demostración');
    }
}
