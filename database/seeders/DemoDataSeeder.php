<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cliente;
use App\Models\Servicio;
use App\Models\Portafolio;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Crea 6 clientes y 8 servicios
        Cliente::factory(6)->create();
        Servicio::factory(8)->create();

        // Crea 18 proyectos de portafolio
        Portafolio::factory(18)->create();
    }
}
