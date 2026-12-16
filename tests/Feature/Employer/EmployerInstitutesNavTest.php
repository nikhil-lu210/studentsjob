<?php

namespace Tests\Feature\Employer;

use App\Enums\EmployerInstitutionStatus;
use App\Enums\Role;
use App\Livewire\Employer\CollaborateInstitute;
use App\Livewire\Employer\Institutes;
use App\Models\Employer;
use App\Models\EmployerInstitution;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class EmployerInstitutesNavTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_institutes_lists_real_campuses_and_a_request_opens_a_partnership(): void
    {
        Notification::fake();
        RoleModel::findOrCreate(Role::Institute->value);

        $employer = Employer::factory()->approved()->create();
        $partner = Institution::factory()->create([
            'name' => 'Neapolis University Pafos',
            'is_active' => true,
        ]);
        $open = Institution::factory()->create([
            'name' => 'Casa College',
            'is_active' => true,
        ]);
        EmployerInstitution::factory()->create([
            'employer_id' => $employer->id,
            'institution_id' => $partner->id,
            'status' => EmployerInstitutionStatus::Accepted,
        ]);

        $officer = User::factory()->create(['institution_id' => $open->id]);
        $officer->assignRole(Role::Institute->value);

        Livewire::actingAs($employer->user)
            ->test(Institutes::class)
            ->assertSee('All institutes')
            ->assertSee('Neapolis University Pafos')
            ->assertSee('Casa College')
            ->assertSee('Partner')
            ->assertDontSee('KYB');

        Livewire::actingAs($employer->user)
            ->test(CollaborateInstitute::class)
            ->assertSee('Casa College')
            ->assertDontSee('Neapolis University Pafos')
            ->call('request', $open->id);

        $this->assertDatabaseHas('employer_institution', [
            'employer_id' => $employer->id,
            'institution_id' => $open->id,
            'status' => EmployerInstitutionStatus::Pending->value,
        ]);

        Livewire::actingAs($employer->user)
            ->test(CollaborateInstitute::class)
            ->assertDontSee('Casa College');
    }
}
