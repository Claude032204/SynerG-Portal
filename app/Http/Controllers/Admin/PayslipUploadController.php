<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Payslip;
use Illuminate\Http\Request;

class PayslipUploadController extends Controller
{
    public function create()
    {
        return view('admin.payslips.upload');
    }

    public function store(Request $request)
    {
        $request->validate([
            'pdfs' => ['required', 'array', 'min:1'],
            'pdfs.*' => ['file', 'mimes:pdf', 'max:10240'],
        ]);

        $results = ['uploaded' => 0, 'failed' => []];

        foreach ($request->file('pdfs') as $file) {
            $original = $file->getClientOriginalName();

            // Expect: EMP001_2026-02-01_2026-02-15.pdf
            $name = pathinfo($original, PATHINFO_FILENAME);
            $parts = explode('_', $name);

            if (count($parts) < 3) {
                $results['failed'][] = [$original, 'Bad filename. Use EMPNO_YYYY-MM-DD_YYYY-MM-DD.pdf'];
                continue;
            }

            [$employeeNo, $cutoffStart, $cutoffEnd] = array_slice($parts, 0, 3);

            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $cutoffStart) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $cutoffEnd)) {
                $results['failed'][] = [$original, 'Bad date format. Use YYYY-MM-DD'];
                continue;
            }

            $employee = Employee::where('employee_no', $employeeNo)->first();
            if (!$employee) {
                $results['failed'][] = [$original, "Employee not found: {$employeeNo}"];
                continue;
            }

            // Store privately under payslips/EMP001/
            $storedPath = $file->storeAs("payslips/{$employeeNo}", $original, 'private');

            Payslip::create([
                'employee_id' => $employee->id,
                'cutoff_start' => $cutoffStart,
                'cutoff_end' => $cutoffEnd,
                'file_path' => $storedPath,
                'uploaded_by' => $request->user()->id,
            ]);

            $results['uploaded']++;
        }

        return back()->with('results', $results);
    }
}