<?php

namespace Database\Factories;

use App\Models\Organizacion;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password123'),
            'remember_token' => Str::random(10),
            'rol' => User::ROL_VOLUNTARIO,
            'telefono' => '9'.fake()->numerify('########'),
            'activo' => true,
            'acepto_privacidad_at' => now(),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => ['rol' => User::ROL_ADMIN]);
    }

    /** Usuario con rol organización y su organización (verificada por defecto). */
    public function organizacion(bool $verificada = true): static
    {
        return $this->state(fn () => ['rol' => User::ROL_ORGANIZACION])
            ->afterCreating(function (User $user) use ($verificada) {
                $organizacion = new Organizacion([
                    'nombre' => 'Asociación '.fake()->lastName(),
                    'tipo' => 'ong',
                    'descripcion' => 'Organización de prueba dedicada al trabajo comunitario en Huancayo.',
                ]);
                $organizacion->user_id = $user->id;
                $organizacion->verificada = $verificada;
                $organizacion->verificada_at = $verificada ? now() : null;
                $organizacion->save();
            });
    }

    public function inactivo(): static
    {
        return $this->state(fn () => ['activo' => false]);
    }
}
