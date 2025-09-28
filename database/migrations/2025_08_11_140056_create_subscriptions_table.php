<?php

use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users');

            $table->unsignedBigInteger('plan_id');
            $table->foreign('plan_id')->references('id')->on('plans');
            $table->string('period')->default(Plan::YEARLY_DURATION);
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->decimal('amount', 12, 2);//1200.99$
            $table->string('payment_status')->default(Subscription::PAYEMENT_STATUS_NO_PAYEMENT_REQUIRED);
            $table->string('status')->default(Subscription::STATUS_ACTIF);
            $table->string('session_id')->nullable();
            $table->integer('card_count')->default(0);
            $table->integer('pocket_count')->default(0);
            $table->integer('transaction_count')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
