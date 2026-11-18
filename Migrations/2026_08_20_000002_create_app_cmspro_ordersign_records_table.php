<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('app_cmspro_ordersign_records')) {
            return;
        }

        Schema::create('app_cmspro_ordersign_records', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('主键ID');
            $table->unsignedBigInteger('user_id')->comment('用户ID');
            $table->string('user_name', 50)->comment('用户姓名(冗余)');
            $table->string('meal_type', 20)->comment('餐别：breakfast-早餐 lunch-午餐 dinner-晚餐');
            $table->string('meal_name', 20)->comment('餐别名称(冗余)');
            $table->date('sign_date')->comment('签到日期');
            $table->time('sign_time')->comment('签到时间');
            $table->unsignedTinyInteger('is_late')->default(0)->comment('是否超时：0-正常 1-超时');
            $table->string('remark', 200)->nullable()->comment('备注');
            $table->unsignedTinyInteger('status')->default(1)->comment('状态：0-已取消 1-已确认');
            $table->timestamp('create_time')->nullable()->comment('创建时间');
            $table->timestamp('update_time')->nullable()->comment('更新时间');

            $table->index('user_id');
            $table->index('meal_type');
            $table->index('sign_date');
            $table->index(['user_id', 'sign_date']);
        });

        DB::statement("ALTER TABLE `app_cmspro_ordersign_records` COMMENT '订餐签到记录表'");
    }

    public function down(): void
    {
        Schema::dropIfExists('app_cmspro_ordersign_records');
    }
};
