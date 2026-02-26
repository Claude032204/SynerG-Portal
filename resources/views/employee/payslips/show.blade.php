<x-layouts.app title="Payslip" header="Payslip" subheader="View and download your payslip PDF.">
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <div class="text-sm text-slate-500">Cutoff</div>
                <div class="text-lg font-semibold mt-1">
                    {{ \Carbon\Carbon::parse($payslip->cutoff_start)->format('M d, Y') }}
                    –
                    {{ \Carbon\Carbon::parse($payslip->cutoff_end)->format('M d, Y') }}
                </div>
                <div class="text-sm text-slate-600 mt-2">
                    Uploaded: {{ $payslip->created_at->format('M d, Y') }}
                </div>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('employee.payslips.index') }}"
                    class="px-3 py-2 text-sm rounded-lg border border-slate-200 hover:bg-slate-50">
                    Back
                </a>
                <a href="{{ route('employee.payslips.download', $payslip) }}"
                    class="px-3 py-2 text-sm rounded-lg bg-slate-900 text-white hover:bg-slate-800">
                    Download PDF
                </a>
            </div>
        </div>

        <div class="mt-6">
            <div class="text-sm text-slate-500 mb-2">PDF Preview (optional)</div>
            <div class="rounded-lg border border-slate-200 overflow-hidden bg-slate-50">
                <div class="p-4 text-sm text-slate-600">
                    Preview will be added later (we can stream the PDF securely). For now, use Download.
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>