<?php

namespace App\Http\Controllers\Inventory\Product;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\PDF;
use App\Events\TokenUpdated;
use Exception;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class BrandController extends Controller
{
  public function store(Request $request)
  {
     $request->validate([
        'name' => 'required|string',
        'logo' => 'required|file|max:2048'
      ]);
    try {

      
     
    } catch (Exception $e) {
      Log::error('Upi Payment Transaction: ' . $e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'Upi Payment Transaction'
      ], 500);
    }
  }
}
