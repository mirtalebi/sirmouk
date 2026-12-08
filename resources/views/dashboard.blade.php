<x-layouts.app :title="__('Dashboard')">
    @php
        $accounts = \App\Models\Account::query()->orderBy('name')->get();
    @endphp

    <main class="mx-auto min-h-full w-full min-w-0 max-w-7xl space-y-6 p-1 sm:p-3 lg:p-5">
        <section class="relative isolate overflow-hidden rounded-3xl bg-gradient-to-l from-emerald-950 via-emerald-900 to-teal-800 px-5 py-7 text-white shadow-lg sm:px-8 sm:py-9">
            <div class="pointer-events-none absolute -left-12 -top-20 -z-10 size-64 rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -left-4 -top-12 -z-10 size-44 rounded-full border border-white/10"></div>

            <div class="relative flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-medium text-emerald-100 ring-1 ring-inset ring-white/15">
                        <span class="size-1.5 rounded-full bg-emerald-300"></span>
                        نمای کلی کسب‌وکار
                    </span>
                    <h1 class="mt-4 text-2xl font-bold tracking-tight sm:text-3xl">داشبورد مالی</h1>
                    <p class="mt-2 text-sm leading-7 text-emerald-100/85 sm:text-base">
                        گزارش‌ها، حساب‌ها و عملیات مالی خود را از یک نمای یکپارچه مدیریت کنید.
                    </p>
                </div>

                <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
                    <a href="{{ route('order') }}" wire:navigate
                        class="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-emerald-950 shadow-sm transition hover:bg-emerald-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 7.5h16.5l-1.5 12h-13.5l-1.5-12Zm4.5 0a3.75 3.75 0 0 1 7.5 0M9 12v1.5m6-1.5v1.5" />
                        </svg>
                        سفارش‌گیری
                    </a>
                    <a href="{{ route('accounts.index') }}" wire:navigate
                        class="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-xl border border-white/25 bg-white/10 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5M5.25 9v10.5h13.5V9M9 19.5v-6h6v6" />
                        </svg>
                        مدیریت حساب‌ها
                    </a>
                </div>
            </div>
        </section>

        <section aria-label="دسترسی سریع" class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
            <a href="{{ route('transactions.filterByDate') }}" wire:navigate
                class="group flex min-h-24 items-center gap-4 rounded-2xl border border-zinc-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-md dark:border-zinc-700 dark:bg-zinc-900">
                <span class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-700 transition group-hover:bg-sky-100 dark:bg-sky-950/60 dark:text-sky-300">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-6" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 3v3m8-3v3M4.5 9h15M5 5.5h14a1.5 1.5 0 0 1 1.5 1.5v12A1.5 1.5 0 0 1 19 20.5H5A1.5 1.5 0 0 1 3.5 19V7A1.5 1.5 0 0 1 5 5.5Z" />
                        <path stroke-linecap="round" d="M8 13h3m-3 3h7" />
                    </svg>
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block font-semibold text-zinc-900 dark:text-white">گزارش تراکنش‌ها</span>
                    <span class="mt-1 block text-sm text-zinc-500 dark:text-zinc-400">بررسی و فیلتر تراکنش‌ها بر اساس تاریخ</span>
                </span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5 shrink-0 text-zinc-400 transition group-hover:-translate-x-1 group-hover:text-emerald-700" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                </svg>
            </a>

            <a href="{{ route('invoice.calc') }}" wire:navigate
                class="group flex min-h-24 items-center gap-4 rounded-2xl border border-zinc-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-md dark:border-zinc-700 dark:bg-zinc-900">
                <span class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-violet-700 transition group-hover:bg-violet-100 dark:bg-violet-950/60 dark:text-violet-300">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-6" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 3.75h10A1.75 1.75 0 0 1 18.75 5.5v15L16 18.75l-2.5 1.75-2.5-1.75-2.5 1.75-2.75-1.75v-15A1.75 1.75 0 0 1 7 3.75Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 8h7m-7 4h7m-7 4h3" />
                    </svg>
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block font-semibold text-zinc-900 dark:text-white">جمع فاکتورها</span>
                    <span class="mt-1 block text-sm text-zinc-500 dark:text-zinc-400">محاسبه و مشاهده گزارش فاکتورها</span>
                </span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5 shrink-0 text-zinc-400 transition group-hover:-translate-x-1 group-hover:text-emerald-700" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                </svg>
            </a>

            <a href="{{ route('products.sell') }}" wire:navigate
                class="group flex min-h-24 items-center gap-4 rounded-2xl border border-zinc-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-md dark:border-zinc-700 dark:bg-zinc-900 sm:col-span-2 xl:col-span-1">
                <span class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-700 transition group-hover:bg-amber-100 dark:bg-amber-950/60 dark:text-amber-300">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-6" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 7.5h16.5l-1.5 12h-13.5l-1.5-12Zm4.5 0a3.75 3.75 0 0 1 7.5 0" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12v1.5m6-1.5v1.5" />
                    </svg>
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block font-semibold text-zinc-900 dark:text-white">محصولات فروخته‌شده</span>
                    <span class="mt-1 block text-sm text-zinc-500 dark:text-zinc-400">مشاهده جزئیات فروش محصولات</span>
                </span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5 shrink-0 text-zinc-400 transition group-hover:-translate-x-1 group-hover:text-emerald-700" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                </svg>
            </a>
        </section>

        <section class="grid w-full min-w-0 items-start gap-5 xl:grid-cols-5">
            <div class="min-w-0 rounded-2xl border border-zinc-200 bg-white p-4 shadow-sm sm:p-6 dark:border-zinc-700 dark:bg-zinc-900 xl:col-span-3">
                <div class="mb-5 flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-zinc-900 dark:text-white">روند فاکتورها</h2>
                        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">نمایش تعداد فاکتورها در بازه‌های زمانی</p>
                    </div>
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 18.75 9 13.5l3.75 3.75L20.25 9M15 9h5.25v5.25" />
                        </svg>
                    </span>
                </div>
                <div class="min-w-0 w-full">
                    <livewire:invoice.invoices-chart />
                </div>
            </div>

            <div class="min-w-0 rounded-2xl border border-zinc-200 bg-white p-4 shadow-sm sm:p-6 dark:border-zinc-700 dark:bg-zinc-900 xl:col-span-2">
                <div class="mb-5 flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-zinc-900 dark:text-white">حساب‌ها</h2>
                        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">مانده حساب‌های ثبت‌شده</p>
                    </div>
                    <a href="{{ route('accounts.index') }}" wire:navigate class="shrink-0 text-sm font-semibold text-emerald-700 transition hover:text-emerald-800 dark:text-emerald-400 dark:hover:text-emerald-300">
                        مشاهده همه
                    </a>
                </div>

                <div class="space-y-3">
                    @forelse($accounts as $account)
                        <a href="{{ route('account.transactions.list', $account->id) }}" wire:navigate
                            class="group flex items-center gap-3 rounded-xl border border-zinc-100 p-3 transition hover:border-emerald-200 hover:bg-emerald-50/60 dark:border-zinc-800 dark:hover:border-emerald-900 dark:hover:bg-emerald-950/20">
                            <span class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-zinc-100 text-zinc-600 transition group-hover:bg-emerald-100 group-hover:text-emerald-800 dark:bg-zinc-800 dark:text-zinc-300 dark:group-hover:bg-emerald-900/50 dark:group-hover:text-emerald-200">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="size-5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 9.5 12 4l9 5.5M4.5 10v8.5m5-8.5v8.5m5-8.5v8.5m5-8.5v8.5M3 21h18M2.5 18.5h19" />
                                </svg>
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="block truncate text-sm font-semibold text-zinc-800 dark:text-zinc-100">{{ $account->name }}</span>
                                <span class="mt-1 block text-xs text-zinc-500 dark:text-zinc-400">موجودی</span>
                            </span>
                            <span class="shrink-0 text-sm font-bold tabular-nums text-zinc-900 dark:text-white">{{ number_format($account->balance) }}</span>
                        </a>
                    @empty
                        <div class="rounded-xl border border-dashed border-zinc-300 px-4 py-8 text-center dark:border-zinc-700">
                            <p class="font-medium text-zinc-700 dark:text-zinc-200">هنوز حسابی ثبت نشده است.</p>
                            <a href="{{ route('accounts.create') }}" wire:navigate class="mt-3 inline-flex text-sm font-semibold text-emerald-700 hover:text-emerald-800 dark:text-emerald-400">
                                ایجاد حساب جدید
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </main>
</x-layouts.app>
