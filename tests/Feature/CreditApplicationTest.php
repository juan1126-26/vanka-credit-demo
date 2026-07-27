<?php

namespace Tests\Feature;

use App\Enums\CreditApplicationStatus;
use App\Enums\PersonType;
use App\Models\CreditApplication;
use App\Services\CreditApplicationCalculator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreditApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_natural_amount_boundaries_are_enforced(): void
    {
        $this->submitNatural(['requested_amount' => 999999])->assertSessionHasErrors('requested_amount');
        $this->submitNatural(['requested_amount' => 1000000])->assertSessionHasNoErrors();
        $this->submitNatural(['requested_amount' => 20000000])->assertSessionHasNoErrors();
        $this->submitNatural(['requested_amount' => 20000001])->assertSessionHasErrors('requested_amount');
    }

    public function test_legal_amount_boundaries_are_enforced(): void
    {
        $this->submitLegal(['requested_amount' => 80000000])->assertSessionHasNoErrors();
        $this->submitLegal(['requested_amount' => 80000001])->assertSessionHasErrors('requested_amount');
    }

    public function test_term_boundaries_are_enforced(): void
    {
        $this->submitNatural(['term_months' => 5])->assertSessionHasErrors('term_months');
        $this->submitNatural(['term_months' => 6])->assertSessionHasNoErrors();
        $this->submitNatural(['term_months' => 48])->assertSessionHasNoErrors();
        $this->submitNatural(['term_months' => 49])->assertSessionHasErrors('term_months');
    }

    public function test_natural_person_must_be_at_least_eighteen(): void
    {
        $this->submitNatural(['birth_date' => now()->subYears(18)->addDay()->toDateString()])
            ->assertSessionHasErrors('birth_date');

        $this->submitNatural(['birth_date' => now()->subYears(18)->toDateString()])
            ->assertSessionHasNoErrors();
    }

    public function test_monthly_payment_uses_fixed_installment_formula(): void
    {
        $calculator = new CreditApplicationCalculator();
        $expected = (int) round(10000000 * ((0.02 * ((1 + 0.02) ** 12)) / (((1 + 0.02) ** 12) - 1)));

        $this->assertSame($expected, $calculator->monthlyPayment(10000000, 12));
    }

    public function test_valid_application_can_be_submitted_as_received(): void
    {
        $this->submitNatural()->assertRedirect(route('applications.mine'));

        $this->assertDatabaseHas('credit_applications', [
            'person_type' => PersonType::Natural->value,
            'status' => CreditApplicationStatus::Received->value,
            'requested_amount' => 1000000,
            'term_months' => 12,
            'active_draft_key' => null,
        ]);
    }

    public function test_invalid_application_does_not_become_received(): void
    {
        $this->submitNatural(['requested_amount' => 999999])->assertSessionHasErrors('requested_amount');

        $this->assertDatabaseMissing('credit_applications', [
            'status' => CreditApplicationStatus::Received->value,
        ]);
    }

    public function test_draft_can_be_saved_updated_and_recovered(): void
    {
        $payload = $this->naturalPayload([
            'requested_amount' => 1200000,
            'term_months' => 12,
            'credit_purpose' => 'Inventario',
        ]);

        $this->postJson(route('applications.draft.store'), $payload)->assertOk();
        $this->assertSame(1, CreditApplication::count());

        $this->postJson(route('applications.draft.store'), array_merge($payload, [
            'requested_amount' => 1500000,
        ]))->assertOk();

        $this->assertSame(1, CreditApplication::count());
        $this->assertDatabaseHas('credit_applications', [
            'status' => CreditApplicationStatus::Draft->value,
            'requested_amount' => 1500000,
        ]);

        $this->post(route('applications.lookup'), [
            'person_type' => PersonType::Natural->value,
            'email' => $payload['email'],
            'document_number' => $payload['document_number'],
        ])
            ->assertOk()
            ->assertSee('Borrador activo');
    }

    public function test_submitting_existing_draft_changes_it_to_received(): void
    {
        $payload = $this->naturalPayload();

        $this->postJson(route('applications.draft.store'), $payload)->assertOk();
        $draftId = CreditApplication::first()->id;

        $this->post(route('applications.submit'), $payload)->assertRedirect(route('applications.mine'));

        $this->assertSame(1, CreditApplication::count());
        $this->assertDatabaseHas('credit_applications', [
            'id' => $draftId,
            'status' => CreditApplicationStatus::Received->value,
            'active_draft_key' => null,
        ]);
    }

    private function submitNatural(array $overrides = [])
    {
        return $this->post(route('applications.submit'), $this->naturalPayload($overrides));
    }

    private function submitLegal(array $overrides = [])
    {
        return $this->post(route('applications.submit'), array_merge([
            'person_type' => PersonType::Legal->value,
            'email' => 'empresa@example.com',
            'nit' => '900123456',
            'business_name' => 'Empresa Demo SAS',
            'phone' => '3001234567',
            'requested_amount' => 1000000,
            'term_months' => 12,
            'credit_purpose' => 'Capital de trabajo',
        ], $overrides));
    }

    private function naturalPayload(array $overrides = []): array
    {
        return array_merge([
            'person_type' => PersonType::Natural->value,
            'email' => 'solicitante@example.com',
            'document_number' => '100200300',
            'first_names' => 'Ana Maria',
            'last_names' => 'Perez',
            'birth_date' => now()->subYears(30)->toDateString(),
            'phone' => '3001234567',
            'requested_amount' => 1000000,
            'term_months' => 12,
            'credit_purpose' => 'Educacion',
        ], $overrides);
    }
}
