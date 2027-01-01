<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('visit_checkins')) {
            Schema::create('visit_checkins', function (Blueprint $table) {
                $table->id();
                $table->foreignId('company_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('visit_plan_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
                $table->string('status', 32)->default('checked_in'); // checked_in, ordered, no_order, closed, checked_out
                $table->string('reason', 120)->nullable();
                $table->text('notes')->nullable();
                $table->decimal('latitude', 10, 7)->nullable();
                $table->decimal('longitude', 10, 7)->nullable();
                $table->string('photo_path')->nullable();
                $table->timestamp('checked_in_at')->useCurrent();
                $table->timestamp('checked_out_at')->nullable();
                $table->timestamps();

                $table->index(['company_id', 'user_id', 'checked_in_at']);
            });
        }

        if (! Schema::hasTable('delivery_proofs')) {
            Schema::create('delivery_proofs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('company_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('invoice_id')->constrained()->cascadeOnDelete();
                $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
                $table->string('recipient_name', 150)->nullable();
                $table->string('signature_path')->nullable();
                $table->string('photo_path')->nullable();
                $table->decimal('latitude', 10, 7)->nullable();
                $table->decimal('longitude', 10, 7)->nullable();
                $table->text('notes')->nullable();
                $table->timestamp('delivered_at')->useCurrent();
                $table->timestamps();

                $table->index(['company_id', 'invoice_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_proofs');
        Schema::dropIfExists('visit_checkins');
    }
};
