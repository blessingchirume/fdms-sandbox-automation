@extends('layouts.admin')

@section('title', 'Edit Tenant #'.$tenant->id)
@section('page-header', 'Edit Tenant')
@section('page-subtitle')<div class="help">Tenant #{{ $tenant->id }}</div>@endsection
@section('page-actions')
    <a class="btn btn-secondary" href="{{ route('admin.tenants.index') }}">Back</a>
@endsection

@section('content')
    @if(session('status'))
        <div class="card"><div class="card-body">{{ session('status') }}</div></div>
    @endif
    @if($errors->any())
        <div class="card"><div class="card-body">
            <ul>
                @foreach($errors->all() as $e)
                    <li class="help">{{ $e }}</li>
                @endforeach
            </ul>
        </div></div>
    @endif

    <form class="form" method="post" action="{{ route('admin.tenants.update', $tenant->id) }}">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-header">General</div>
            <div class="card-body">
                <div class="form-grid">
                    <div class="field"><label>Name</label><input name="name" value="{{ old('name',$tenant->name) }}" required></div>
                    <div class="field"><label>Email</label><input name="email" value="{{ old('email',$tenant->email) }}"></div>
                    <div class="field"><label>Mobile</label><input name="mobile" value="{{ old('mobile',$tenant->mobile) }}"></div>
                    <div class="field"><label>Active</label><select name="is_active"><option value="1" {{ $tenant->is_active ? 'selected' : '' }}>Yes</option><option value="0" {{ !$tenant->is_active ? 'selected' : '' }}>No</option></select></div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">ZIMRA Identity</div>
            <div class="card-body">
                <div class="form-grid">
                    <div class="field"><label>TIN</label><input name="zimra_tin_number" value="{{ old('zimra_tin_number',$tenant->zimra_tin_number) }}"></div>
                    <div class="field"><label>VAT</label><input name="zimra_vat_number" value="{{ old('zimra_vat_number',$tenant->zimra_vat_number) }}"></div>
                    <div class="field"><label>Registered Name</label><input name="zimra_registered_name" value="{{ old('zimra_registered_name',$tenant->zimra_registered_name) }}"></div>
                    <div class="field"><label>Registered Address</label><input name="zimra_registered_address" value="{{ old('zimra_registered_address',$tenant->zimra_registered_address) }}"></div>
                    <div class="field"><label>Device Serial</label><input name="device_serial" value="{{ old('device_serial',$tenant->device_serial) }}"></div>
                    <div class="field"><label>Device ID</label><input name="device_id" value="{{ old('device_id',$tenant->device_id) }}"></div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Tenant Database</div>
            <div class="card-body">
                <div class="form-grid">
                    <div class="field"><label>Host</label><input name="db_host" value="{{ old('db_host',$tenant->db_host) }}" required></div>
                    <div class="field"><label>Port</label><input name="db_port" value="{{ old('db_port',$tenant->db_port) }}"></div>
                    <div class="field"><label>Database</label><input name="db_database" value="{{ old('db_database',$tenant->db_database) }}" required></div>
                    <div class="field"><label>Username</label><input name="db_username" value="{{ old('db_username',$tenant->db_username) }}" required></div>
                    <div class="field"><label>Password</label><input type="password" name="db_password" placeholder="(leave blank to keep)"></div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Tax Info Database</div>
            <div class="card-body">
                <div class="form-grid">
                    <div class="field"><label>Host</label><input name="taxdb_host" value="{{ old('taxdb_host',$tenant->taxdb_host) }}" required></div>
                    <div class="field"><label>Port</label><input name="taxdb_port" value="{{ old('taxdb_port',$tenant->taxdb_port) }}"></div>
                    <div class="field"><label>Database</label><input name="taxdb_database" value="{{ old('taxdb_database',$tenant->taxdb_database) }}" required></div>
                    <div class="field"><label>Username</label><input name="taxdb_username" value="{{ old('taxdb_username',$tenant->taxdb_username) }}" required></div>
                    <div class="field"><label>Password</label><input type="password" name="taxdb_password" placeholder="(leave blank to keep)"></div>
                    <div class="field"><label>Table</label><input name="taxdb_table" value="{{ old('taxdb_table',$tenant->taxdb_table) }}"></div>
                </div>
            </div>
        </div>

        <div class="actions-bar">
            <button class="btn btn-primary" type="submit">Save</button>
            <a class="btn btn-secondary" href="{{ route('admin.tenants.index') }}">Back</a>
        </div>
    </form>

    <div class="actions-bar">
        <form method="post" action="{{ route('admin.tenants.provision', $tenant->id) }}">@csrf<button class="btn btn-secondary" type="submit">Provision DB</button></form>
        <form method="post" action="{{ url('/api/admin/tenants/'.$tenant->id.'/fiscal-batch') }}">@csrf<button class="btn btn-primary" type="submit">Run Fiscal Batch</button></form>
        <form method="post" action="{{ url('/api/admin/tenants/'.$tenant->id.'/pdfs/rebuild') }}">@csrf<button class="btn btn-secondary" type="submit">Rebuild PDFs</button></form>
    </div>
@endsection
