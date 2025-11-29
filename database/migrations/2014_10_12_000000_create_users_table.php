<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('contact', 15)->nullable();

            $table->string('password');
            $table->rememberToken();
            $table->timestamps();

            // ========== ADD ALL YOUR CUSTOM COLUMNS HERE ==========
            $table->boolean('is_admin')->default(0);
            $table->boolean('is_active')->default(1);           // ← THIS WAS MISSING!

            // Cash & balance
            $table->decimal('payincash', 10, 2)->default(0);
            $table->decimal('payoutcash', 10, 2)->default(0);
            $table->decimal('cash', 10, 2)->default(0);
            $table->decimal('card', 10, 2)->default(0);
            $table->decimal('bank', 10, 2)->default(0);
            $table->decimal('consumer_credit', 10, 2)->default(0);
            $table->decimal('hand_money', 10, 2)->default(0);
            $table->integer('bill_count')->default(0);

            // Permission flags (all default 0, first user will override)
            $table->boolean('home_view')->default(0);
            $table->boolean('order_view')->default(0);
            $table->boolean('product_view')->default(0);
            $table->boolean('product_add')->default(0);
            $table->boolean('product_edit')->default(0);
            $table->boolean('product_delete')->default(0);
            $table->boolean('user_view')->default(0);
            $table->boolean('user_add')->default(0);
            $table->boolean('user_edit')->default(0);
            $table->boolean('user_delete')->default(0);
            $table->boolean('user_status')->default(0);

            $table->boolean('caregory_view')->default(0);     // ← typo: category
            $table->boolean('caregory_add')->default(0);
            $table->boolean('caregory_edit')->default(0);
            $table->boolean('caregory_delete')->default(0);

            $table->boolean('supplier_view')->default(0);
            $table->boolean('supplier_add')->default(0);
            $table->boolean('supplier_edit')->default(0);
            $table->boolean('supplier_delete')->default(0);

            $table->boolean('customer_view')->default(0);
            $table->boolean('customer_add')->default(0);
            $table->boolean('customer_edit')->default(0);
            $table->boolean('customer_delete')->default(0);
            $table->boolean('customer_pay')->default(0);

            $table->boolean('payin_out')->default(0);
            $table->boolean('payin')->default(0);
            $table->boolean('payout')->default(0);           // ← you had this in register but not in DB

            $table->boolean('addstore_view')->default(0);
            $table->boolean('addstore_list')->default(0);
            $table->boolean('addstore_bill')->default(0);
            $table->boolean('quick_addstore')->default(0);
            // =======================================================
        });

        // Insert the first super admin with FULL permissions
        DB::table('users')->insert([
            'name'              => 'Harith Athukorala',
            'email'             => 'athukoralaharith@gmail.com',
            'contact'           => '0769783829',
            'password'          => bcrypt('12341234'), // Change this in production!
            'email_verified_at' => now(),
            'remember_token'    => Str::random(10),
            'created_at'        => now(),
            'updated_at'        => now(),

            // Most important ones
            'is_admin'          => 1,
            'is_active'         => 1,

            // Give full access
            'home_view'         => 1,
            'order_view'        => 1,
            'product_view'      => 1, 'product_add' => 1, 'product_edit' => 1, 'product_delete' => 1,
            'user_view'         => 1, 'user_add' => 1, 'user_edit' => 1, 'user_delete' => 1, 'user_status' => 1,
            'caregory_view'     => 1, 'caregory_add' => 1, 'caregory_edit' => 1, 'caregory_delete' => 1,
            'supplier_view'     => 1, 'supplier_add' => 1, 'supplier_edit' => 1, 'supplier_delete' => 1,
            'customer_view'     => 1, 'customer_add' => 1, 'customer_edit' => 1, 'customer_delete' => 1, 'customer_pay' => 1,
            'payin_out'         => 1, 'payin' => 1, 'payout' => 1,
            'addstore_view'     => 1, 'addstore_list' => 1, 'addstore_bill' => 1, 'quick_addstore' => 1,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};