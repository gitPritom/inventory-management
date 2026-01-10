<?php

namespace App\Http\Controllers\Inventory\Product;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\PDF;
use App\Events\TokenUpdated;
use App\Http\Requests\Products\BrandRequest;
use App\Http\Resources\Inventory\BrandResource;
use App\services\Products\BrandService;
use Exception;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class BrandController extends Controller
{
  public function store(BrandRequest $request, BrandService $service)
  {
    if ($service->createBrand($request->validated())) {
      return response()->json(["message" => "New Brand Store Successfully"], 201);
    } else {
      return response()->json(["message" => "Server Error"], 500);
    }
  }

  public function show(BrandService $service)
  {
    return BrandResource::collection(
      $service->listingBrand()
    );
  }
}
