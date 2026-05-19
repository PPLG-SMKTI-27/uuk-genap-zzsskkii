<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default(User::ROLE_PETUGAS)->after('email')->index();
        });

        DB::table('users')->orderBy('id')->eachById(function (object $user): void {
            DB::table('users')
                ->where('id', $user->id)
                ->update([
                    'role' => $user->id === 1 ? User::ROLE_ADMIN : User::ROLE_PETUGAS,
                ]);
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->string('invoice_number')->nullable()->after('id')->unique();
            $table->foreignId('user_id')->nullable()->after('invoice_number')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->dropUnique(['invoice_number']);
            $table->dropColumn('invoice_number');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
