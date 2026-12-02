<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DebtorControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_can_browse_debtors_and_find_the_view_link(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();

        $response = $this->get(route('debtors.index'));

        $response->assertOk()
            ->assertSeeText('Reyes, Ana')
            ->assertSee(route('debtors.show', $debtorId));
    }

    public function test_guests_see_an_empty_state_when_there_are_no_debtors(): void
    {
        $this->withoutVite();

        $this->get(route('debtors.index'))
            ->assertOk()
            ->assertSeeText('No debtors to display.');
    }

    public function test_guests_can_browse_loans_with_balance_and_a_debtor_action(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId, 'monthly');

        DB::table('payment_schedules')->insert([
            'loan_id' => $loanId,
            'date' => '2026-02-01',
            'payable' => 1250.50,
            'principal' => 1000,
            'interest' => 250.50,
            'balance' => 1250.50,
        ]);

        $this->get(route('loans.index'))
            ->assertOk()
            ->assertSeeText('ID')
            ->assertSeeText('Debtors')
            ->assertSeeText('Type')
            ->assertSeeText('Terms')
            ->assertSeeText('Principal')
            ->assertSeeText('Balance')
            ->assertSeeText('Actions')
            ->assertSeeText((string) $loanId)
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('Monthly')
            ->assertSeeText('₱1,250.50')
            ->assertSee(route('debtors.show', $debtorId));
    }

    public function test_guests_can_open_the_blank_debtor_page(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();

        $response = $this->get(route('debtors.show', $debtorId));

        $response->assertOk()
            ->assertViewIs('debtors.show')
            ->assertDontSeeText('Ana Reyes');
    }

    public function test_guests_can_filter_debtor_loans_by_type(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();

        foreach (['daily', 'weekly', 'monthly'] as $type) {
            $this->insertLoan($debtorId, $type);
        }

        foreach (['daily', 'weekly', 'monthly'] as $type) {
            $this->get(route('debtors.show', ['debtor' => $debtorId, 'type' => $type]))
                ->assertOk()
                ->assertViewHas('loans', fn ($loans) => $loans->pluck('type')->all() === [$type]);
        }
    }

    public function test_the_view_page_returns_not_found_for_a_missing_debtor(): void
    {
        $this->get(route('debtors.show', 1))->assertNotFound();
    }

    private function insertDebtor(): int
    {
        return DB::table('debtors')->insertGetId([
            'fname' => 'Ana',
            'lname' => 'Reyes',
            'barangay' => 'Poblacion',
            'town' => 'Dauis',
            'province' => 'Bohol',
            'email' => 'ana@example.test',
            'cell_no' => '09000000001',
            'reference' => 'Leo Reyes',
            'reference_no' => '09000000002',
            'occupation' => 'Teacher',
            'credit_limit' => 30000,
        ]);
    }

    private function insertLoan(int $debtorId, string $type): int
    {
        return DB::table('loans')->insertGetId([
            'debtor_id' => $debtorId,
            'type' => $type,
            'principal' => 10000,
            'terms' => 12,
            'interest_rate' => 12,
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
            'status' => 'approved',
            'release_date' => '2026-01-01',
        ]);
    }
}
