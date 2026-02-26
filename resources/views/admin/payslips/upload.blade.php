<x-layouts.app title="Upload Payslips" header="Upload Payslips"
    subheader="Upload PDF files named by employee number and cutoff.">
    <div class="bg-white border border-slate-200 rounded-xl p-6">
        <div class="text-sm text-slate-600">
            Filename format:
            <span class="font-mono bg-slate-50 border border-slate-200 px-2 py-1 rounded">
                EMP001_2026-02-01_2026-02-15.pdf
            </span>
        </div>

        <form method="POST" action="{{ route('admin.payslips.store') }}" enctype="multipart/form-data"
            class="mt-4 space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium mb-2">Upload PDF(s)</label>
                <input type="file" name="pdfs[]" multiple accept="application/pdf"
                    class="block w-full text-sm border border-slate-200 rounded-lg p-2 bg-white">
                @error('pdfs') <div class="text-sm text-red-600 mt-2">{{ $message }}</div> @enderror
                @error('pdfs.*') <div class="text-sm text-red-600 mt-2">{{ $message }}</div> @enderror
            </div>

            <button class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm hover:bg-slate-800">
                Upload
            </button>
        </form>
    </div>

    @if(session('results'))
    @php($r = session('results'))
    <div class="mt-6 bg-white border border-slate-200 rounded-xl p-6">
        <div class="text-base font-semibold">Upload Results</div>
        <div class="mt-2 text-sm text-slate-700">
            Uploaded: <span class="font-semibold">{{ $r['uploaded'] }}</span>
        </div>

        @if(!empty($r['failed']))
            <div class="mt-4">
                <div class="text-sm font-medium text-red-700">Failed Files</div>
                <ul class="mt-2 text-sm text-slate-700 list-disc pl-5 space-y-1">
                    @foreach($r['failed'] as [$file, $reason])
                        <li><span class="font-mono">{{ $file }}</span> — {{ $reason }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
    @endif
</x-layouts.app>