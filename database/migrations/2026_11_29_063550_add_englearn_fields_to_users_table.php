<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('email');
            $table->string('role')->default('student')->after('password');
            $table->string('nis_nip')->nullable()->unique()->after('role');
            $table->string('phone', 13)->nullable()->after('nis_nip');
            $table->string('photo')->nullable()->after('phone');
            $table->unsignedBigInteger('class_id')->nullable()->after('photo');
            $table->boolean('two_factor_enabled')->default(false)->after('class_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'username', 'role', 'nis_nip', 'phone', 'photo', 'class_id', 'two_factor_enabled',
            ]);
        });
    }
};
