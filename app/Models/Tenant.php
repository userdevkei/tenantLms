<?php
//
//namespace App\Models;
//
//use Illuminate\Database\Eloquent\Factories\HasFactory;
//use Illuminate\Database\Eloquent\SoftDeletes;
//use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;
//use Stancl\Tenancy\Contracts\TenantWithDatabase;
//use Stancl\Tenancy\Database\Concerns\HasDatabase;
//use Stancl\Tenancy\Database\Concerns\HasDomains;
//use Stancl\Tenancy\DatabaseConfig;
//use Illuminate\Support\Str;
//use Illuminate\Support\Facades\DB;
//
//class Tenant extends BaseTenant implements TenantWithDatabase
//{
//    use HasFactory, SoftDeletes, HasDomains, HasDatabase;
//
//    protected $connection = 'mysql';
//
//    public static function getCustomColumns(): array
//    {
//        return [
//            'id',
//            'tenant_id',
//            'tenant_name',
//            'tenant_email',
//            'tenant_phone',
//            'tenant_address',
//            'tenant_database',
//            'is_active',
//        ];
//    }
//
//    protected $fillable = [
//        'tenant_id',
//        'tenant_name',
//        'tenant_email',
//        'tenant_phone',
//        'tenant_address',
//        'tenant_database',
//        'is_active',
//    ];
//
//    protected $casts = [
//        'is_active' => 'boolean',
//    ];
//
////    public function newInstance($attributes = [], $exists = false)
////    {
////        $model = parent::newInstance($attributes, $exists);
////        $model->setConnection('mysql');
////        return $model;
////    }
//
//    public function getConnectionName()
//    {
//        return 'mysql';
//    }
//
//    public function domains()
//    {
//        return $this->hasMany(\Stancl\Tenancy\Database\Models\Domain::class, 'tenant_id', 'id');
//    }
//
//    public function database(): DatabaseConfig
//    {
//        return DatabaseConfig::make()
//            ->name($this->tenant_database)
//            ->templateName(config('tenancy.database.template_tenant_connection'));
//    }
//
//    public static function generateTenantId()
//    {
//        do {
//            $tenantId = strtoupper(Str::random(12));
//        } while (
//            DB::connection('mysql')
//                ->table('tenants')
//                ->where('tenant_id', $tenantId)
//                ->whereNull('deleted_at')
//                ->exists()
//        );
//
//        return $tenantId;
//    }
//}


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;
use Stancl\Tenancy\DatabaseConfig;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class Tenant extends BaseTenant implements TenantWithDatabase
{
    use HasFactory, SoftDeletes, HasDomains, HasDatabase;

    // Remove this - let the parent class handle it
    // protected $connection = 'mysql';

    public static function getCustomColumns(): array
    {
        return [
            'id',
            'tenant_id',
            'tenant_name',
            'tenant_email',
            'tenant_phone',
            'tenant_address',
            'tenant_database',
            'is_active',
        ];
    }

    protected $fillable = [
        'tenant_id',
        'tenant_name',
        'tenant_email',
        'tenant_phone',
        'tenant_address',
        'tenant_database',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Remove these methods - they're forcing the connection to mysql
    /*
    public function newInstance($attributes = [], $exists = false)
    {
        $model = parent::newInstance($attributes, $exists);
        $model->setConnection('mysql');
        return $model;
    }

    public function getConnectionName()
    {
        return 'mysql';
    }
    */

    // Change from hasOne to hasMany
    public function domains()
    {
        return $this->hasMany(\Stancl\Tenancy\Database\Models\Domain::class, 'tenant_id', 'id');
    }

    // This is correct - tells Stancl which database to use
    public function database(): DatabaseConfig
    {
        return DatabaseConfig::make()
            ->name($this->tenant_database)
            ->templateName(config('tenancy.database.template_tenant_connection'));
    }

    public static function generateTenantId()
    {
        do {
            $tenantId = strtoupper(Str::random(12));
        } while (
            DB::connection('mysql')
                ->table('tenants')
                ->where('tenant_id', $tenantId)
                ->whereNull('deleted_at')
                ->exists()
        );

        return $tenantId;
    }
}
