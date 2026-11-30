<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->string('password')->nullable()->after('whatsapp_number');
            $table->rememberToken()->after('media_link');
        });

        // Set initial hashed password based on normalized whatsapp_number for existing records
        $registrations = DB::table('registrations')->select('id', 'whatsapp_number')->get();
        foreach ($registrations as $reg) {
            $normalized = preg_replace('/[^0-9]/', '', (string) $reg->whatsapp_number);
            if (str_starts_with($normalized, '628')) {
                $normalized = '08' . substr($normalized, 3);
            } elseif (str_starts_with($normalized, '8')) {
                $normalized = '0' . $normalized;
            }
            if ($normalized !== '') {
                DB::table('registrations')->where('id', $reg->id)->update([
                    'password' => Hash::make($normalized),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropRememberToken();
            $table->dropColumn('password');
        });
    }
};
