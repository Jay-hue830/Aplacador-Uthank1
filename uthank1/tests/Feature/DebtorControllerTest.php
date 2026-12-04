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
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('Name')
            ->assertSeeText('Address')
            ->assertSeeText('Phone')
            ->assertSeeText('Credit Limit')
            ->assertSeeText('Poblacion, Dauis, Bohol')
            ->assertSee(route('debtors.show', $debtorId));
    }

    public function test_guests_see_an_empty_state_when_there_are_no_debtors(): void
    {
        $this->withoutVite();

        $this->get(route('debtors.index'))
            ->assertOk()
            ->assertSeeText('No debtors to display.');
    }

    public function test_the_debtor_directory_is_paginated(): void
    {
        $this->withoutVite();

        for ($number = 1; $number <= 21; $number++) {
            DB::table('debtors')->insert([
                'fname' => 'Person',
                'lname' => sprintf('Test%02d', $number),
                'barangay' => 'Poblacion',
                'town' => 'Dauis',
                'province' => 'Bohol',
                'email' => sprintf('person-%02d@example.test', $number),
                'cell_no' => '09000000001',
                'reference' => 'Leo Reyes',
                'reference_no' => '09000000002',
                'occupation' => 'Teacher',
                'credit_limit' => 30000,
            ]);
        }

        $this->get(route('debtors.index'))
            ->assertOk()
            ->assertSeeText('Person Test01')
            ->assertDontSeeText('Person Test21')
            ->assertSee(route('debtors.index', ['page' => 2]));
    }

    public function test_guests_can_browse_loans_with_balance_and_a_debtor_action(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId, 'monthly');

        $this->get(route('loans.index'))
            ->assertOk()
            ->assertSeeText('ID')
            ->assertSeeText('Debtor Name')
            ->assertSeeText('Type')
            ->assertSeeText('Terms')
            ->assertSeeText('Principal')
            ->assertSeeText((string) $loanId)
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('Monthly')
            ->assertSeeText('₱10,000.00')
            ->assertSee(route('loans.show', $loanId));
    }

    public function test_guests_can_filter_the_loans_list_by_type(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();

        foreach (['daily', 'weekly', 'monthly'] as $type) {
            $this->insertLoan($debtorId, $type);
        }

        $this->get(route('loans.index', ['type' => 'weekly']))
            ->assertOk()
            ->assertViewHas('filterType', 'weekly')
            ->assertViewHas('loans', fn ($loans) => $loans->pluck('type')->all() === ['weekly'])
            ->assertSeeText('Weekly');
    }

    public function test_guests_can_view_a_debtor_and_their_loans(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId, 'weekly');

        $this->assertSame('/debtors/'.$debtorId, route('debtors.show', $debtorId, false));

        $response = $this->get('/debtors/'.$debtorId);

        $response->assertOk()
            ->assertViewIs('debtors.show')
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('Poblacion, Dauis, Bohol')
            ->assertSeeText('09000000001')
            ->assertSeeText('₱30,000.00')
            ->assertSeeText((string) $loanId)
            ->assertSeeText('Weekly')
            ->assertSee(route('loans.show', $loanId));
    }

    public function test_singular_debtor_routes_list_and_show_debtors_with_their_loans(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId, 'monthly');

        $this->get('/debtor')
            ->assertOk()
            ->assertSeeText('Ana Reyes');

        $this->get('/debtor/'.$debtorId)
            ->assertOk()
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('Monthly')
            ->assertSee(route('loans.show', $loanId));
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

    public function test_guests_can_view_loan_details_and_recorded_payments(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId, 'monthly');

        DB::table('payments')->insert([
            'loan_id' => $loanId,
            'payment_date' => '2026-03-15',
            'or_no' => 'OR-100',
            'payee' => 'Ana Reyes',
            'amount' => 1250.50,
        ]);

        $this->get(route('loans.show', $loanId))
            ->assertOk()
            ->assertViewIs('loans.show')
            ->assertSeeText('Loan Details')
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('Monthly')
            ->assertSeeText('₱10,000.00')
            ->assertSeeText('Date')
            ->assertSeeText('OR No')
            ->assertSeeText('Payee')
            ->assertSeeText('Amount')
            ->assertSeeText('Mar 15, 2026')
            ->assertSeeText('OR-100')
            ->assertSeeText('₱1,250.50');
    }

    public function test_the_view_page_returns_not_found_for_a_missing_debtor(): void
    {
        $this->get(route('debtors.show', 1))->assertNotFound();
    }

    public function test_the_loan_page_returns_not_found_for_a_missing_loan(): void
    {
        $this->get(route('loans.show', 1))->assertNotFound();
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
