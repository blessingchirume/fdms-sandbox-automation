@extends('layouts.admin')

@section('title', 'Create Tenant')
@section('page-header', 'Create Tenant')
@section('page-actions')
    <a class="btn btn-secondary" href="{{ route('admin.tenants.index') }}">Back</a>
@endsection

@section('content')
    @if($errors->any())
        <div class="card"><div class="card-body">
            <ul>
                @foreach($errors->all() as $e)
                    <li class="help">{{ $e }}</li>
                @endforeach
            </ul>
        </div></div>
    @endif

    <form class="form" method="post" action="{{ route('admin.tenants.store') }}">
        @csrf

        <div class="card">
            <div class="card-header">General</div>
            <div class="card-body">
                <div class="form-grid">
                    <div class="field"><label>Name</label><input name="name" value="{{ old('name') }}" required></div>
                    <div class="field"><label>Email</label><input name="email" value="{{ old('email') }}"></div>
                    <div class="field"><label>Mobile</label><input name="mobile" value="{{ old('mobile') }}"></div>
                    <div class="field"><label>Active</label><select name="is_active"><option value="1" selected>Yes</option><option value="0">No</option></select></div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">ZIMRA Identity</div>
            <div class="card-body">
                <div class="form-grid">
                    <div class="field"><label>TIN</label><input name="zimra_tin_number" value="{{ old('zimra_tin_number') }}"></div>
                    <div class="field"><label>VAT</label><input name="zimra_vat_number" value="{{ old('zimra_vat_number') }}"></div>
                    <div class="field"><label>Registered Name</label><input name="zimra_registered_name" value="{{ old('zimra_registered_name') }}"></div>
                    <div class="field"><label>Registered Address</label><input name="zimra_registered_address" value="{{ old('zimra_registered_address') }}"></div>
                    <div class="field"><label>Device Serial</label><input name="device_serial" value="{{ old('device_serial') }}"></div>
                    <div class="field"><label>Device ID</label><input name="device_id" value="{{ old('device_id') }}"></div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Tenant Database</div>
            <div class="card-body">
                <div class="form-grid">
                    <div class="field"><label>Host</label><input name="db_host" value="{{ old('db_host','127.0.0.1') }}" required></div>
                    <div class="field"><label>Port</label><input name="db_port" value="{{ old('db_port','3306') }}"></div>
                    <div class="field"><label>Database</label><input name="db_database" value="{{ old('db_database') }}" required></div>
                    <div class="field"><label>Username</label><input name="db_username" value="{{ old('db_username') }}" required></div>
                    <div class="field"><label>Password</label><input type="password" name="db_password" placeholder="(empty allowed)"></div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Tax Info Database</div>
            <div class="card-body">
                <div class="form-grid">
                    <div class="field"><label>Host</label><input name="taxdb_host" value="{{ old('taxdb_host','127.0.0.1') }}" required></div>
                    <div class="field"><label>Port</label><input name="taxdb_port" value="{{ old('taxdb_port','3306') }}"></div>
                    <div class="field"><label>Database</label><input name="taxdb_database" value="{{ old('taxdb_database') }}" required></div>
                    <div class="field"><label>Username</label><input name="taxdb_username" value="{{ old('taxdb_username') }}" required></div>
                    <div class="field"><label>Password</label><input type="password" name="taxdb_password" placeholder="(empty allowed)"></div>
                    <div class="field"><label>Table</label><input name="taxdb_table" value="{{ old('taxdb_table','tax_info') }}"></div>
                </div>
            </div>
        </div>

        <div class="actions-bar">
            <button class="btn btn-primary" type="submit">Create Tenant</button>
            <a class="btn btn-secondary" href="{{ route('admin.tenants.index') }}">Cancel</a>
        </div>
    </form>
@endsection
