@php
    /** @var \App\Models\User $currentUser */
    $currentUser = auth()->user();
    $employee = $currentUser?->employee;
    $displayName = $employee?->full_name ?? $currentUser?->username ?? 'User';
    $roleLabel = $currentUser?->getRoleLabelAttribute() ?? 'User';

    $badgeStyle = match (true) {
        $currentUser?->isSuperAdmin() => 'bg-purple-50 text-purple-700 border-purple-200',
        $currentUser?->isHr() => 'bg-blue-50 text-blue-700 border-blue-200',
        $currentUser?->isManager() => 'bg-amber-50 text-amber-700 border-amber-200',
        default => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    };
@endphp

<header class="h-14 flex items-center justify-between px-8 bg-white border-b border-slate-200 sticky top-0 z-30 shadow-2xs">
    <nav class="flex items-center gap-2 text-xs text-slate-400">
        <a href="{{ route('dashboard') }}" class="hover:text-slate-600 transition">Workspace</a>
        <span>/</span>
        <span class="text-slate-800 font-semibold">{{ $page ?? 'Dashboard' }}</span>
    </nav>

    <div class="flex items-center gap-4">
        {{-- Role badge --}}
        <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-full border {{ $badgeStyle }}">
            {{ $roleLabel }}
        </span>

        {{-- User details --}}
        <div class="flex items-center gap-2.5 pl-2 border-l border-slate-200">
            <div class="w-8 h-8 rounded-full bg-teal-100 text-[#0F766E] font-semibold text-xs flex items-center justify-center border border-teal-200">
                {{ strtoupper(substr($displayName, 0, 1)) }}
            </div>
            <div class="flex flex-col">
                <span class="text-xs font-semibold text-slate-800 leading-tight">{{ $displayName }}</span>
                <span class="text-[10px] text-slate-400">{{ $employee?->employee_code ?? $currentUser?->username }}</span>
            </div>
        </div>
    </div>
</header>
