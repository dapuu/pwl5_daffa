<?php

namespace App\Http\Controllers;
 
use App\Models\ReturnsModel;
use App\Models\LoanDetail;
use Illuminate\Http\Request;

class ReturnsController extends Controller
{
    public function index()
    {
        $returns = ReturnsModel::with(['loanDetail.books', 'loanDetail.loan.user'])->get();
        return view('returns.index', compact('returns'));
    }

    public function create()
    {
        $loanDetails = LoanDetail::with(['loan.user', 'books'])->get();
        return view('returns.create', compact('loanDetails'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'loan_detail_id' => 'required|exists:loan_detail,id',
            'amount'         => 'required|integer|min:0',
        ]);
        ReturnsModel::create([
            'loan_detail_id' => $request->loan_detail_id,
            'charge'         => $request->boolean('charge'),
            'amount'         => $request->amount,
        ]);
        LoanDetail::find($request->loan_detail_id)->update(['is_return' => true]);
        return redirect()->route('returns')
            ->with('message', 'Pengembalian berhasil ditambahkan!')
            ->with('alert-type', 'success');
    }

    public function edit($id)
    {
        $return = ReturnsModel::findOrFail($id);
        $loanDetails = LoanDetail::with(['loan.user', 'books'])->get();
        return view('returns.edit', compact('return', 'loanDetails'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'loan_detail_id' => 'required|exists:loan_detail,id',
            'amount'         => 'required|integer|min:0',
        ]);
        ReturnsModel::findOrFail($id)->update([
            'loan_detail_id' => $request->loan_detail_id,
            'charge'         => $request->boolean('charge'),
            'amount'         => $request->amount,
        ]);
        return redirect()->route('returns')
            ->with('message', 'Pengembalian berhasil diupdate!')
            ->with('alert-type', 'success');
    }

    public function destroy($id)
    {
        ReturnsModel::findOrFail($id)->delete();
        return redirect()->route('returns')
            ->with('message', 'Pengembalian berhasil dihapus!')
            ->with('alert-type', 'success');
    }
}