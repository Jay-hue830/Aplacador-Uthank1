<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(): View
    {
        $loans = Loan::query()
            ->with(['debtor', 'paymentSchedules'])
            ->orderByDesc('id')
            ->paginate(20);

        return view('loans.index', ['loans' => $loans]);
    }
}
