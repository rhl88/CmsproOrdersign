<?php

namespace App\Apps\CmsproOrdersign;

use App\Models\ConfigGroup;
use App\Models\ConfigItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Install
{
    private const APP_ID = 'cmspro.ordersign';
    private const LOG_TAG = '[cmspro.ordersign][install] ';

    public function install(): void
    {
        $this->runMigrations();
        $this->seedDefaultConfigs();

        Log::info(self::LOG_TAG . '安装完成');
    }

    public function uninstall(): void
    {
        $this->removeConfigs();
        $this->rollbackMigrations();
        $this->clearAppCache();

        Log::info(self::LOG_TAG . '卸载完成');
    }

    public function upgrade(string $fromVersion, string $toVersion): void
    {
        $this->runMigrations();
        $this->seedDefaultConfigs();
        $this->clearAppCache();

        Log::info(self::LOG_TAG . "升级完成：{$fromVersion} → {$toVersion}");
    }

    protected function runMigrations(): void
    {
        $files = glob(__DIR__ . '/Migrations/*.php') ?: [];
        sort($files);

        foreach ($files as $file) {
            $migrationName = pathinfo($file, PATHINFO_FILENAME);

            if (DB::table('migrations')->where('migration', $migrationName)->exists()) {
                continue;
            }

            $migration = require $file;
            if (! is_object($migration) || ! method_exists($migration, 'up')) {
                continue;
            }

            try {
                $migration->up();

                DB::table('migrations')->insert([
                    'migration' => $migrationName,
                    'batch' => (int) DB::table('migrations')->max('batch') + 1,
                ]);
            } catch (\Throwable $e) {
                Log::error(self::LOG_TAG . '迁移执行失败', [
                    'file' => basename($file),
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    protected function rollbackMigrations(): void
    {
        $files = glob(__DIR__ . '/Migrations/*.php') ?: [];
        sort($files);

        foreach (array_reverse($files) as $file) {
            $migrationName = pathinfo($file, PATHINFO_FILENAME);

            if (! DB::table('migrations')->where('migration', $migrationName)->exists()) {
                continue;
            }

            $migration = require $file;
            if (! is_object($migration) || ! method_exists($migration, 'down')) {
                continue;
            }

            try {
                $migration->down();
                DB::table('migrations')->where('migration', $migrationName)->delete();
            } catch (\Throwable $e) {
                Log::error(self::LOG_TAG . '迁移回滚失败', [
                    'file' => basename($file),
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    protected function seedDefaultConfigs(): void
    {
        $manifest = $this->readManifest();
        if ($manifest === null) {
            return;
        }

        $manifestCodes = [];

        foreach (($manifest['config_groups'] ?? []) as $groupIndex => $groupDef) {
            $group = ConfigGroup::updateOrCreate(
                ['code' => $this->buildGroupCode((string) $groupDef['name'])],
                [
                    'name' => (string) $groupDef['title'],
                    'app_id' => self::APP_ID,
                    'sort' => (int) $groupIndex,
                    'status' => 1,
                ]
            );

            foreach (($groupDef['items'] ?? []) as $index => $item) {
                $code = $this->buildItemCode((string) $item['name']);
                $manifestCodes[] = $code;
                $this->upsertConfigItem((int) $group->id, $item, $code, (int) $index);
            }
        }

        $this->cleanupOrphanItems($manifestCodes);
        $this->cleanupOrphanGroups();
    }

    protected function upsertConfigItem(int $groupId, array $item, string $code, int $sort): void
    {
        $existing = ConfigItem::where('code', $code)->first();

        if ($existing !== null) {
            $existing->update([
                'group_id' => $groupId,
                'name' => (string) $item['title'],
                'type' => (string) ($item['type'] ?? 'text'),
                'tips' => (string) ($item['tips'] ?? ''),
                'sort' => $sort,
                'status' => 1,
            ]);
            return;
        }

        ConfigItem::create([
            'code' => $code,
            'group_id' => $groupId,
            'name' => (string) $item['title'],
            'type' => (string) ($item['type'] ?? 'text'),
            'value' => (string) ($item['value'] ?? ''),
            'tips' => (string) ($item['tips'] ?? ''),
            'sort' => $sort,
            'status' => 1,
        ]);
    }

    protected function cleanupOrphanItems(array $manifestCodes): void
    {
        ConfigItem::where('code', 'like', 'app_' . $this->normalizedAppId() . '_%')
            ->whereNotIn('code', $manifestCodes)
            ->delete();
    }

    protected function cleanupOrphanGroups(): void
    {
        ConfigGroup::where('app_id', self::APP_ID)
            ->whereDoesntHave('items')
            ->delete();
    }

    protected function removeConfigs(): void
    {
        $groupIds = ConfigGroup::where('app_id', self::APP_ID)->pluck('id')->all();

        if (! empty($groupIds)) {
            ConfigItem::whereIn('group_id', $groupIds)->delete();
        }

        ConfigItem::where('code', 'like', 'app_' . $this->normalizedAppId() . '_%')->delete();
        ConfigGroup::where('app_id', self::APP_ID)->delete();
    }

    protected function clearAppCache(): void
    {
        try {
            $codes = [
                'breakfast_start', 'breakfast_end',
                'lunch_start', 'lunch_end',
                'dinner_start', 'dinner_end',
                'allow_cross_meal', 'require_password', 'keep_login_days',
            ];

            foreach ($codes as $code) {
                cache()->forget('config_item_' . $this->buildItemCode($code));
            }
        } catch (\Throwable $e) {
            Log::warning(self::LOG_TAG . '清理缓存失败', ['error' => $e->getMessage()]);
        }
    }

    protected function readManifest(): ?array
    {
        $path = __DIR__ . '/manifest.json';
        if (! file_exists($path)) {
            return null;
        }

        $decoded = json_decode((string) file_get_contents($path), true);
        return is_array($decoded) ? $decoded : null;
    }

    protected function normalizedAppId(): string
    {
        return str_replace('.', '_', self::APP_ID);
    }

    protected function buildGroupCode(string $groupName): string
    {
        return 'app_' . $this->normalizedAppId() . '_' . $groupName;
    }

    protected function buildItemCode(string $itemName): string
    {
        return 'app_' . $this->normalizedAppId() . '_' . $itemName;
    }
}
