<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Package;
use App\Support\Faq;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $timezone = config('ocdlive.studio_timezone');

        return view('pages.home', [
            'packagesByMode' => $this->packagesByMode(Package::query()->active()->get(), limit: 3),
            'faq' => array_slice(Faq::items(), 0, 5),
            'opensOn' => CarbonImmutable::parse(config('ocdlive.opens_on'), $timezone)->startOfDay(),
            'now' => CarbonImmutable::now($timezone),
        ]);
    }

    public function concept(): View
    {
        return view('pages.concept');
    }

    public function pricing(): View
    {
        return view('pages.pricing', [
            'packagesByMode' => $this->packagesByMode(Package::query()->active()->get()),
            'faq' => Faq::items('paiement'),
        ]);
    }

    /**
     * Formules proposées pour chaque mode ; avec une limite, celles propres au mode passent en premier.
     *
     * @param  Collection<int, Package>  $packages
     * @return array<string, Collection<int, Package>>
     */
    private function packagesByMode(Collection $packages, ?int $limit = null): array
    {
        $byMode = [];

        foreach (['distance', 'presentiel'] as $mode) {
            $list = $packages
                ->filter(fn (Package $package): bool => in_array($mode, $package->modes ?? [], true))
                ->sortBy(fn (Package $package): array => [$limit && count($package->modes ?? []) === 1 ? 0 : 1, $package->sort_order])
                ->values();

            $byMode[$mode] = $limit ? $list->take($limit) : $list;
        }

        return $byMode;
    }

    public function faq(): View
    {
        return view('pages.faq', ['groups' => Faq::grouped()]);
    }

    public function terms(): View
    {
        return view('pages.terms');
    }

    public function privacy(): View
    {
        return view('pages.privacy');
    }

    /** Test caméra / micro / débit ; enregistré sur la réservation si la clé est fournie. */
    public function connectionTest(Request $request): View
    {
        $booking = null;
        if ($request->filled('reservation')) {
            $candidate = Booking::query()->where('reference', strtoupper((string) $request->query('reservation')))->first();
            $user = $request->user();
            if ($candidate && (($user && ($user->id === $candidate->user_id || $user->isStaff())) || $candidate->canBeViewedWithKey($request->query('cle')))) {
                $booking = $candidate;
            }
        }

        return view('pages.connection-test', ['booking' => $booking, 'key' => $booking ? $request->query('cle') : null]);
    }
}
