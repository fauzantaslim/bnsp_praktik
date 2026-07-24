<?php

namespace Database\Factories;

use App\Models\Barang;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Barang>
 */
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
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'item_code' => 'BRG-' . $this->faker->unique()->randomNumber(5, true),
            'item_name' => ucwords($this->faker->words(3, true)),
            'category' => $this->faker->randomElement(['Elektronik', 'Pakaian', 'Makanan', 'Minuman', 'Alat Tulis', 'Peralatan Rumah', 'Olahraga']),
            'stock' => $this->faker->numberBetween(1, 200),
            'price' => $this->faker->randomFloat(2, 5000, 2500000),
        ];
    }
}
