<?php

namespace App\Http\Controllers;

use App\Models\Debtor;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DebtorController extends Controller
{
    public function index(): View
    {
        $debtors = Debtor::query()
            ->orderBy('lname')
            ->orderBy('fname')
            ->orderBy('id')
            ->paginate(20);

        return view('debtors.index', ['debtors' => $debtors]);
    }

    public function show(Request $request, Debtor $debtor): View
    {
        $filterType = $request->validate([
            'type' => ['nullable', 'in:daily,weekly,monthly'],
        ])['type'] ?? null;

        $loans = $debtor->loans()
            ->when($filterType !== null, fn ($query) => $query->where('type', $filterType))
            ->orderByDesc('id')
            ->get();

        return view('debtors.show', compact('debtor', 'loans', 'filterType'));
    }
}
