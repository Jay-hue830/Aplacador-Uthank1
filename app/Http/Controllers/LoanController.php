<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(Request $request): View
    {
        $filterType = $request->validate([
            'type' => ['nullable', 'in:daily,weekly,monthly'],
        ])['type'] ?? null;

        $loans = Loan::query()
            ->with('debtor')
            ->when($filterType !== null, fn ($query) => $query->where('type', $filterType))
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('loans.index', [
            'loans' => $loans,
            'filterType' => $filterType,
        ]);
    }

    public function show(Loan $loan): View
    {
        $loan->load([
            'debtor',
            'payments' => fn ($query) => $query->orderBy('payment_date')->orderBy('id'),
        ]);

        return view('loans.show', ['loan' => $loan]);
    }
}
