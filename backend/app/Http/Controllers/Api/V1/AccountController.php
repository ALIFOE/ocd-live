<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookingResource;
use App\Http\Resources\CreditResource;
use App\Models\Credit;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AccountController extends Controller
{
    public function bookings(Request $request): AnonymousResourceCollection
    {
        $bookings = $request->user()->bookings()
            ->with(BookingController::RELATIONS)
            ->latest('starts_at')
            ->paginate(20);

        return BookingResource::collection($bookings);
    }

    public function credits(Request $request): AnonymousResourceCollection
    {
        $credits = Credit::query()
            ->with('package')
            ->where('user_id', $request->user()->id)
            ->usable()
            ->orderBy('expires_at')
            ->get();

        return CreditResource::collection($credits);
    }
}
