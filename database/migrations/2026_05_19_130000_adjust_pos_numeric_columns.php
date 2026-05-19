<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::statement('ALTER TABLE products MODIFY price DECIMAL(15,2) NOT NULL DEFAULT 100.00');
        DB::statement('ALTER TABLE products MODIFY stock DECIMAL(12,2) NOT NULL DEFAULT 100.00');
        DB::statement('ALTER TABLE transactions MODIFY transaction_no VARCHAR(255) NOT NULL');
        DB::statement('ALTER TABLE transactions MODIFY total_price DECIMAL(15,2) NOT NULL DEFAULT 100.00');
        DB::statement('ALTER TABLE transactions_details MODIFY quantity DECIMAL(12,2) NOT NULL DEFAULT 100.00');
        DB::statement('ALTER TABLE transactions_details MODIFY unit_price DECIMAL(15,2) NOT NULL DEFAULT 100.00');
        DB::statement('ALTER TABLE transactions_details MODIFY subtotal DECIMAL(15,2) NOT NULL DEFAULT 100.00');
    }

    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::statement('ALTER TABLE products MODIFY price DECIMAL(4,1) NOT NULL DEFAULT 100.0');
        DB::statement('ALTER TABLE products MODIFY stock DECIMAL(4,1) NOT NULL DEFAULT 100.0');
        DB::statement('ALTER TABLE transactions MODIFY transaction_no DECIMAL(4,1) NOT NULL DEFAULT 100.0');
        DB::statement('ALTER TABLE transactions MODIFY total_price DECIMAL(4,1) NOT NULL DEFAULT 100.0');
        DB::statement('ALTER TABLE transactions_details MODIFY quantity DECIMAL(4,1) NOT NULL DEFAULT 100.0');
        DB::statement('ALTER TABLE transactions_details MODIFY unit_price DECIMAL(4,1) NOT NULL DEFAULT 100.0');
        DB::statement('ALTER TABLE transactions_details MODIFY subtotal DECIMAL(4,1) NOT NULL DEFAULT 100.0');
    }
};
