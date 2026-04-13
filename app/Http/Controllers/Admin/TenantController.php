<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = Tenant::orderBy('id', 'desc')->paginate(20);
        return view('admin.tenants.index', compact('tenants'));
    }

    public function create()
    {
        return view('admin.tenants.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $tenant = Tenant::create($data);
        return redirect()->route('admin.tenants.edit', $tenant->id)->with('status', 'Tenant created');
    }

    public function edit(Tenant $tenant)
    {
        return view('admin.tenants.edit', compact('tenant'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $data = $this->validated($request, updating: true);
        $tenant->fill($data);
        $tenant->save();
        return back()->with('status', 'Tenant updated');
    }

    public function provision(Tenant $tenant)
    {
        Artisan::call('tenant:provision', ['tenantId' => $tenant->id]);
        return back()->with('status', 'Provisioning done: ' . Artisan::output());
    }

    private function validated(Request $request, bool $updating = false): array
    {
        return $request->validate([
            'name' => 'required|string',
            'email' => 'nullable|email',
            'mobile' => 'nullable|string',

            'zimra_tin_number' => 'nullable|string',
            'zimra_vat_number' => 'nullable|string',
            'zimra_registered_name' => 'nullable|string',
            'zimra_registered_address' => 'nullable|string',
            'device_serial' => 'nullable|string',
            'device_id' => 'nullable|string',

            'db_host' => 'required|string',
            'db_port' => 'nullable|integer',
            'db_database' => 'required|string',
            'db_username' => 'required|string',
            'db_password' => 'nullable|string',

            'taxdb_host' => 'required|string',
            'taxdb_port' => 'nullable|integer',
            'taxdb_database' => 'required|string',
            'taxdb_username' => 'required|string',
            'taxdb_password' => 'nullable|string',
            'taxdb_table' => 'nullable|string',

            'is_active' => 'nullable|boolean',
        ]);
    }
}
