<?php

namespace App\Http\Controllers;

use App\Http\Requests\SeminarRequest;
use App\Models\Registration;
use App\Models\Seminar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SeminarController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));

        $seminars = Seminar::query()
            ->withCount([
                'registrations as active_registrations_count' => fn ($q) => $q->where('status', '!=', Registration::STATUS_CANCELLED),
            ])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('speaker', 'like', "%{$search}%")
                        ->orWhere('venue', 'like', "%{$search}%");
                });
            })
            ->orderBy('seminar_date')
            ->paginate(10)
            ->withQueryString();

        $activeRegistrations = Registration::active()->count();
        $totalCapacity = (int) Seminar::sum('capacity');

        $stats = [
            'seminars' => Seminar::count(),
            'upcoming' => Seminar::where('seminar_date', '>=', now())->count(),
            'registrations' => $activeRegistrations,
            'seats_left' => max(0, $totalCapacity - $activeRegistrations),
        ];

        return view('seminars.index', compact('seminars', 'search', 'stats'));
    }

    public function create(): View
    {
        return view('seminars.create', ['seminar' => new Seminar()]);
    }

    public function store(SeminarRequest $request): RedirectResponse
    {
        $seminar = Seminar::create($request->validated());

        return redirect()
            ->route('seminars.show', $seminar)
            ->with('success', 'Seminar created successfully.');
    }

    public function show(Seminar $seminar): View
    {
        $registrations = $seminar->registrations()->latest()->get();

        return view('seminars.show', compact('seminar', 'registrations'));
    }

    public function edit(Seminar $seminar): View
    {
        return view('seminars.edit', compact('seminar'));
    }

    public function update(SeminarRequest $request, Seminar $seminar): RedirectResponse
    {
        $seminar->update($request->validated());

        return redirect()
            ->route('seminars.show', $seminar)
            ->with('success', 'Seminar updated successfully.');
    }

    public function destroy(Seminar $seminar): RedirectResponse
    {
        // Registrations are removed by the cascading foreign key.
        $seminar->delete();

        return redirect()
            ->route('seminars.index')
            ->with('success', 'Seminar and its registrations were deleted.');
    }
}
