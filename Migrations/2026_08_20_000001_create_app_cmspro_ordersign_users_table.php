<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('app_cmspro_ordersign_users')) {
            return;
        }

        Schema::create('app_cmspro_ordersign_users', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('主键ID');
            $table->string('name', 50)->comment('姓名');
            $table->string('password', 255)->comment('密码(加密存储)');
            $table->string('phone', 20)->nullable()->comment('手机号');
            $table->string('department', 100)->nullable()->comment('部门/科室');
            $table->unsignedTinyInteger('status')->default(1)->comment('状态：0-禁用 1-启用');
            $table->timestamp('last_login_at')->nullable()->comment('最后登录时间');
            $table->timestamp('create_time')->nullable()->comment('创建时间');
            $table->timestamp('update_time')->nullable()->comment('更新时间');

            $table->index('status');
            $table->index('name');
        });

        DB::statement("ALTER TABLE `app_cmspro_ordersign_users` COMMENT '订餐签到用户表'");
    }

    public function down(): void
    {
        Schema::dropIfExists('app_cmspro_ordersign_users');
    }
};
