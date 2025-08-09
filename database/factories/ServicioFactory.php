<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ServicioFactory extends Factory
{
    public function definition(): array
    {
        $nombre = $this->faker->unique()->randomElement([
            'Diseño Web', 'Ecommerce', 'Branding', 'SEO', 'SEM', 'Social Media',
            'Fotografía', 'Video', 'UI/UX', 'Landing Pages'
        ]);
        return [
            'nombre' => $nombre,
            'slug' => Str::slug($nombre),
            'descripcion' => $this->faker->paragraph(),
            'orden' => $this->faker->numberBetween(0, 10),
        ];
    }
}
