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
        Schema::create('standard_elements', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('header_text', 50)->default('INVOICE');
            $table->string('unique_id', 50);
            $table->date('issue_date');
            $table->date('due_date');
            $table->string('business_name', 255);
            $table->text('business_address');
            $table->jsonb('client_info');
            
            $table->string('po_number', 100)->nullable();
            $table->string('project_name', 255)->nullable();
            $table->string('attention_to', 255)->nullable();
            $table->text('notes')->nullable();
            $table->text('terms_and_conditions')->nullable();
            $table->decimal('late_fee_percentage', 5, 2)->nullable();
            $table->decimal('tax_rate', 5, 2)->nullable();
            $table->decimal('discount_percentage', 5, 2)->nullable();
            $table->text('shipping_address')->nullable();
            $table->string('billing_contact_email', 255)->nullable();
            $table->string('billing_contact_phone', 50)->nullable();
            $table->string('custom_field_1', 255)->nullable();
            $table->text('custom_field_2')->nullable();
            
            $table->jsonb('settings')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('standard_elements');
    }
};
