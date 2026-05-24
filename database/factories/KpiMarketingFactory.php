<?php

namespace Database\Factories;

use App\Models\KpiMarketing;
use Illuminate\Database\Eloquent\Factories\Factory;

class KpiMarketingFactory extends Factory
{
    protected $model = KpiMarketing::class;

    public function definition(): array
    {
        $kpis = ['Sales', 'Report'];
        $karyawans = ['Budi', 'Adi', 'Rara', 'Doni', 'Siti', 'Joko'];
        $deadline = '2022-01-10';
        $actual = $this->faker->dateTimeBetween('2022-01-05', '2022-01-13')->format('Y-m-d');

        return [
            'tasklist' => 'Tasklist ' . $this->faker->unique()->numberBetween(14, 1000),
            'kpi' => $this->faker->randomElement($kpis),
            'karyawan' => $this->faker->randomElement($karyawans),
            'deadline' => $deadline,
            'aktual' => $actual,
        ];
    }
}
