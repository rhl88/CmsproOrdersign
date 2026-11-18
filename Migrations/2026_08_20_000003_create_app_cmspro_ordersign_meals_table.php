<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('app_cmspro_ordersign_meals')) {
            return;
        }

        Schema::create('app_cmspro_ordersign_meals', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('主键ID');
            $table->string('code', 20)->unique()->comment('餐别编码：breakfast/lunch/dinner');
            $table->string('name', 20)->comment('餐别名称');
            $table->string('start_time', 10)->comment('签到开始时间 HH:mm');
            $table->string('end_time', 10)->comment('签到结束时间 HH:mm');
            $table->string('icon', 50)->nullable()->comment('图标类名');
            $table->string('color', 20)->nullable()->comment('主题颜色');
            $table->unsignedTinyInteger('sort')->default(0)->comment('排序');
            $table->unsignedTinyInteger('status')->default(1)->comment('状态：0-禁用 1-启用');
            $table->timestamp('create_time')->nullable()->comment('创建时间');
            $table->timestamp('update_time')->nullable()->comment('更新时间');

            $table->index('status');
        });

        DB::statement("ALTER TABLE `app_cmspro_ordersign_meals` COMMENT '订餐签到餐别配置表'");

        $now = date('Y-m-d H:i:s');
        DB::table('app_cmspro_ordersign_meals')->insert([
            [
                'code' => 'breakfast',
                'name' => '早餐',
                'start_time' => '07:00',
                'end_time' => '07:30',
                'icon' => 'fa fa-coffee',
                'color' => '#f5a623',
                'sort' => 1,
                'status' => 1,
                'create_time' => $now,
                'update_time' => $now,
            ],
            [
                'code' => 'lunch',
                'name' => '午餐',
                'start_time' => '08:00',
                'end_time' => '10:00',
                'icon' => 'fa fa-cutlery',
                'color' => '#4a90d9',
                'sort' => 2,
                'status' => 1,
                'create_time' => $now,
                'update_time' => $now,
            ],
            [
                'code' => 'dinner',
                'name' => '晚餐',
                'start_time' => '14:00',
                'end_time' => '17:00',
                'icon' => 'fa fa-moon-o',
                'color' => '#9b59b6',
                'sort' => 3,
                'status' => 1,
                'create_time' => $now,
                'update_time' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('app_cmspro_ordersign_meals');
    }
};
