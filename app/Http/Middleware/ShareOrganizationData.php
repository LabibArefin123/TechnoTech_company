<?php

namespace App\Http\Middleware;

use App\Models\Organization;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Throwable;
use Symfony\Component\HttpFoundation\Response;

class ShareOrganizationData
{
    public function handle(Request $request, Closure $next): Response
    {
        $data = [
            'orgName' => 'Organization Name',
            'orgLogo' => 'ORG',
            'orgPicture' => null,
        ];

        try {
            $organization = Organization::query()
                ->select([
                    'name',
                    'organization_logo_name',
                    'organization_picture',
                ])
                ->first();

            if ($organization) {
                $data = [
                    'orgName' => $organization->name ?: 'Organization Name',
                    'orgLogo' => $organization->organization_logo_name ?: 'ORG',
                    'orgPicture' => $organization->organization_picture,
                ];
            }
        } catch (Throwable $exception) {
            // Keep fallback branding during installation or migration.
            // Avoid breaking the frontend or backend if the table is missing.
        }

        View::share($data);

        return $next($request);
    }
}
