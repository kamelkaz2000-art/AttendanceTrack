<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();

            // المستخدم الذي نفّذ النشاط
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // نوع النشاط
            $table->string('action', 100);

            // وصف تفصيلي للنشاط
            $table->text('description');

            // المستخدم المستهدف بالعملية (إن وجد)
            $table->unsignedBigInteger('subject_id')->nullable();

            // نوع العنصر المستهدف، مثل User
            $table->string('subject_type')->nullable();

            // عنوان IP
            $table->string('ip_address', 45)->nullable();

            $table->timestamps();

            $table->index(['subject_type', 'subject_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
