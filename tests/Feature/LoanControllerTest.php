<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LoanControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_can_browse_loans(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId);

        $response = $this->get(route('loans.index'));

        $response->assertOk()
            ->assertViewIs('loans.index')
            ->assertSeeText('Reyes, Ana')
            ->assertSeeText((string) $loanId)
            ->assertSeeText('Monthly');
    }

    public function test_guests_can_filter_loans_by_type(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $this->insertLoan($debtorId);

        $response = $this->get(route('loans.index', ['type' => 'daily']));

        $response->assertOk()
            ->assertSeeText('No loans to display.');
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

    private function insertLoan(int $debtorId): int
    {
        return DB::table('loans')->insertGetId([
            'debtor_id' => $debtorId,
            'type' => 'monthly',
            'principal' => '30000.00',
            'terms' => 12,
            'interest_rate' => 18,
            'start_date' => '2026-11-01',
            'end_date' => '2027-10-31',
            'status' => 'approved',
            'release_date' => '2026-11-01',
        ]);
    }
}
