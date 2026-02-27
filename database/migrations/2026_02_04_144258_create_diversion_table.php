<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('diversion_source_records', function (Blueprint $table) {
            $table->id();
            $table->string('diversion_id')->comment('导流id');
            $table->string('source_app_id')->comment('来源App标识');
            $table->string('source_user_id')->comment('来源用户标识');
            $table->unsignedTinyInteger('sys')->comment('系统: 1-安卓 2-iOS');
            $table->string('aid', 128)->nullable()->comment('Android ID');
            $table->string('gid', 128)->nullable()->comment('Google ID');
            $table->string('ip_address', 45)->nullable()->comment('IP');

            $table->timestamp('actived_at')->nullable()->comment('激活时间');
            $table->timestamp('registered_at')->nullable()->comment('注册时间');

            $table->timestamps();

            $table->comment('上游导流记录表');

            $table->unique('diversion_id');
            $table->index(['aid']);
            $table->index(['gid']);
            $table->index(['ip_address']);
            $table->index(['created_at']);
        });

        Schema::create('diversion_partner_records', function (Blueprint $table) {
            $table->id();
            $table->string('diversion_id')->comment('导流id');
            $table->string('partner_app_id')->comment('回传通知的App');
            $table->string('source_user_id')->comment('我方用户ID');
            $table->timestamp('actived_at')->nullable()->comment('激活时间');
            $table->timestamp('registered_at')->nullable()->comment('注册时间');
            $table->timestamps();

            $table->comment('导流点击记录表');

            $table->unique('diversion_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diversion_click_records');
    }
};
