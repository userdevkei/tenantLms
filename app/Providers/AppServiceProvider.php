<?php

namespace App\Providers;

use App\Models\Setting;
use App\Models\Translation\SettingTranslation;
use Config;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;
use Spatie\Health\Facades\Health;
use Spatie\Health\Checks\Checks\UsedDiskSpaceCheck;
use Spatie\Health\Checks\Checks\DatabaseCheck;
use Spatie\Health\Checks\Checks\BackupsCheck;
use Spatie\Health\Checks\Checks\CacheCheck;
use Spatie\Health\Checks\Checks\OptimizedAppCheck;
use Spatie\Health\Checks\Checks\DatabaseConnectionCountCheck;
use Spatie\Health\Checks\Checks\DatabaseSizeCheck;
use Spatie\Health\Checks\Checks\DatabaseTableSizeCheck;
use Spatie\Health\Checks\Checks\DebugModeCheck;
use Spatie\Health\Checks\Checks\EnvironmentCheck;
use Spatie\Health\Checks\Checks\PingCheck;
use Spatie\Health\Checks\Checks\QueueCheck;
use Spatie\Health\Checks\Checks\ScheduleCheck;
use Spatie\CpuLoadHealthCheck\CpuLoadCheck;
use Illuminate\Database\Events\QueryExecuted;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        if ($this->app->environment('local')) {
            $this->app->register(\Laravel\Telescope\TelescopeServiceProvider::class);
            $this->app->register(TelescopeServiceProvider::class);
        }

        Health::checks([
            UsedDiskSpaceCheck::new(),
            CacheCheck::new(),
            BackupsCheck::new()
                ->locatedAt('/path/to/backups/*.zip')
                ->youngestBackShouldHaveBeenMadeBefore(now()->subDays(1)),
            OptimizedAppCheck::new(),
            DatabaseCheck::new(),
            DatabaseConnectionCountCheck::new()
                ->warnWhenMoreConnectionsThan(50)
                ->failWhenMoreConnectionsThan(100),
            DatabaseSizeCheck::new()
                ->failWhenSizeAboveGb(errorThresholdGb: 5.0),
            DatabaseTableSizeCheck::new()
                ->table('webinars', maxSizeInMb: 1_000)
                ->table('jobs', maxSizeInMb: 2_000),
            DebugModeCheck::new(),
            EnvironmentCheck::new()->expectEnvironment('production'),
            PingCheck::new()->url(config('app.url'))->name('Home Page')->timeout(5),
            QueueCheck::new(),
            ScheduleCheck::new(),
            CpuLoadCheck::new()
                ->failWhenLoadIsHigherInTheLast5Minutes(2.0)
                ->failWhenLoadIsHigherInTheLast15Minutes(1.5),
        ]);
    }

    public function boot()
    {
        $this->app->booted(function () {

            $tenant = getCurrentTenant();

            // Skip central app
            if (!$tenant) {
                return;
            }

            /**
             * ✅ SWITCH TO TENANT DATABASE
             * Assuming your Tenant model has fields:
             * - database (string)
             * - username (string)
             * - password (string)
             * - host (string) optional
             */
            Config::set('database.connections.tenant', [
                'driver' => 'mysql',
                'host' => $tenant->database_host ?? env('DB_HOST', '127.0.0.1'),
                'port' => $tenant->database_port ?? env('DB_PORT', '3306'),
                'database' => $tenant->database,
                'username' => $tenant->database_username,
                'password' => $tenant->database_password,
                'charset' => 'utf8mb4',
                'collation' => 'utf8mb4_unicode_ci',
                'prefix' => '',
                'strict' => false,
                'engine' => null,
            ]);

            // Set the default connection globally to tenant
            DB::setDefaultConnection('tenant');

            // ✅ Now all queries will use tenant DB by default
            Paginator::defaultView('pagination::default');

            // ✅ Load settings from tenant DB
            $appSetting = \App\Models\Setting::where('name', \App\Models\Setting::$appSettings)->first();
            if ($appSetting) {
                $settings = \App\Models\Translation\SettingTranslation::where('setting_id', $appSetting->id)
                    ->get()
                    ->pluck('value')
                    ->toArray();

                foreach ($settings as $jsonValue) {
                    $decoded = json_decode($jsonValue);
                    foreach ($decoded as $key => $settingData) {
                        Config::set("settings.{$key}", $settingData->value);
                    }
                }
            }

            // ✅ Optional: enable tenant-aware slow query logging
            if (filter_var(env('SLOW_QUERY_LOG', true), FILTER_VALIDATE_BOOLEAN)) {
                DB::listen(function (QueryExecuted $query) use ($tenant) {
                    $threshold = (int) env('SLOW_QUERY_THRESHOLD_MS', 200);
                    if ($query->time <= $threshold) {
                        return;
                    }

                    $bindings = array_map(function ($b) {
                        if ($b instanceof \DateTimeInterface) return $b->format('Y-m-d H:i:s');
                        if (is_resource($b)) return 'resource';
                        return $b;
                    }, $query->bindings);

                    $context = [
                        'tenant_id' => $tenant->id ?? null,
                        'tenant_db' => $tenant->database ?? null,
                        'time_ms' => $query->time,
                        'connection' => $query->connectionName,
                        'sql' => $query->sql,
                        'bindings' => filter_var(env('SLOW_QUERY_INCLUDE_BINDINGS', true), FILTER_VALIDATE_BOOLEAN)
                            ? $bindings
                            : '[hidden]',
                        'request' => app()->runningInConsole()
                            ? 'console'
                            : (request()->method() . ' ' . request()->fullUrl()),
                        'user_id' => auth()->check() ? auth()->id() : null,
                    ];

                    Log::channel(env('SLOW_QUERY_CHANNEL', 'slow-queries'))
                        ->warning('⏱️ Tenant slow query', $context);
                });
            }
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
//    public function boot()
//    {
//        $tenant = getCurrentTenant();
//            // Prevent DB queries during setup
//            if (!shouldAccessTenantDatabase() && $tenant) {
//                return;
//            }
//
//        Paginator::defaultView('pagination::default');
//
//        //Get all settings from the database and set them in the config under the settings key
//        $app_setting = Setting::where('name', Setting::$appSettings)->first();
//        if ($app_setting) {
//            $settings = SettingTranslation::where('setting_id', $app_setting->id)
//                ->get()
//                ->pluck('value')
//                ->toArray();
//
//            foreach ($settings as $key => $value) {
//                $decoded = json_decode($value);
//                foreach ($decoded as $settingKey => $settingData) {
//                    Config::set("settings.{$settingKey}", $settingData->value);
//                }
//            }
//        }
//
//        if (!filter_var(env('SLOW_QUERY_LOG', true), FILTER_VALIDATE_BOOLEAN)) {
//            return; // disabled via .env
//        }
//
//        DB::listen(function (QueryExecuted $query) {
//            $threshold = (int)env('SLOW_QUERY_THRESHOLD_MS', 200);
//
//            if ($query->time <= $threshold) {
//                return;
//            }
//
//            // Format bindings (datetimes/resources become strings)
//            $bindings = array_map(function ($b) {
//                if ($b instanceof \DateTimeInterface) return $b->format('Y-m-d H:i:s');
//                if (is_resource($b)) return 'resource';
//                return $b;
//            }, $query->bindings);
//
//            // Extra context (request/console, user, route)
//            $isConsole = app()->runningInConsole();
//            $context = [
//                'connection' => $query->connectionName,
//                'time_ms' => $query->time,
//                'sql' => $query->sql,
//                'bindings' => filter_var(env('SLOW_QUERY_INCLUDE_BINDINGS', true), FILTER_VALIDATE_BOOLEAN)
//                    ? $bindings
//                    : '[hidden]',
//                'request' => $isConsole ? 'console' : (request()->method() . ' ' . request()->fullUrl()),
//                'route' => $isConsole ? null : optional(request()->route())->getName(),
//                'ip' => $isConsole ? null : request()->ip(),
//                'user_id' => auth()->check() ? auth()->id() : null,
//            ];
//
//            // Optional: ignore some tables (e.g., Telescope/Debugbar)
//            $ignore = [
//                'telescope_entries',
//                'telescope_entries_tags',
//                'debugbar',
//            ];
//            foreach ($ignore as $tbl) {
//                if (stripos($query->sql, $tbl) !== false) {
//                    return;
//                }
//            }
//
//            Log::channel(env('SLOW_QUERY_CHANNEL', 'slow-queries'))
//                ->warning('⏱️ Slow query detected', $context);
//        });
//    }
}
