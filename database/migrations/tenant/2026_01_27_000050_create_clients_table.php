<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::connection('tenant')->hasTable('clients')) {
            Schema::connection('tenant')->create('clients', function (Blueprint $table) {
                $table->id();
                $table->string('name')->nullable();
                $table->string('email')->nullable();
                $table->string('phone')->nullable();
                $table->string('address')->nullable();
                $table->string('tax_number')->nullable();
                $table->string('buyer_register_name')->nullable();
                $table->string('buyer_trade_name')->nullable();
                $table->string('buyer_address')->nullable();
                $table->string('province')->nullable();
                $table->string('city')->nullable();
                $table->string('street')->nullable();
                $table->string('house_no')->nullable();
                $table->string('district')->nullable();
                $table->string('vat_number')->nullable();
                $table->string('buyer_tin')->nullable();
                $table->string('phone_no')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('clients');
    }
};

