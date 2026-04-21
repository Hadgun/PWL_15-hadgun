<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LoanDetail;

class LoanController extends Controller
{
    public function show($id)
    {
        $detail = LoanDetail::with('returnData')->findOrFail($id);
        return view('loan.detail', compact('detail'));
    }
}
