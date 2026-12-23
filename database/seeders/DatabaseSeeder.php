<?php
namespace Database\Seeders;
use App\Models\{User, Category, Item};
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder {
    public function run(): void {
        User::factory()->create(['email'=>'admin@lungsurin.test','password'=>'password123'])->forceFill(['role'=>'admin'])->save();
        $user = User::factory()->create(['email'=>'user@lungsurin.test','password'=>'password123','whatsapp'=>'6280000000000']);
        foreach (['Elektronik','Perabot','Alat masak','Buku'] as $n) {
            Item::factory(2)->for($user)->for(Category::create(['name'=>$n]))->create();
        }
    }
}
