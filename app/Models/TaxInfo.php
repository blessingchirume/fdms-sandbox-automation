<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxInfo extends Model
{
    protected $connection = 'taxdb';

    public function getTable()
    {
        $tenant = app()->bound('currentTenant') ? app('currentTenant') : null;
        $table = $tenant?->taxdb_table ?: 'tax_info';
        return $table;
    }
}
