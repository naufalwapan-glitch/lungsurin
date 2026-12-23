<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('whatsapp')->nullable();
            $t->string('role')->default('user');
        });
        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
            $t->timestamps();
        });
        Schema::create('items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('category_id')->constrained();
            $t->string('name');
            $t->text('description');
            $t->string('condition');
            $t->string('location');
            $t->string('photo');
            $t->string('status')->default('tersedia');
            $t->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('items');
        Schema::dropIfExists('categories');
        Schema::table('users', fn(Blueprint $t) => $t->dropColumn(['whatsapp', 'role']));
    }
};
