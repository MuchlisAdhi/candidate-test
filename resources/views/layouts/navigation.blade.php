<nav x-data="{ profileOpen: false }" class="rounded-2xl border border-slate-200 bg-[#fafbf8] shadow-sm">
    <div class="flex h-16 items-center justify-between px-4 sm:px-6">
        <div class="flex items-center gap-8">
            <a href="{{ route('suppliers.index') }}" class="flex items-center gap-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-700 text-white">
                    <i data-lucide="trees" class="icon h-5 w-5"></i>
                </div>
                <div>
                    <p class="text-lg font-bold text-slate-800">CLT Layup</p>
                    <p class="-mt-1 text-[11px] uppercase tracking-[0.16em] text-slate-500">Manager</p>
                </div>
            </a>

            <div class="hidden items-center gap-6 text-sm font-medium text-slate-600 md:flex">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'text-emerald-700' : '' }}">Dashboard</a>
                <a href="{{ route('suppliers.index') }}" class="{{ request()->routeIs('suppliers.*') ? 'text-emerald-700' : '' }}">Suppliers</a>
                <span class="text-slate-400">Inventory</span>
                <span class="text-slate-400">Production</span>
                <span class="text-slate-400">Settings</span>
            </div>
        </div>

        <div class="relative">
            <button type="button" @click="profileOpen = !profileOpen" class="inline-flex items-center gap-3 rounded-xl border border-slate-300 bg-white px-3 py-2 text-left hover:bg-slate-50">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-emerald-100 text-sm font-bold text-emerald-700">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </span>
                <span class="hidden md:block">
                    <span class="block text-sm font-semibold text-slate-800">{{ Auth::user()->name }}</span>
                </span>
                <i data-lucide="chevron-down" class="icon text-slate-400"></i>
            </button>

            <div x-cloak x-show="profileOpen" @click.outside="profileOpen = false" x-transition class="profile-popup absolute right-0 top-[calc(100%+10px)] z-40 w-72 rounded-2xl border border-slate-200 bg-white p-3 shadow-2xl">
                <div class="rounded-xl bg-gradient-to-r from-emerald-50 to-emerald-100 p-3">
                    <p class="text-sm font-semibold text-slate-800">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-slate-600">{{ Auth::user()->email }}</p>
                </div>
                <div class="mt-3 grid gap-2">
                    <a href="{{ route('profile.edit') }}" class="inline-flex items-center rounded-xl px-3 py-2 text-sm text-slate-700 hover:bg-slate-100">
                        <i data-lucide="user-cog" class="icon me-2"></i>Profile Settings
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="inline-flex w-full items-center rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-100" type="submit">
                            <i data-lucide="log-out" class="icon me-2"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>
