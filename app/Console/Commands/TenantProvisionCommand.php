<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use PDO;

class TenantProvisionCommand extends Command
{
    protected $signature = 'tenant:provision {tenantId}';
    protected $description = 'Create database (if needed) and run tenant migrations for a tenant';

    public function handle(): int
    {
        $tenantId = (int) $this->argument('tenantId');
        /** @var Tenant $tenant */
        $tenant = Tenant::findOrFail($tenantId);

        // 1) Create database if not exists using raw PDO
        $this->createDatabaseIfMissing($tenant);

        // 2) Configure runtime tenant connection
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

        // 3) Run tenant-only migrations
        $this->info('Running tenant migrations...');
        Artisan::call('migrate', [
            '--database' => 'tenant',
            '--path' => 'database/migrations/tenant',
            '--force' => true,
        ]);
        $this->line(Artisan::output());

        $this->info('Tenant provisioned.');
        return self::SUCCESS;
    }

    private function createDatabaseIfMissing(Tenant $tenant): void
    {
        $host = $tenant->db_host;
        $port = (int) ($tenant->db_port ?? 3306);
        $username = $tenant->db_username;
        $password = $tenant->db_password ?? '';
        $dbName = $tenant->db_database;

        $dsn = sprintf('mysql:host=%s;port=%d', $host, $port);
        $pdo = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);

        $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    }
}

