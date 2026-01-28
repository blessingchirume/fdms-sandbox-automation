<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('credit_notes')) {
            Schema::create('credit_notes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('invoice_id')->constrained('invoices')->cascadeOnDelete();
                $table->unsignedBigInteger('invoice_item_id')->nullable();
                $table->decimal('amount', 15, 2);
                $table->decimal('tax_percent', 5, 2)->nullable();
                $table->text('receipt_notes')->nullable();
                $table->string('original_receipt_id');
                $table->string('qr_url')->nullable();
                $table->string('fiscal_reference')->nullable();
                $table->longText('fiscal_response')->nullable();
                $table->timestamp('fiscalized_at')->nullable();
                $table->timestamps();

                $table->foreign('invoice_item_id')->references('id')->on('invoice_items')->nullOnDelete();
            });
        } else {
            // Ensure columns exist if table was created previously without them
            Schema::table('credit_notes', function (Blueprint $table) {
                if (!Schema::hasColumn('credit_notes', 'fiscal_response')) {
                    $table->longText('fiscal_response')->nullable();
                }
                if (!Schema::hasColumn('credit_notes', 'fiscalized_at')) {
                    $table->timestamp('fiscalized_at')->nullable();
                }
                if (!Schema::hasColumn('credit_notes', 'qr_url')) {
                    $table->string('qr_url')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('credit_notes');
    }
};

