<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('orders', 'paid_at')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->timestamp('paid_at')->nullable()->index();
            });
        }
        if (!Schema::hasColumn('order_items', 'product_type')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->string('product_type', 32)->nullable()->after('product_name');
            });
        }

        if (!Schema::hasTable('expenses')) {
            Schema::create('expenses', function (Blueprint $table) {
                $table->id();
                $table->string('category', 80);
                $table->string('business_area', 24)->default('overhead');
                $table->string('description');
                $table->decimal('amount', 12, 2);
                $table->date('expense_date')->index();
                $table->string('payment_method', 40)->nullable();
                $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        } elseif (!Schema::hasColumn('expenses', 'business_area')) {
            Schema::table('expenses', function (Blueprint $table) {
                $table->string('business_area', 24)->default('overhead')->after('category');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
        if (Schema::hasColumn('orders', 'paid_at')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropIndex(['paid_at']);
                $table->dropColumn('paid_at');
            });
        }
        if (Schema::hasColumn('order_items', 'product_type')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->dropColumn('product_type');
            });
        }
    }
};
