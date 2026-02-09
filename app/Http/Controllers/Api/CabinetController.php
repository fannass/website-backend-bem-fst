<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cabinet;
use App\Models\Period;

class CabinetController extends Controller
{
    public function active()
    {
        $activePeriod = Period::active()->first();
        
        if (!$activePeriod) {
            return response()->json([
                'success' => false,
                'message' => 'No active period found'
            ], 404);
        }
        
        $cabinet = Cabinet::with(['divisions.members'])
            ->where('period_id', $activePeriod->id)
            ->first();
        
        return response()->json([
            'success' => true,
            'data' => $cabinet
        ]);
    }
    
    public function index()
    {
        $cabinets = Cabinet::with('period')
            ->latest()
            ->get();
        
        return response()->json([
            'success' => true,
            'data' => $cabinets
        ]);
    }
    
    public function show($id)
    {
        $cabinet = Cabinet::with(['period', 'divisions.members'])->find($id);
        
        if (!$cabinet) {
            return response()->json([
                'success' => false,
                'message' => 'Cabinet not found'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => $cabinet
        ]);
    }
}
