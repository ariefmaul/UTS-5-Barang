<?php

namespace Database\Factories;

use App\Models\Barang;
use Illuminate\Database\Eloquent\Factories\Factory;

class BarangFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Barang::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'nama_barang' => $this->faker->word() . ' ' . $this->faker->randomElement(['Pro', 'X', '2025', 'Edition']),
            'kode_barang' => strtoupper($this->faker->bothify('?' . '???') . $this->faker->numerify('###')),
            'harga_barang' => $this->faker->numberBetween(100000, 20000000),
        ];
    }
}
