<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('waitlists', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('restaurant_id')->constrained()->cascadeOnDelete();
            $table->string('customer_name');
            $table->string('phone')->nullable();
            $table->integer('party_size')->default(2);
            $table->integer('estimated_wait_minutes')->default(15);
            $table->string('status')->default('waiting'); // waiting, seated, cancelled, no_show
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamps();
        });

        Schema::create('delivery_zones', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('restaurant_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->json('polygon_coordinates')->nullable();
            $table->decimal('delivery_fee', 10, 2)->default(0.00);
            $table->decimal('min_order_amount', 10, 2)->default(0.00);
            $table->integer('estimated_minutes')->default(30);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('restaurant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('vehicle_type')->default('motorcycle'); // motorcycle, bicycle, car, scooter
            $table->string('license_number')->nullable();
            $table->boolean('is_available')->default(true);
            $table->decimal('current_lat', 10, 7)->nullable();
            $table->decimal('current_lng', 10, 7)->nullable();
            $table->timestamps();
        });

        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('restaurant_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('contact_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('payment_terms')->default('Net 30');
            $table->integer('lead_time_days')->default(3);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('restaurant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('supplier_id')->constrained()->cascadeOnDelete();
            $table->string('po_number')->unique();
            $table->string('status')->default('draft'); // draft, sent, partially_received, received, cancelled
            $table->date('ordered_at')->nullable();
            $table->date('expected_delivery')->nullable();
            $table->decimal('total', 12, 2)->default(0.00);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('purchase_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('inventory_item_id')->constrained()->cascadeOnDelete();
            $table->decimal('quantity', 12, 3);
            $table->decimal('unit_cost', 10, 2);
            $table->decimal('received_qty', 12, 3)->default(0.00);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_order_items');
        Schema::dropIfExists('purchase_orders');
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('drivers');
        Schema::dropIfExists('delivery_zones');
        Schema::dropIfExists('waitlists');
    }
};
