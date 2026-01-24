<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Truck;
use App\Models\Cargo;

class CarrierTruckController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        if ($user->org_type !== 'carrier') {
            return response()->json([]);
        }

        return Truck::query()
            ->where('user_id', auth()->id())
            ->where('is_active', true)
            ->where('is_archived', false)
            ->get([
                'id',
                'brand',
                'plate_number',
                'city',
                'capacity',
                'volume',
            ]);
    }

    public function newChatItems(Request $request)
    {
        $user = auth()->user();

        if ($user->org_type == 'carrier') {
            return [
                'type' => 'truck',
                'items' => Truck::query()
            ->where('user_id', auth()->id())
            ->where('is_active', true)
            ->where('is_archived', false)
            ->get()];
        }

        if ($user->org_type == 'shipper') {
            return [
                'type' => 'cargo',
                'items' => Cargo::query()
            ->where('user_id', auth()->id())
            ->where('is_active', true)
            ->where('is_archived', false)
            ->get()];
        }
        
    }

    public function truck($id)
    {
        return Truck::find($id);
        
    }
}
