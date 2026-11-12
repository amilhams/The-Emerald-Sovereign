<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

/**
 * Mengubah tabel rooms dari "tipe kamar dengan stock"
 * menjadi "unit kamar individual" yang berelasi ke room_types.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Step 1: Cek & tambah kolom baru jika belum ada (idempoten / safe against partial failure)
        Schema::table('rooms', function (Blueprint $table) {
            if (!Schema::hasColumn('rooms', 'room_type_id')) {
                $table->foreignId('room_type_id')->nullable()->after('id')->constrained('room_types');
            }
            if (!Schema::hasColumn('rooms', 'room_number')) {
                $table->string('room_number')->nullable()->after('room_type_id');
            }
            if (!Schema::hasColumn('rooms', 'status')) {
                $table->string('status')->default('available')->after('room_number');
            }
            if (!Schema::hasColumn('rooms', 'description')) {
                $table->text('description')->nullable()->after('status');
            }

            // Buat kolom lama nullable jika kolomnya masih ada
            if (Schema::hasColumn('rooms', 'name')) {
                $table->string('name')->nullable()->change();
            }
            if (Schema::hasColumn('rooms', 'capacity')) {
                $table->integer('capacity')->nullable()->change();
            }
            if (Schema::hasColumn('rooms', 'price')) {
                $table->decimal('price', 12, 2)->nullable()->change();
            }
            if (Schema::hasColumn('rooms', 'stock')) {
                $table->integer('stock')->nullable()->change();
            }
        });

        // Step 2: Migrasi data hanya jika kolom nama kamar lama masih ada
        if (Schema::hasColumn('rooms', 'name')) {
            $oldRooms = DB::table('rooms')->get();

            foreach ($oldRooms as $room) {
                // Cari room_type terkait
                $roomType = DB::table('room_types')
                    ->where('name', $room->name)
                    ->first();

                if (!$roomType) continue;

                $stock = $room->stock ?? 1;

                // Update unit utama
                DB::table('rooms')
                    ->where('id', $room->id)
                    ->update([
                        'room_type_id' => $roomType->id,
                        'room_number'  => str_pad($roomType->id, 3, '0', STR_PAD_LEFT) . '-001',
                        'status'       => 'available',
                        'updated_at'   => now(),
                    ]);

                // Insert unit tambahan jika stock > 1 dan belum pernah dibuat
                for ($i = 2; $i <= $stock; $i++) {
                    $unitNumber = str_pad($roomType->id, 3, '0', STR_PAD_LEFT) . '-' . str_pad($i, 3, '0', STR_PAD_LEFT);

                    $exists = DB::table('rooms')->where('room_number', $unitNumber)->exists();
                    if (!$exists) {
                        DB::table('rooms')->insert([
                            'room_type_id' => $roomType->id,
                            'room_number'  => $unitNumber,
                            'status'       => 'available',
                            'description'  => null,
                            'name'         => $room->name,
                            'capacity'     => $room->capacity,
                            'price'        => $room->price,
                            'stock'        => 0,
                            'created_at'   => now(),
                            'updated_at'   => now(),
                        ]);
                    }
                }
            }
        }

        // Step 3: Set room_number dan room_type_id NOT NULL & UNIQUE
        // Pastikan tidak ada null sebelum diubah
        DB::table('rooms')->whereNull('room_type_id')->update(['room_type_id' => 1]);
        $unassigned = DB::table('rooms')->whereNull('room_number')->get();
        foreach ($unassigned as $index => $row) {
            DB::table('rooms')->where('id', $row->id)->update([
                'room_number' => 'ROOM-' . str_pad($row->id, 3, '0', STR_PAD_LEFT)
            ]);
        }

        Schema::table('rooms', function (Blueprint $table) {
            $table->string('room_number')->nullable(false)->unique()->change();
            $table->foreignId('room_type_id')->nullable(false)->change();
        });

        // Step 4: Drop kolom lama jika masih ada
        Schema::table('rooms', function (Blueprint $table) {
            $dropCols = [];
            foreach (['name', 'capacity', 'price', 'stock', 'image_url'] as $col) {
                if (Schema::hasColumn('rooms', $col)) {
                    $dropCols[] = $col;
                }
            }
            if (!empty($dropCols)) {
                $table->dropColumn($dropCols);
            }
        });
    }

    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->string('name')->nullable();
            $table->integer('capacity')->nullable();
            $table->decimal('price', 12, 2)->nullable();
            $table->integer('stock')->default(1);
            $table->text('image_url')->nullable();
        });

        Schema::table('rooms', function (Blueprint $table) {
            if (Schema::hasColumn('rooms', 'room_type_id')) {
                $table->dropForeign(['room_type_id']);
                $table->dropColumn('room_type_id');
            }
            if (Schema::hasColumn('rooms', 'room_number')) {
                $table->dropUnique(['room_number']);
                $table->dropColumn('room_number');
            }
            if (Schema::hasColumn('rooms', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('rooms', 'description')) {
                $table->dropColumn('description');
            }
        });
    }
};
