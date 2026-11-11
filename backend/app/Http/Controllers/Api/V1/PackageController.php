<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PackageResource;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PackageController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $mode = $request->query('mode');

        $packages = Package::query()->active()->get()
            ->when(is_string($mode), fn ($c) => $c->filter(fn (Package $p) => $p->supportsMode($mode))->values());

        return PackageResource::collection($packages);
    }
}
