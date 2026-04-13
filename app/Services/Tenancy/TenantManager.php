<?php

namespace App\Services\Tenancy;

use App\Models\Tenant;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class TenantManager
{
    protected ?Tenant $tenant = null;

    public function setTenantById(int $tenantId): Tenant
    {
        $tenant = Tenant::query()->where('is_active', true)->findOrFail($tenantId);
        $this->tenant = $tenant;

        // Configure tenant connection
        Config::set('database.connections.tenant', [
            'driver' => 'mysql',
            'host' => $tenant->db_host,
            'port' => (string)($tenant->db_port ?? 3306),
            'database' => $tenant->db_database,
            'username' => $tenant->db_username,
            'password' => $tenant->db_password,
            'charset' => env('DB_CHARSET', 'utf8mb4'),
            'collation' => env('DB_COLLATION', 'utf8mb4_unicode_ci'),
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                (PHP_VERSION_ID >= 80500 ? \Pdo\Mysql::ATTR_SSL_CA : \PDO::MYSQL_ATTR_SSL_CA) => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ]);

        DB::purge('tenant');
        DB::reconnect('tenant');

        // Bind globally for access (e.g., TaxInfo table name)
        app()->instance('currentTenant', $tenant);

        return $tenant;
    }

    public function setTaxDbForTenant(Tenant $tenant): void
    {
        Config::set('database.connections.taxdb', [
            'driver' => 'mysql',
            'host' => $tenant->taxdb_host,
            'port' => (string)($tenant->taxdb_port ?? 3306),
            'database' => $tenant->taxdb_database,
            'username' => $tenant->taxdb_username,
            'password' => $tenant->taxdb_password,
            'charset' => env('DB_CHARSET', 'utf8mb4'),
            'collation' => env('DB_COLLATION', 'utf8mb4_unicode_ci'),
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                (PHP_VERSION_ID >= 80500 ? \Pdo\Mysql::ATTR_SSL_CA : \PDO::MYSQL_ATTR_SSL_CA) => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ]);

        DB::purge('taxdb');
        DB::reconnect('taxdb');
    }

    public function currentTenant(): ?Tenant
    {
        return $this->tenant ?? app('currentTenant', null);
    }
}

