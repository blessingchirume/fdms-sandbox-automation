@extends('layouts.admin')

@section('title', 'Tenants')
@section('page-header', 'Tenants')
@section('page-actions')
    <a class="btn btn-primary" href="{{ route('admin.tenants.create') }}">Create Tenant</a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <table class="table">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>DB</th>
                    <th>Active</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($tenants as $t)
                    <tr>
                        <td>{{ $t->id }}</td>
                        <td>
                            <div style="font-weight:600">{{ $t->name }}</div>
                            <div class="help">TIN {{ $t->zimra_tin_number }} · VAT {{ $t->zimra_vat_number }}</div>
                        </td>
                        <td>{{ $t->email }}</td>
                        <td><span class="help">{{ $t->db_database }} {{ $t->db_host }}:{{ $t->db_port }}</span></td>
                        <td>{{ $t->is_active ? 'Yes' : 'No' }}</td>
                        <td>
                            <div class="row-actions">
                                <a class="btn btn-secondary" href="{{ route('admin.tenants.edit', $t->id) }}">Edit</a>
                                <form method="post" action="{{ route('admin.tenants.provision', $t->id) }}">@csrf<button class="btn btn-secondary" type="submit">Provision DB</button></form>
                                <form method="post" action="{{ url('/api/admin/tenants/'.$t->id.'/fiscal-batch') }}">@csrf<button class="btn btn-primary" type="submit">Run Fiscal Batch</button></form>
                                <form method="post" action="{{ url('/api/admin/tenants/'.$t->id.'/pdfs/rebuild') }}">@csrf<button class="btn btn-secondary" type="submit">Rebuild PDFs</button></form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div style="margin-top:12px;">{{ $tenants->links() }}</div>
        </div>
    </div>
@endsection
