<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::connection('tenant')->hasTable('invoices')) {
            Schema::connection('tenant')->create('invoices', function (Blueprint $table) {
                $table->id();
                $table->string('invoice_number')->unique();
                $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();
                $table->string('currency', 10);
                $table->date('issue_date')->nullable();
                $table->date('due_date')->nullable();
                $table->string('status')->nullable();
                $table->decimal('subtotal', 15, 2)->default(0);
                $table->decimal('tax_amount', 15, 2)->default(0);
                $table->decimal('total_amount', 15, 2)->default(0);
                $table->string('fiscalization_reference')->nullable();
                $table->longText('fiscalization_response')->nullable();
                $table->timestamp('fiscalized_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('invoices');
    }
};

