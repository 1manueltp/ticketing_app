<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tipe_tikets', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100)->unique();
            $table->string('kode_awal')->nullable()->unique();
            $table->timestamps();
        });

        Schema::table('tikets', function (Blueprint $table) {
            $table->foreignId('tipe_tiket_id')->nullable();
        });

        foreach (['reguler', 'premium'] as $kode) {
            $id = DB::table('tipe_tikets')->insertGetId([
                'nama' => ucfirst($kode),
                'kode_awal' => $kode,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            DB::table('tikets')->where('tipe', $kode)->update(['tipe_tiket_id' => $id]);
        }

        Schema::table('tikets', function (Blueprint $table) {
            $table->unsignedBigInteger('tipe_tiket_id')->nullable(false)->change();
            $table->foreign('tipe_tiket_id')->references('id')->on('tipe_tikets')->restrictOnDelete();
        });
        Schema::table('tikets', fn (Blueprint $table) => $table->dropColumn('tipe'));
    }

    public function down(): void
    {
        if (DB::table('tipe_tikets')->whereNull('kode_awal')->exists()
            || DB::table('tipe_tikets')->get()->contains(fn ($type) => $type->nama !== ucfirst($type->kode_awal))) {
            throw new RuntimeException('Pulihkan tipe tiket bawaan dan hapus tipe tambahan sebelum rollback.');
        }

        Schema::table('tikets', fn (Blueprint $table) => $table->enum('tipe', ['reguler', 'premium'])->default('reguler'));
        foreach (DB::table('tipe_tikets')->get() as $type) {
            DB::table('tikets')->where('tipe_tiket_id', $type->id)->update(['tipe' => $type->kode_awal]);
        }
        Schema::table('tikets', fn (Blueprint $table) => $table->dropConstrainedForeignId('tipe_tiket_id'));
        Schema::dropIfExists('tipe_tikets');
    }
};
