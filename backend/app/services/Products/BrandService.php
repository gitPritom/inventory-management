<?php

namespace App\Services\Products;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

use App\Models\{Brand};

class BrandService
{

    private function genrateUniqueSlug($name): string
    {
        $slug = Str::slug($name);

        while (Brand::where("slug", $slug)->exists()) {
            $slug = Str::slug($name) . "-" . Str::random(4);
        }

        return $slug;
    }

    public function createBrand(array $data)
    {
        $slug = $this->genrateUniqueSlug($data["name"]);
        $logoPath = null;
        if (isset($data["logo"])) {
            $filename = floor(microtime(true) * 100) . '.' . $data["logo"]->getClientOriginalExtension();
            $logoPath = Storage::disk("public")->putFileAs("Inventory/brands", $data['logo'], $filename);
            // $logoPath = $data["logo"]->store("Inventory/brands", "public");
        }

        Brand::create([
            "name" => $data["name"],
            "slug" => $slug,
            "logo" => $logoPath ? "/storage/$logoPath" : null,
        ]);

        return true;
    }

    public function listingBrand()
    {
        return Brand::latest()->paginate(10);
    }
}
