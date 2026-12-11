<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistrationRequest;
use App\Models\Registration;
use App\Models\Seminar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $seminarId = $request->query('seminar_id');
        $status = $request->query('status');

        $registrations = Registration::query()
            ->with('seminar')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('organization', 'like', "%{$search}%");
                });
            })
            ->when($seminarId, fn ($q) => $q->where('seminar_id', $seminarId))
            ->when(in_array($status, Registration::STATUSES, true), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('registrations.index', [
            'registrations' => $registrations,
            'seminars' => Seminar::orderBy('title')->get(['id', 'title']),
            'search' => $search,
            'seminarId' => $seminarId,
            'status' => $status,
        ]);
    }

    public function create(Request $request): View
    {
        return view('registrations.create', [
            'registration' => new Registration([
                'seminar_id' => $request->query('seminar_id'),
                'status' => Registration::STATUS_CONFIRMED,
            ]),
            'seminars' => $this->seminarOptions(),
        ]);
    }

    public function store(RegistrationRequest $request): RedirectResponse
    {
        $registration = DB::transaction(function () use ($request) {
            $data = $request->validated();
            $this->ensureSeatAvailable((int) $data['seminar_id'], $data['status']);

            return Registration::create($data);
        });

        return redirect()
            ->route('registrations.show', $registration)
            ->with('success', 'Registration recorded successfully.');
    }

    public function show(Registration $registration): View
    {
        $registration->load('seminar');

        return view('registrations.show', compact('registration'));
    }

    public function edit(Registration $registration): View
    {
        return view('registrations.edit', [
            'registration' => $registration,
            'seminars' => $this->seminarOptions(),
        ]);
    }

    public function update(RegistrationRequest $request, Registration $registration): RedirectResponse
    {
        DB::transaction(function () use ($request, $registration) {
            $data = $request->validated();
            $this->ensureSeatAvailable((int) $data['seminar_id'], $data['status'], $registration);

            $registration->update($data);
        });

        return redirect()
            ->route('registrations.show', $registration)
            ->with('success', 'Registration updated successfully.');
    }

    public function destroy(Registration $registration): RedirectResponse
    {
        $registration->delete();

        return redirect()
            ->route('registrations.index')
            ->with('success', 'Registration deleted.');
    }

    private function seminarOptions()
    {
        return Seminar::orderBy('seminar_date')->get(['id', 'title', 'seminar_date']);
    }

    /**
     * Reject the save when it would take a seat in a seminar that is already full.
     * A registration that already holds a seat in the same seminar does not count against itself.
     */
    private function ensureSeatAvailable(int $seminarId, string $status, ?Registration $existing = null): void
    {
        if ($status === Registration::STATUS_CANCELLED) {
            return;
        }

        $seminar = Seminar::findOrFail($seminarId);

        $alreadyHoldsSeat = $existing
            && (int) $existing->seminar_id === $seminarId
            && $existing->occupiesSeat();

        if (! $alreadyHoldsSeat && $seminar->isFull()) {
            throw ValidationException::withMessages([
                'seminar_id' => 'This seminar is full. Choose another seminar or mark the registration as cancelled.',
            ]);
        }
    }
}
