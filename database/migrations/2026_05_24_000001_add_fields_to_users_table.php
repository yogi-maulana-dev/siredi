<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nim')->nullable()->comment('Nomor Induk Mahasiswa');
            $table->string('nip')->nullable()->comment('Nomor Induk Pegawai');
            $table->string('faculty')->nullable()->comment('Fakultas');
            $table->string('study_program')->nullable()->comment('Program Studi');
            $table->string('avatar')->nullable()->comment('Path foto profil');
            $table->text('bio')->nullable()->comment('Biografi singkat');
            $table->string('registration_number')->nullable()->unique()->comment('Nomor registrasi unik');

            $table->index('faculty');
            $table->index('study_program');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nim','nip','faculty','study_program','avatar','bio','registration_number']);
        });
    }
};
