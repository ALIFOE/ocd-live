<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Credit;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('account.index', [
            'user' => $user,
            'business' => $user->business,
            'bookings' => $user->bookings()->with(['package', 'business'])->latest('starts_at')->limit(50)->get(),
            'credits' => Credit::query()->with('package')->where('user_id', $user->id)->usable()->get(),
        ]);
    }
}
