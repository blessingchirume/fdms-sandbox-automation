<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('mobile')->nullable();

            // ZIMRA identity
            $table->string('zimra_tin_number')->nullable();
            $table->string('zimra_vat_number')->nullable();
            $table->string('zimra_registered_name')->nullable();
            $table->string('zimra_registered_address')->nullable();

            // Tenant DB credentials
            $table->string('db_host');
            $table->unsignedInteger('db_port')->default(3306);
            $table->string('db_database');
            $table->string('db_username');
            $table->text('db_password'); // encrypted

            // Tax Info DB credentials
            $table->string('taxdb_host');
            $table->unsignedInteger('taxdb_port')->default(3306);
            $table->string('taxdb_database');
            $table->string('taxdb_username');
            $table->text('taxdb_password'); // encrypted
            $table->string('taxdb_table')->default('tax_info');

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};

