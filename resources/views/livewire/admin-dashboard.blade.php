<div class="space-y-6 font-sans text-sm">
    <!-- Header -->
    <div class="rounded-2xl bg-gradient-to-r from-pink-500 via-violet-600 to-indigo-500 p-6 text-white shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight drop-shadow-md">Admin Dashboard</h1>
                <p class="mt-1 opacity-90">Hello, Admin — overview for
                    <span class="font-semibold">{{ date('F Y', mktime(0,0,0,$currentMonth,1,$currentYear)) }}</span>
                </p>
            </div>
            <div class="flex items-center gap-4">
                <div class="hidden md:block">
                    <input type="search" placeholder="Search users, payments..." class="rounded-full px-4 py-2 w-64 bg-white/20 placeholder-white/70 focus:outline-none focus:ring-2 focus:ring-white/30" />
                </div>
                <button class="rounded-full bg-white/20 px-4 py-2 backdrop-blur-sm hover:bg-white/30 transition">
                    <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl bg-white/60 backdrop-blur-md p-5 shadow-lg ring-1 ring-white/10 hover:scale-[1.02] transition">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs text-neutral-700">Total Users</p>
                    <p class="mt-2 text-2xl font-bold text-neutral-900">{{ $this->stats['total_users'] }}</p>
                    <p class="mt-1 text-xs text-neutral-600">Active this month</p>
                </div>
                <div class="flex flex-col items-end">
                    <div class="rounded-full bg-gradient-to-br from-pink-400 to-indigo-500 p-3 shadow-md text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <span class="mt-2 text-xs text-green-700 font-semibold">+{{ $this->stats['growth'] ?? 0 }}%</span>
                </div>
            </div>
            <div class="mt-3 h-6">
                <div class="h-1 rounded-full bg-neutral-200 overflow-hidden">
                    <div class="h-full rounded-full bg-gradient-to-r from-pink-500 to-violet-600" style="width: {{ min(100, ($this->stats['total_users'] > 0 ? ($this->stats['paid_this_month'] / $this->stats['total_users']) * 100 : 0)) }}%"></div>
                </div>
            </div>
        </div>

        <div class="rounded-xl bg-white/60 backdrop-blur-md p-5 shadow-lg ring-1 ring-white/10 hover:scale-[1.02] transition">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs text-neutral-700">Collected This Month</p>
                    <p class="mt-2 text-2xl font-bold text-neutral-900">Rp {{ number_format($this->stats['total_collected_this_month'], 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-neutral-600">Compared to last month</p>
                </div>
                <div class="flex flex-col items-end">
                    <div class="rounded-full bg-gradient-to-br from-green-400 to-emerald-500 p-3 shadow-md text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h4l3 8 4-16 3 8h4"/></svg>
                    </div>
                    <span class="mt-2 text-xs text-green-700 font-semibold">Rp {{ number_format($this->stats['delta_collected'] ?? 0, 0, ',', '.') }}</span>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-3">
                <div class="w-full h-10 bg-neutral-100 rounded-lg flex items-center px-3">
                    <!-- simple sparkline placeholder -->
                    <svg class="w-full h-6" viewBox="0 0 100 20" preserveAspectRatio="none">
                        <polyline fill="none" stroke="#7c3aed" stroke-width="2" points="0,14 15,10 30,6 45,8 60,4 75,7 90,3 100,5"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="rounded-xl bg-white/60 backdrop-blur-md p-5 shadow-lg ring-1 ring-white/10 hover:scale-[1.02] transition">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs text-neutral-700">Paid This Month</p>
                    <p class="mt-2 text-2xl font-bold text-neutral-900">{{ $this->stats['paid_this_month'] }}</p>
                    <p class="mt-1 text-xs text-neutral-600">Successful payments</p>
                </div>
                <div class="flex flex-col items-end">
                    <div class="rounded-full bg-gradient-to-br from-emerald-400 to-green-600 p-3 shadow-md text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2"/></svg>
                    </div>
                    <span class="mt-2 text-xs text-neutral-500">{{ $this->stats['pending_this_month'] }} pending</span>
                </div>
            </div>
        </div>

        <div class="rounded-xl bg-white/60 backdrop-blur-md p-5 shadow-lg ring-1 ring-white/10 hover:scale-[1.02] transition">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs text-neutral-700">Unpaid This Month</p>
                    <p class="mt-2 text-2xl font-bold text-rose-600">{{ $this->stats['unpaid_this_month'] }}</p>
                    <p class="mt-1 text-xs text-neutral-600">Needs attention</p>
                </div>
                <div class="flex flex-col items-end">
                    <div class="rounded-full bg-gradient-to-br from-rose-400 to-red-600 p-3 shadow-md text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12A9 9 0 1121 12z"/></svg>
                    </div>
                    <span class="mt-2 text-xs text-rose-700 font-semibold">Follow up</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Columns -->
    <div class="grid gap-6 lg:grid-cols-2">
        <!-- Recent Payments -->
        <div class="rounded-2xl bg-white p-6 shadow-md ring-1 ring-neutral-100">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-neutral-900">Recent Payments</h3>
                <span class="text-xs text-neutral-500">{{ $this->recentPayments->count() }} entries</span>
            </div>
            <div class="space-y-3">
                @forelse($this->recentPayments as $payment)
                    <div class="flex items-center justify-between gap-4 p-3 rounded-lg border border-neutral-100 hover:bg-neutral-50 transition">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-full bg-gradient-to-br from-pink-400 to-violet-600 flex items-center justify-center text-white font-bold">
                                {{ strtoupper(substr(optional($payment->user)->name ?? '?', 0, 1)) }}
                            </div>
                            <div>
                                <div class="font-medium text-neutral-900">{{ optional($payment->user)->name ?? 'Unknown user' }}</div>
                                <div class="text-xs text-neutral-500">{{ $payment->period }} • Rp {{ number_format($payment->amount,0,',','.') }}</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="inline-block px-2 py-1 text-xs rounded-full
                                @if($payment->status === 'paid') bg-green-100 text-green-800
                                @elseif($payment->status === 'pending') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst($payment->status) }}
                            </span>
                            <button wire:click.prevent="$emit('openPayment', {{ $payment->id }})" class="text-xs text-indigo-600 hover:underline">Details</button>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-sm text-neutral-500">No recent payments</p>
                @endforelse
            </div>
        </div>

        <!-- Unpaid Users -->
        <div class="rounded-2xl bg-white p-6 shadow-md ring-1 ring-neutral-100">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-neutral-900">Unpaid Users This Month</h3>
                <a href="#" class="text-xs text-indigo-600 hover:underline">Export CSV</a>
            </div>
            <div class="space-y-3 max-h-96 overflow-auto pr-2">
                @forelse($this->unpaidUsers as $user)
                    <div class="flex items-center justify-between gap-4 p-3 rounded-lg border border-neutral-100 hover:bg-neutral-50 transition">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-full bg-neutral-200 flex items-center justify-center text-neutral-700 font-medium">
                                {{ strtoupper(substr($user->name,0,1)) }}
                            </div>
                            <div>
                                <div class="font-medium text-neutral-900">{{ $user->name }}</div>
                                <div class="text-xs text-neutral-500">
                                    {{ $user->email }}
                                    @if($user->house_number)
                                        &nbsp;• House #{{ $user->house_number }}
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <button wire:click.prevent="$emit('remindUser', {{ $user->id }})" class="text-xs bg-amber-100 text-amber-800 px-3 py-1 rounded-full">Remind</button>
                            <span class="text-xs text-rose-600 font-semibold">Unpaid</span>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-sm text-neutral-500">All users have paid!</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Footer Stats -->
    <div class="rounded-xl bg-white/60 backdrop-blur-md p-4 text-xs flex items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="text-neutral-700">Collection Rate</div>
            <div class="font-semibold text-neutral-900">{{ $this->stats['total_users'] > 0 ? round(($this->stats['paid_this_month'] / $this->stats['total_users']) * 100, 1) : 0 }}%</div>
        </div>
        <div class="text-neutral-500">Updated just now</div>
    </div>
</div>

