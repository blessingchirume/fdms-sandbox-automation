<?php

namespace App\Http\Middleware;

use App\Services\Tenancy\TenantManager;
use Closure;
use Illuminate\Http\Request;

class ResolveTenant
{
    public function __construct(private readonly TenantManager $tenantManager) {}

    public function handle(Request $request, Closure $next)
    {
        $tenantId = null;

        if ($request->route()?->parameter('tenant')) {
            $param = $request->route()->parameter('tenant');
            $tenantId = is_object($param) ? (int) ($param->id ?? 0) : (int) $param;
        }
        if (!$tenantId && $request->has('tenant_id')) {
            $tenantId = (int) $request->input('tenant_id');
        }

        if (!$tenantId) {
            abort(404, 'Tenant not specified');
        }

        $tenant = $this->tenantManager->setTenantById($tenantId);
        $this->tenantManager->setTaxDbForTenant($tenant);

        return $next($request);
    }
}
