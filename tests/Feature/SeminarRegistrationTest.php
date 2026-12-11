<?php

namespace Tests\Feature;

use App\Models\Registration;
use App\Models\Seminar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeminarRegistrationTest extends TestCase
{
    use RefreshDatabase;

    private function seminarData(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Laravel Workshop',
            'speaker' => 'Dr. Mehta',
            'venue' => 'Hall 1',
            'description' => 'Hands-on session.',
            'seminar_date' => now()->addWeek()->format('Y-m-d\TH:i'),
            'capacity' => 2,
        ], $overrides);
    }

    private function makeSeminar(int $capacity = 2): Seminar
    {
        return Seminar::create($this->seminarData(['seminar_date' => now()->addWeek(), 'capacity' => $capacity]));
    }

    private function registrationData(Seminar $seminar, array $overrides = []): array
    {
        return array_merge([
            'seminar_id' => $seminar->id,
            'name' => 'Riya Patel',
            'email' => 'riya@example.com',
            'phone' => '+91 98765 43210',
            'organization' => 'Marwadi University',
            'status' => 'confirmed',
            'notes' => null,
        ], $overrides);
    }

    public function test_root_redirects_to_seminars(): void
    {
        $this->get('/')->assertRedirect('/seminars');
    }

    public function test_seminar_crud(): void
    {
        $this->post('/seminars', $this->seminarData())->assertRedirect();
        $seminar = Seminar::firstOrFail();

        $this->get("/seminars/{$seminar->id}")->assertOk()->assertSee('Laravel Workshop');
        $this->get('/seminars')->assertOk()->assertSee('Laravel Workshop');
        $this->get("/seminars/{$seminar->id}/edit")->assertOk();

        $this->put("/seminars/{$seminar->id}", $this->seminarData(['title' => 'Updated Title']))
            ->assertRedirect("/seminars/{$seminar->id}");
        $this->assertSame('Updated Title', $seminar->fresh()->title);

        $this->delete("/seminars/{$seminar->id}")->assertRedirect('/seminars');
        $this->assertDatabaseCount('seminars', 0);
    }

    public function test_seminar_requires_valid_data(): void
    {
        $this->post('/seminars', ['title' => ''])
            ->assertSessionHasErrors(['title', 'speaker', 'venue', 'seminar_date', 'capacity']);
    }

    public function test_registration_crud(): void
    {
        $seminar = $this->makeSeminar();

        $this->post('/registrations', $this->registrationData($seminar))->assertRedirect();
        $registration = Registration::firstOrFail();

        $this->get("/registrations/{$registration->id}")->assertOk()->assertSee('Riya Patel');
        $this->get('/registrations')->assertOk()->assertSee('riya@example.com');
        $this->get("/registrations/{$registration->id}/edit")->assertOk();

        $this->put("/registrations/{$registration->id}", $this->registrationData($seminar, ['name' => 'Riya P.']))
            ->assertRedirect("/registrations/{$registration->id}");
        $this->assertSame('Riya P.', $registration->fresh()->name);

        $this->delete("/registrations/{$registration->id}")->assertRedirect('/registrations');
        $this->assertDatabaseCount('registrations', 0);
    }

    public function test_duplicate_email_for_same_seminar_is_rejected(): void
    {
        $seminar = $this->makeSeminar();
        Registration::create($this->registrationData($seminar));

        $this->post('/registrations', $this->registrationData($seminar, ['name' => 'Someone Else']))
            ->assertSessionHasErrors('email');
        $this->assertDatabaseCount('registrations', 1);
    }

    public function test_full_seminar_rejects_new_registration(): void
    {
        $seminar = $this->makeSeminar(1);
        Registration::create($this->registrationData($seminar));

        $this->post('/registrations', $this->registrationData($seminar, ['email' => 'other@example.com']))
            ->assertSessionHasErrors('seminar_id');
        $this->assertDatabaseCount('registrations', 1);
    }

    public function test_cancelled_registration_does_not_use_a_seat(): void
    {
        $seminar = $this->makeSeminar(1);
        Registration::create($this->registrationData($seminar, ['status' => 'cancelled']));

        $this->post('/registrations', $this->registrationData($seminar, ['email' => 'other@example.com']))
            ->assertSessionHasNoErrors();
        $this->assertDatabaseCount('registrations', 2);
    }

    public function test_capacity_cannot_drop_below_seats_taken(): void
    {
        $seminar = $this->makeSeminar(3);
        Registration::create($this->registrationData($seminar));
        Registration::create($this->registrationData($seminar, ['email' => 'b@example.com']));

        $this->put("/seminars/{$seminar->id}", $this->seminarData(['capacity' => 1]))
            ->assertSessionHasErrors('capacity');
    }

    public function test_deleting_a_seminar_removes_its_registrations(): void
    {
        $seminar = $this->makeSeminar();
        Registration::create($this->registrationData($seminar));

        $this->delete("/seminars/{$seminar->id}");

        $this->assertDatabaseCount('registrations', 0);
    }
}
