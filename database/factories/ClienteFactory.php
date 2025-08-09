<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ClienteFactory extends Factory
{
    public function definition(): array
    {
        $nombre = $this->faker->unique()->company();
        return [
            'nombre' => $nombre,
            'slug' => Str::slug($nombre),
            'logo_path' => null,
            'sitio_web' => $this->faker->optional()->url(),
            'email' => $this->faker->optional()->companyEmail(),
            'telefono' => $this->faker->optional()->phoneNumber(),
            'notas' => $this->faker->optional()->sentence(),
        ];
    }
}
