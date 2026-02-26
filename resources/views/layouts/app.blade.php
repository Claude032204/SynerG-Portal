<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'HR Portal' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 text-slate-800">
    <div class="min-h-screen flex">

        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-slate-200 hidden md:flex md:flex-col">
            <div class="px-6 py-5 border-b border-slate-200">
                <div class="text-lg font-semibold tracking-tight">HR Portal</div>
                <div class="text-xs text-slate-500 mt-1">Payslip Module (MVP)</div>
            </div>

            @php
                $isAdmin = auth()->check() && auth()->user()->email === config('hr.admin_email');
            @endphp

            <nav class="px-3 py-4 space-y-1">
                @if($isAdmin)
                    <a href="{{ route('admin.dashboard') }}"
                        class="block px-3 py-2 rounded-lg hover:bg-slate-100 {{ request()->routeIs('admin.dashboard') ? 'bg-slate-100 font-medium' : '' }}">
                        Admin Dashboard
                    </a>

                    <a href="{{ route('admin.payslips.upload') }}"
                        class="block px-3 py-2 rounded-lg hover:bg-slate-100 {{ request()->routeIs('admin.payslips.upload') ? 'bg-slate-100 font-medium' : '' }}">
                        Upload Payslips
                    </a>

                    <a href="{{ route('admin.payslips.index') }}"
                        class="block px-3 py-2 rounded-lg hover:bg-slate-100 {{ request()->routeIs('admin.payslips.index') ? 'bg-slate-100 font-medium' : '' }}">
                        Manage Payslips
                    </a>
                @else
                    <a href="{{ route('employee.dashboard') }}"
                        class="block px-3 py-2 rounded-lg hover:bg-slate-100 {{ request()->routeIs('employee.dashboard') ? 'bg-slate-100 font-medium' : '' }}">
                        Dashboard
                    </a>

                    <a href="{{ route('employee.payslips.index') }}"
                        class="block px-3 py-2 rounded-lg hover:bg-slate-100 {{ request()->routeIs('employee.payslips.*') ? 'bg-slate-100 font-medium' : '' }}">
                        Payslips
                    </a>
                @endif
            </nav>

            <div class="mt-auto px-6 py-4 border-t border-slate-200 text-xs text-slate-500">
                © {{ date('Y') }} HR Portal
            </div>
        </aside>

        <!-- Main -->
        <div class="flex-1 flex flex-col">

            <!-- Topbar -->
            <header class="bg-white border-b border-slate-200">
                <div class="px-4 md:px-8 py-4 flex items-center justify-between">
                    <div>
                        <div class="text-sm font-semibold">{{ $header ?? 'Dashboard' }}</div>
                        <div class="text-xs text-slate-500">{{ $subheader ?? 'Welcome back.' }}</div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="text-right">
                            <div class="text-sm font-medium">{{ auth()->user()->name ?? 'Demo User' }}</div>
                            <div class="text-xs text-slate-500">
                                {{ (auth()->check() && auth()->user()->email === config('hr.admin_email')) ? 'HR Admin' : 'Employee' }}
                            </div>
                        </div>

                        @if(Route::has('logout'))
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="px-3 py-2 text-sm rounded-lg border border-slate-200 hover:bg-slate-50">
                                    Logout
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </header>

            <main class="px-4 md:px-8 py-6">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>

</html>