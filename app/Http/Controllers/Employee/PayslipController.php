<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Payslip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PayslipController extends Controller
{
    public function index(Request $request)
    {
        $employee = $request->user()->employee;

        $payslips = $employee
            ? $employee->payslips()->orderByDesc('cutoff_end')->get()
            : collect();

        return view('employee.payslips.index', compact('payslips'));
    }

    public function show(Request $request, Payslip $payslip)
    {
        abort_unless(
            $request->user()->employee && $payslip->employee_id === $request->user()->employee->id,
            403
        );

        return view('employee.payslips.show', ['payslip' => $payslip]);
    }

    public function download(Request $request, Payslip $payslip)
    {
        abort_unless(
            $request->user()->employee && $payslip->employee_id === $request->user()->employee->id,
            403
        );

        return Storage::disk('private')->download($payslip->file_path);
    }
}