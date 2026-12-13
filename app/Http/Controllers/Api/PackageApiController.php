<?php
 
namespace App\Http\Controllers\Api;
 
use App\Http\Controllers\Controller;
use App\Http\Resources\PackageResource;
use App\Models\Package;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
 
class PackageApiController extends Controller
{
    /**
     * GET /api/v1/packages
     */
    public function index(): AnonymousResourceCollection
    {
        $packages = Package::where('is_active', true)
            ->orderBy('category')
            ->orderBy('price')
            ->get();
 
        return PackageResource::collection($packages);
    }
 
    /**
     * GET /api/v1/packages/{package}
     */
    public function show(Package $package): PackageResource
    {
        return new PackageResource($package);
    }
}
