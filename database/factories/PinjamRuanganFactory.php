<?php

namespace Database\Factories;

use App\Models\PinjamRuangan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;


/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PinjamRuangan>
 */
class PinjamRuanganFactory extends Factory
{

    protected $model = PinjamRuangan::class;

    public function definition(): array
    {
        return [
            'nama_ruangan' => $this->faker->randomElement(['Ruangan Ki Hadjar Dewantara, Ruangan R.A.Kartini, Ruangan Dewi Sartika, Ruangan dr.Wahidin Sudirohusodo']),
            'user_id' => User::factory(),
            'hari' => fake()->hari(),
            'tanggal' => fake()->tanggal(),
            'jam' => fake()->jam(),
        ];
    }
}
