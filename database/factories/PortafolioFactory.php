<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Cliente;
use App\Models\Servicio;

class PortafolioFactory extends Factory
{
    public function definition(): array
    {
        $titulo = $this->faker->sentence(3);
        return [
            'titulo' => $titulo,
            'slug' => Str::slug($titulo.'-'.$this->faker->unique()->numberBetween(1,9999)),
            'cliente_id' => Cliente::inRandomOrder()->value('id') ?? Cliente::factory(),
            'servicio_id' => Servicio::inRandomOrder()->value('id') ?? Servicio::factory(),
            'extracto' => $this->faker->text(140),
            'descripcion' => '<p>'.$this->faker->paragraph(4).'</p>',
            'cover_path' => null, // puedes poblar con placeholders luego
            'url_demo' => $this->faker->optional()->url(),
            'fecha_proyecto' => $this->faker->optional()->date(),
            'destacado' => $this->faker->boolean(25),
            'meta_title' => $this->faker->optional()->sentence(6),
            'meta_description' => $this->faker->optional()->text(150),
        ];
    }
}
