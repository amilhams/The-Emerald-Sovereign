<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('room_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('base_price', 12, 2);
            $table->integer('capacity');
            $table->text('image_url')->nullable();
            $table->timestamps();
        });

        // Migrasi data dari rooms lama ke room_types
        // Setiap room yang ada menjadi satu room_type
        $rooms = DB::table('rooms')->get();
        foreach ($rooms as $room) {
            DB::table('room_types')->insert([
                'name'        => $room->name,
                'description' => null,
                'base_price'  => $room->price,
                'capacity'    => $room->capacity,
                'image_url'   => $room->image_url,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('room_types');
    }
};

