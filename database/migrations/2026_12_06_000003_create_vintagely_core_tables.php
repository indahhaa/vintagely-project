<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores')->cascadeOnDelete();
            $table->string('code', 20);
            $table->string('name');
            $table->string('supplier')->nullable();
            $table->date('purchased_at');
            $table->unsignedBigInteger('modal_cost');
            $table->unsignedBigInteger('extra_cost')->default(0);
            $table->unsignedInteger('estimated_qty');
            $table->unsignedBigInteger('hpp_per_pcs')->default(0);
            $table->boolean('is_archived')->default(false);
            $table->timestamps();

            $table->unique(['store_id', 'id']);
            $table->unique(['store_id', 'code']);
        });

        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('store_id');
            $table->unsignedBigInteger('bale_id');
            $table->string('sku', 40);
            $table->string('name');
            $table->string('category', 60);
            $table->string('size', 20);
            $table->string('color', 40)->nullable();
            $table->string('grade', 20);
            $table->text('defect_notes')->nullable();
            $table->string('photo_path')->nullable();
            $table->unsignedBigInteger('cost_price');
            $table->unsignedBigInteger('target_price');
            $table->enum('publish_state', ['draft', 'active'])->default('draft');
            $table->enum('status', ['Tersedia', 'Booked', 'Terjual', 'Rugi/Cacat'])->default('Tersedia');
            $table->timestamps();

            $table->unique(['store_id', 'id']);
            $table->unique(['store_id', 'sku']);
            $table->index(['store_id', 'publish_state', 'status']);

            $table->foreign(['store_id', 'bale_id'])
                ->references(['store_id', 'id'])
                ->on('bales')
                ->cascadeOnDelete();
        });

        Schema::create('sales_channels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores')->cascadeOnDelete();
            $table->string('name', 60);
            $table->decimal('admin_percent', 5, 2)->default(0);
            $table->unsignedBigInteger('admin_fixed_fee')->default(0);
            $table->timestamps();

            $table->unique(['store_id', 'id']);
        });

        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('store_id');
            $table->unsignedBigInteger('sales_channel_id');
            $table->date('sold_at');
            $table->unsignedBigInteger('subtotal')->default(0);
            $table->unsignedBigInteger('discount_total')->default(0);
            $table->unsignedBigInteger('final_total')->default(0);
            $table->unsignedBigInteger('admin_fee_total')->default(0);
            $table->timestamps();

            $table->unique(['store_id', 'id']);
            $table->foreign(['store_id', 'sales_channel_id'])
                ->references(['store_id', 'id'])
                ->on('sales_channels');
        });

        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('store_id');
            $table->unsignedBigInteger('sale_id');
            $table->unsignedBigInteger('item_id')->unique();
            $table->unsignedBigInteger('sale_price');
            $table->unsignedBigInteger('discount')->default(0);
            $table->unsignedBigInteger('final_price');
            $table->unsignedBigInteger('admin_fee_snapshot')->default(0);
            $table->unsignedBigInteger('hpp_snapshot');
            $table->timestamps();

            $table->foreign(['store_id', 'sale_id'])
                ->references(['store_id', 'id'])
                ->on('sales')
                ->cascadeOnDelete();

            $table->foreign(['store_id', 'item_id'])
                ->references(['store_id', 'id'])
                ->on('items');
        });

        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores')->cascadeOnDelete();
            $table->string('category', 50);
            $table->string('note');
            $table->unsignedBigInteger('amount');
            $table->date('spent_at');
            $table->timestamps();
        });

        Schema::create('shopping_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores')->cascadeOnDelete();
            $table->string('title');
            $table->enum('status', ['draft', 'confirmed'])->default('draft');
            $table->timestamps();

            $table->unique(['store_id', 'id']);
        });

        Schema::create('shopping_plan_lines', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('store_id');
            $table->unsignedBigInteger('shopping_plan_id');
            $table->string('item_name');
            $table->unsignedInteger('qty')->default(1);
            $table->unsignedBigInteger('estimated_cost')->default(0);
            $table->timestamps();

            $table->foreign(['store_id', 'shopping_plan_id'])
                ->references(['store_id', 'id'])
                ->on('shopping_plans')
                ->cascadeOnDelete();
        });

        Schema::create('monthly_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores')->cascadeOnDelete();
            $table->char('period', 7);
            $table->unsignedBigInteger('omset')->default(0);
            $table->unsignedBigInteger('admin_fee')->default(0);
            $table->unsignedBigInteger('hpp_sold')->default(0);
            $table->unsignedBigInteger('defect_loss')->default(0);
            $table->unsignedBigInteger('opex')->default(0);
            $table->bigInteger('net_profit')->default(0);
            $table->timestamps();

            $table->unique(['store_id', 'period']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monthly_summaries');
        Schema::dropIfExists('shopping_plan_lines');
        Schema::dropIfExists('shopping_plans');
        Schema::dropIfExists('expenses');
        Schema::dropIfExists('sale_items');
        Schema::dropIfExists('sales');
        Schema::dropIfExists('sales_channels');
        Schema::dropIfExists('items');
        Schema::dropIfExists('bales');
    }
};
