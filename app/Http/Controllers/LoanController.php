<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->string('type')->toString();
        $allowedTypes = ['daily', 'weekly', 'monthly'];

        $loans = Loan::query()
            ->with(['debtor', 'paymentSchedules'])
            ->when(in_array($type, $allowedTypes, true), fn ($query) => $query->where('type', $type))
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        return view('loans.index', [
            'loans' => $loans,
            'type' => in_array($type, $allowedTypes, true) ? $type : null,
        ]);
    }
}
