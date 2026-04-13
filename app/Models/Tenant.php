<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class Tenant extends Model
{
    protected $table = 'tenants';

    // Landlord DB connection (use default/primary connection)
    protected $connection = null; // default connection

    protected $fillable = [
        'name', 'email', 'mobile',
        'zimra_tin_number', 'zimra_vat_number', 'zimra_registered_name', 'zimra_registered_address',
        'device_serial', 'device_id',
        'db_host', 'db_port', 'db_database', 'db_username', 'db_password',
        'taxdb_host', 'taxdb_port', 'taxdb_database', 'taxdb_username', 'taxdb_password', 'taxdb_table',
        'is_active',
    ];

    protected $hidden = [
        'db_password',
        'taxdb_password',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'db_port' => 'integer',
        'taxdb_port' => 'integer',
    ];

    public function setDbPasswordAttribute($value): void
    {
        $this->attributes['db_password'] = $value === null || $value === ''
            ? $this->attributes['db_password'] ?? null
            : Crypt::encryptString((string) $value);
    }

    public function getDbPasswordAttribute($value): ?string
    {
        if (!$value) return null;
        try { return Crypt::decryptString($value); } catch (\Throwable) { return null; }
    }

    public function setTaxdbPasswordAttribute($value): void
    {
        $this->attributes['taxdb_password'] = $value === null || $value === ''
            ? $this->attributes['taxdb_password'] ?? null
            : Crypt::encryptString((string) $value);
    }

    public function getTaxdbPasswordAttribute($value): ?string
    {
        if (!$value) return null;
        try { return Crypt::decryptString($value); } catch (\Throwable) { return null; }
    }
}
