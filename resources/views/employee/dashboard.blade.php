<x-layouts.app title="Employee Dashboard" header="Employee Dashboard" subheader="View your latest payslip and history.">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-6">
            <div class="text-sm text-slate-500">Latest Payslip</div>
            <div class="text-xl font-semibold mt-1">—</div>
            <div class="text-sm text-slate-600 mt-2">Uploaded: —</div>

            <div class="mt-6 flex gap-3">
                <a href="{{ route('employee.payslips.index') }}"
                    class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm hover:bg-slate-800">
                    Go to Payslips
                </a>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <div class="text-sm text-slate-500">Quick Stats</div>
            <div class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between"><span>Total Payslips</span><span class="font-semibold">—</span></div>
                <div class="flex justify-between"><span>This Year</span><span class="font-semibold">—</span></div>
            </div>
        </div>
    </div>
</x-layouts.app>