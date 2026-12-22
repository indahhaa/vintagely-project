<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::latest('spent_at')->latest('id')->get();
        $total = $expenses->sum('amount');

        return view('expenses.index', compact('expenses', 'total'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category' => 'required|string|max:50',
            'note' => 'required|string|max:200',
            'amount' => 'required|integer|min:1',
            'spent_at' => 'required|date',
        ]);

        Expense::create($data);

        return redirect()->route('expenses.index')->with('success', 'Biaya operasional berhasil dicatat.');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();
        return redirect()->route('expenses.index')->with('success', 'Biaya operasional dihapus.');
    }
}
