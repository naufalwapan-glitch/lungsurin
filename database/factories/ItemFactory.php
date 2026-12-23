<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
class ItemFactory extends Factory {
    public function definition(): array {
        return ['name'=>fake()->randomElement(['Kipas angin','Rak buku','Rice cooker','Meja lipat','Ember']),
            'description'=>'Data contoh. Masih layak pakai.','condition'=>'Baik',
            'location'=>'Kos contoh','photo'=>'items/contoh.jpg'];
    }
}
