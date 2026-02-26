<x-layouts.app title="My Payslips" header="My Payslips"
    subheader="Your payslip PDFs will appear here after HR uploads them.">
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-slate-500">
                    <tr class="border-b border-slate-200">
                        <th class="text-left py-3">Cutoff</th>
                        <th class="text-left py-3">Uploaded</th>
                        <th class="text-right py-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(($payslips ?? collect()) as $p)
                        <tr class="border-b border-slate-100">
                            <td class="py-3 font-medium">
                                {{ \Carbon\Carbon::parse($p->cutoff_start)->format('M d, Y') }}
                                –
                                {{ \Carbon\Carbon::parse($p->cutoff_end)->format('M d, Y') }}
                            </td>
                            <td class="py-3">{{ $p->created_at->format('M d, Y') }}</td>
                            <td class="py-3 text-right">
                                <a class="px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50"
                                    href="{{ route('employee.payslips.show', $p) }}">View</a>
                                <a class="ml-2 px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50"
                                    href="{{ route('employee.payslips.download', $p) }}">Download</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-6 text-center text-slate-500">
                                No payslips found yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>