<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Organization;

class OrganizationController extends Controller
{
    public function index()
    {
        $organization = Organization::first();
        
        return response()->json([
            'success' => true,
            'data' => $organization
        ]);
    }
}
