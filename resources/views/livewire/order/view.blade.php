<div x-data='{ tempBasket: {},
    products: @json(\App\Models\Product::all()),
    getProduct(id) { return this.products.find((item) => item.id == id) },
    addToBasket(id) { this.tempBasket[id] = this.tempBasket[id] ? this.tempBasket[id] + 1 : 1; },
    removeFromBasket(id) {
        if (!this.tempBasket[id]) return;
        this.tempBasket[id] -= 1;
        if (this.tempBasket[id] == 0) delete this.tempBasket[id];
    },

{{--    courierPrice: 0, --}}
{{--    discountPrice: 0, --}}
{{--    addedPackagingPrice: 0, --}}
    getSumPackaging() {
        sum = 0;
        for(const [key, count] of Object.entries(this.tempBasket)) {
            sum += count * this.getProduct(key).packaging_amount
        }
{{--        sum -= -(this.addedPackagingPrice); --}}
        $wire.packaging_price = sum;
        return sum;
    },

    getSumTempBasket() {
        sum = 0;
        for(const [key, count] of Object.entries(this.tempBasket)) {
            sum += (count * this.getProduct(key).price);
        }
        sum += this.getSumPackaging();
{{--        sum -= -(this.courierPrice); --}}
{{--        sum -= this.discountPrice; --}}
        $wire.total_price = sum;
        return sum;
    },
    printUsingIframe(customer, basket) {


    }
    }' class="-mx-3 w-[calc(100%+3rem)] max-w-7xl min-w-0 space-y-4 p-2 pb-24 sm:mx-auto sm:w-full sm:p-4 md:pb-0 lg:p-5"
    @basket-updated.window="console.log($event.detail.basket); tempBasket = (Array.isArray($event.detail.basket) ? Object.fromEntries($event.detail.basket) : $event.detail.basket);"
    @print-invoice-client.window="
        let customer = $event.detail.customer;
        let basket = $event.detail.basket;
        console.log(customer);

        customer.discount_price = customer.discount_price ? Number(customer.discount_price) : 0;
        customer.courier_price = customer.courier_price ? Number(customer.courier_price) : 0;
        customer.packaging_price = customer.packaging_price ? Number(customer.packaging_price) : 0;

        document.getElementById('customer-name').textContent = customer.name;
        document.getElementById('customer-mobile').textContent = customer.mobile;
        document.getElementById('customer-address').textContent = customer.address;
        document.getElementById('discount-price').textContent = '-' + customer.discount_price.toLocaleString();
        document.getElementById('packaging-price').textContent = customer.packaging_price.toLocaleString();
        document.getElementById('tax-price').textContent = customer.tax_price.toLocaleString();
        document.getElementById('delivery-price').textContent = customer.courier_price.toLocaleString();
        document.getElementById('print-order-id').textContent = '#' + customer.id;
        document.getElementById('print-order-date').textContent = 'ساعت ' + customer.time;

        document.getElementById('discount-box').style.display = customer.discount_price ? 'flex' : 'none';
        document.getElementById('delivery-box').style.display = customer.courier_price ? 'flex' : 'none';
        document.getElementById('packaging-box').style.display = customer.packaging_price ? 'flex' : 'none';
        document.getElementById('tax-box').style.display = customer.tax_price ? 'flex' : 'none';

        // Fill items
        const itemsBody = document.getElementById('items-table');
        itemsBody.innerHTML = ''; // clear previous rows

        let total = Number(customer.courier_price) - Number(customer.discount_price) + Number(customer.packaging_price) + Number(customer.tax_price);
        basket.forEach(item => {
            const row = `
                <tr>
                    <td>${item.name}</td>
                    <td>${item.pivot.quantity}</td>
                    <td>${(item.pivot.quantity * item.pivot.unit_price).toLocaleString()}</td>
                </tr>
            `;
            itemsBody.innerHTML += row;

            total += item.pivot.quantity * item.pivot.unit_price;
        });

        // Fill total
        document.getElementById('final-total').textContent = total.toLocaleString();

        const content = document.getElementById('to-print').innerHTML;
        const iframe = document.getElementById('print-iframe');

        const doc = iframe.contentWindow.document;
        doc.open();
        doc.write(`<html dir='rtl'><body style='font-family: Peyda; padding: 5px;'>${content}`);
        doc.close();

        iframe.contentWindow.focus();
        iframe.contentWindow.print();
    ">

    <script src="/assets/js/num2persian.min.js"></script>
    <section class="min-w-0 rounded-2xl border border-zinc-200 bg-white p-3 shadow-sm sm:p-4 dark:border-zinc-700 dark:bg-zinc-900">
        <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-xl font-bold tracking-tight text-zinc-900 dark:text-white">
            @if ($invoice)
                ویرایش فاکتور #{{ $invoice->id }}
            @else
                ثبت فاکتور جدید
            @endif
                </h1>
            </div>
            @if ($invoice)
                <span class="inline-flex w-fit items-center rounded-full bg-amber-50 px-3 py-1 text-sm font-medium text-amber-800 dark:bg-amber-950/50 dark:text-amber-300">حالت ویرایش</span>
            @endif
        </div>

        <div class="grid min-w-0 gap-3 xl:grid-cols-5">

            <form class="order-2 min-w-0 rounded-2xl border border-zinc-200 p-3 sm:p-4 dark:border-zinc-700 xl:col-span-2 xl:order-1">

                <div id="order-basket" class="mb-3 scroll-mt-24">
                    <div class="mb-2 flex items-center justify-between gap-3">
                        <h2 class="font-bold text-zinc-900 dark:text-white">سبد سفارش</h2>
                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-sm font-semibold text-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300" x-text="Object.values(tempBasket).reduce((total, count) => total + count, 0) + ' قلم'"></span>
                    </div>
                    <template x-if="Object.keys(tempBasket).length === 0">
                        <div class="rounded-xl border border-dashed border-zinc-300 px-3 py-3 text-center text-sm text-zinc-600 dark:border-zinc-700 dark:text-zinc-300">
                            سبد سفارش خالی است
                        </div>
                    </template>
                    <div class="space-y-2">
                        <template x-for="(rowValue, rowKey) in tempBasket" :key="rowKey">
                            <div class="flex min-w-0 items-center gap-2 rounded-xl bg-zinc-50 p-2 dark:bg-zinc-800/70">
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-zinc-900 dark:text-white" x-text="getProduct(rowKey).name"></p>
                                    <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400"><span x-text="Number(getProduct(rowKey).price).toLocaleString()"></span> تومان</p>
                                </div>
                                <div class="flex shrink-0 items-center gap-2">
                                    <button type="button" @click="removeFromBasket(rowKey)" class="flex size-9 items-center justify-center rounded-lg border border-zinc-200 bg-white text-zinc-700 transition hover:border-red-200 hover:text-red-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-emerald-600 dark:border-zinc-600 dark:bg-zinc-700 dark:text-white" :aria-label="'کاهش تعداد ' + getProduct(rowKey).name">
                                        <span aria-hidden="true">−</span>
                                    </button>
                                    <span class="min-w-5 text-center text-sm font-bold tabular-nums text-zinc-900 dark:text-white" x-text="rowValue"></span>
                                    <button type="button" @click="addToBasket(rowKey)" class="flex size-9 items-center justify-center rounded-lg bg-emerald-700 text-white transition hover:bg-emerald-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600" :aria-label="'افزایش تعداد ' + getProduct(rowKey).name">
                                        <span aria-hidden="true">+</span>
                                    </button>
                                </div>
                                <p class="hidden shrink-0 text-sm font-bold tabular-nums text-zinc-900 sm:block dark:text-white">
                                    <span x-text="(rowValue * getProduct(rowKey).price).toLocaleString()"></span>
                                    <span class="text-xs font-normal text-zinc-500 dark:text-zinc-400">تومان</span>
                                </p>
                            </div>
                        </template>
                    </div>
                    <div class="mt-3 space-y-2 border-t border-zinc-200 pt-3 dark:border-zinc-700">
                        <div class="flex items-center justify-between text-sm text-zinc-600 dark:text-zinc-300">
                            <span>بسته‌بندی</span>
                            <span><span x-text="getSumPackaging().toLocaleString()"></span> تومان</span>
                        </div>
                        <div class="flex items-center justify-between text-base font-bold text-zinc-900 dark:text-white">
                            <span>جمع سفارش</span>
                            <span><span x-text="getSumTempBasket().toLocaleString()"></span> تومان</span>
                        </div>
                    </div>
                </div>

                <details
                    x-data="{ expanded: window.matchMedia('(min-width: 768px)').matches || @json(isset($invoice) || $errors->any()) }"
                    x-bind:open="expanded" x-on:toggle="expanded = $el.open"
                    class="group border-t border-zinc-200 pt-2 dark:border-zinc-700">
                    <summary class="mb-3 flex min-h-11 cursor-pointer list-none items-center justify-between gap-3 rounded-xl border border-zinc-200 px-3 py-2 text-sm font-semibold text-zinc-800 marker:hidden md:hidden dark:border-zinc-700 dark:text-zinc-100">
                        <span>اطلاعات تکمیلی <span class="font-normal text-zinc-500 dark:text-zinc-400">(مشتری، پیک و تخفیف)</span></span>
                        <svg class="size-4 shrink-0 transition-transform group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                        </svg>
                    </summary>
                    <div class="space-y-3">
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div class="mb-3">
                        <label for="mobile" class="block mb-2 text-sm font-medium text-gray-900">شماره
                            تلفن</label>
                        <input type="text" id="mobile" wire:model="customerMobile"
                            class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 "
                            placeholder="شماره تلفن با صفر" required x-data
                            x-on:input="
                                   if ($el.value.length === 11) {
                                       $wire.call('findUser', $el.value)
                                   }
                               " />
                        @error('customerMobile')
                            <div class="text-sm text-red-500">
                                {{ $message }}
                            </div>
                        @enderror
                        <button type="button" wire:click="openSnapModal"
                            class="mt-2 w-full px-4 py-2 bg-blue-500 text-white text-sm rounded-lg hover:bg-blue-600 transition">
                            وارد کردن از لینک اسنپ
                        </button>
                    </div>

                    <div wire:loading wire:target="findUser" class="flex justify-center items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true"
                            class="size-5 fill-on-surface motion-safe:animate-spin dark:fill-on-surface-dark">
                            <path d="M12,1A11,11,0,1,0,23,12,11,11,0,0,0,12,1Zm0,19a8,8,0,1,1,8-8A8,8,0,0,1,12,20Z"
                                opacity=".25" />
                            <path
                                d="M10.14,1.16a11,11,0,0,0-9,8.92A1.59,1.59,0,0,0,2.46,12,1.52,1.52,0,0,0,4.11,10.7a8,8,0,0,1,6.66-6.61A1.42,1.42,0,0,0,12,2.69h0A1.57,1.57,0,0,0,10.14,1.16Z" />
                        </svg>
                    </div>
                    <div class="mb-3" wire:loading.remove wire:target="findUser">
                        <div class="flex justify-between">
                            <label for="name" class="block mb-2 text-sm font-medium text-gray-900">نام مشتری
                            </label>
                            @if (isset($user))
                                <button type="button" wire:click="updateUserModal"
                                    class="text-blue-400 text-sm cursor-pointer">مشاهده</button>
                            @endif
                        </div>
                        <input type="text" id="name" wire:model="customerName"
                            class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 "
                            placeholder="نام و نام خانوادگی ..." required />
                        @error('customerName')
                            <div class="text-sm text-red-500">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div class="mb-3" x-data="{
                        realValue: @entangle('courierPrice'),
                        formatted: '',
                        init() {
                            this.formatted = this.realValue;
                    
                            this.$watch('realValue', value => {
                                this.formatted = value;
                            });
                        },
                        formatNumber(value) {
                            let raw = value.replace(/,/g, '');
                            if (isNaN(raw)) return '';
                    
                            this.formatted = this.realValue;
                    
                            this.$watch('realValue', value => {
                                this.formatted = Number(value).toLocaleString();
                            });
                    
                            this.realValue = raw;
                            {{--                            courierPrice = raw; --}}
                            this.formatted = Number(raw).toLocaleString();
                            $wire.courierPrice = raw;
                        }
                    }">
                        <label for="name" class="block mb-2 text-sm font-medium text-gray-900">هزینه پیک</label>
                        <input type="text" id="name" x-model="formatted"
                            @input="formatNumber($event.target.value)"
                            class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 "
                            placeholder="به تومان" required />
                        @error('courierPrice')
                            <div class="text-sm text-red-500">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3" x-data="{
                        realValue: @entangle('discountPrice'),
                        formatted: '',
                        init() {
                            this.formatted = this.realValue;
                            this.$watch('realValue', value => {
                                this.formatted = value;
                            });
                        },
                        formatNumber(value) {
                            let raw = value.replace(/,/g, '');
                            if (isNaN(raw)) return '';
                    
                            this.formatted = this.realValue;
                    
                            this.$watch('realValue', value => {
                                this.formatted = Number(value).toLocaleString();
                            });
                    
                            this.realValue = raw;
                            {{--                            discountPrice = raw; --}}
                            this.formatted = Number(raw).toLocaleString();
                            $wire.discountPrice = raw;
                        }
                    }">
                        <label for="mobile" class="block mb-2 text-sm font-medium text-gray-900">تخفیف</label>
                        <input type="text" id="mobile" x-model="formatted"
                            @input="formatNumber($event.target.value)"
                            class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 "
                            placeholder="به تومان" required />
                        @error('discountPrice')
                            <div class="text-sm text-red-500">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div class="mb-3" x-data="{
                        realValue: @entangle('addedPackagingPrice'),
                        formatted: '',
                        init() {
                            this.formatted = this.realValue;
                            this.$watch('realValue', value => {
                                this.formatted = value;
                            });
                        },
                        formatNumber(value) {
                            let raw = value.replace(/,/g, '');
                            if (isNaN(raw)) return '';
                    
                            this.formatted = this.realValue;
                    
                            this.$watch('realValue', value => {
                                this.formatted = Number(value).toLocaleString();
                            });
                    
                            this.realValue = raw;
                            {{--                            addedPackagingPrice = this.realValue; --}}
                            this.formatted = Number(raw).toLocaleString();
                            $wire.addedPackagingPrice = raw;
                        }
                    }">
                        <label for="mobile" class="block mb-2 text-sm font-medium text-gray-900">مبلغ بسته بندی
                            مازاد</label>
                        <input type="text" id="mobile" x-model="formatted"
                            @input="formatNumber($event.target.value)"
                            class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 "
                            placeholder="به تومان" required />
                        @error('addedPackagingPrice')
                            <div class="text-sm text-red-500">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div wire:loading.remove wire:target="findUser"
                        class="flex items-end gap-2 w-full justify-center sm:col-span-2">
                        @if (empty($add_address))
                            <div class="relative flex w-full flex-col gap-1 text-neutral-600 dark:text-neutral-300">
                                <label for="os" class="w-fit pl-0.5 text-sm">آدرس</label>
                                <div class="flex items-center gap-2">
                                    <button wire:show="address_id" x-transition.duration.100ms
                                        wire:transition.scale.origin.right wire:click="address_id = null"
                                        type="button">
                                        <svg wire:loading.remove wire:target="deleteAddress"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" class="size-6 text-red-500">
                                            <path fill="currentColor" fill-rule="evenodd"
                                                d="M7 1L1 7l5 5l-5 5l6 6l5-5l5 5l6-6l-5-5l5-5l-6-6l-5 5z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                    <select wire:model="address_id" id="os" name="os"
                                        class="w-full appearance-none rounded-sm border border-neutral-300 bg-neutral-50 px-4 py-2 text-sm">
                                        <option value="" selected></option>
                                        @forelse($addresses as $address)
                                            <option {{ $address->id == $address_id ? 'selected' : '' }}
                                                value="{{ $address->id }}">{{ $address->address }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                    <button wire:click="addAddressInput()" type="button"
                                        class="whitespace-nowrap rounded-full bg-green-600 border border-green-600 px-4 py-2 text-xs tracking-wide text-white transition hover:opacity-75 text-center focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-500 active:opacity-100 active:outline-offset-0 disabled:opacity-75 disabled:cursor-not-allowed">
                                        آدرس جدید
                                    </button>
                                </div>
                            </div>
                        @endif
                        @forelse($add_address as $address)
                            <div class="relative flex w-full gap-2 text-neutral-600 dark:text-neutral-300">
                                <input type="text" wire:model="address_label"
                                    class="w-full rounded-sm border border-neutral-300 bg-neutral-50 py-2 pl-10 pr-2 text-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black disabled:cursor-not-allowed disabled:opacity-75 dark:border-neutral-700 dark:bg-neutral-900/50 dark:focus-visible:outline-white"
                                    name="search" placeholder="آدرس جدید را وارد کنید!" aria-label="search" />
                            </div>
                        @empty
                        @endforelse
                    </div>
                    <!-- Primary spinner -->
                    <div wire:loading wire:target="findUser" class="flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true"
                            class="size-5 fill-primary motion-safe:animate-spin dark:fill-primary-dark">
                            <path d="M12,1A11,11,0,1,0,23,12,11,11,0,0,0,12,1Zm0,19a8,8,0,1,1,8-8A8,8,0,0,1,12,20Z"
                                opacity=".25" />
                            <path
                                d="M10.14,1.16a11,11,0,0,0-9,8.92A1.59,1.59,0,0,0,2.46,12,1.52,1.52,0,0,0,4.11,10.7a8,8,0,0,1,6.66-6.61A1.42,1.42,0,0,0,12,2.69h0A1.57,1.57,0,0,0,10.14,1.16Z" />
                        </svg>
                    </div>
                </div>
                <div>

                </div>
                    </div>
                </details>

                <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:flex-wrap sm:items-center">
                    @if ($invoice)
                        <button type="button" wire:click="cancelEditingInvoice"
                            class="w-full rounded-xl bg-red-700 px-5 py-3 text-center text-sm font-medium text-white transition hover:bg-red-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600 sm:w-auto">
                            لغو ویرایش فاکتور
                        </button>
                    @endif
                    <button type="button" wire:click="saveInvoice(tempBasket)"
                        class="w-full rounded-xl bg-emerald-700 px-5 py-3 text-center text-sm font-semibold text-white transition hover:bg-emerald-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600 sm:order-1 sm:w-auto">
                        @if ($invoice)
                            ویرایش فاکتور #{{ $invoice->id }}
                        @else
                            ثبت فاکتور جدید
                        @endif
                    </button>
                    <label class="flex min-h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-xl border border-emerald-200 px-3 py-2 text-sm font-semibold text-emerald-800 dark:border-emerald-900 dark:text-emerald-300 sm:w-auto">
                        <input wire:model="snap" id="snap" type="checkbox" value=""
                            name="bordered-checkbox"
                            class="size-5 rounded border-zinc-300 text-emerald-700 focus:ring-emerald-600">
                        اسنپ‌فود
                    </label>
                </div>
            </form>

            <form class="order-1 min-w-0 rounded-2xl border border-zinc-200 p-3 sm:p-4 dark:border-zinc-700 xl:col-span-3 xl:order-2">
                <div class="mb-3">
                    <h2 class="font-bold text-zinc-900 dark:text-white">انتخاب محصولات</h2>
                </div>
                <div x-data="{ selectedTab: '{{ $categories->first()?->id ?? '' }}' }" class="w-full min-w-0">
                    <div x-on:keydown.right.prevent="$focus.wrap().next()"
                        x-on:keydown.left.prevent="$focus.wrap().previous()"
                        class="flex gap-1 overflow-x-auto border-b border-zinc-200 dark:border-zinc-700"
                        role="tablist" aria-label="tab options">
                        @forelse($categories as $category)
                            <button x-on:click="selectedTab = '{{ $category->id }}'"
                                x-bind:aria-selected="selectedTab === '{{ $category->id }}'"
                                x-bind:tabindex="selectedTab === '{{ $category->id }}' ? '0' : '-1'"
                                x-bind:class="selectedTab === '{{ $category->id }}' ?
                                    'border-emerald-700 text-emerald-800 dark:border-emerald-400 dark:text-emerald-300' :
                                    'border-transparent text-zinc-600 hover:text-zinc-900 dark:text-zinc-300 dark:hover:text-white'"
                                class="min-h-11 shrink-0 whitespace-nowrap border-b-2 px-3 py-2 text-sm font-medium transition" type="button" role="tab"
                                aria-controls="tabpanel-{{ $category->id }}">{{ $category->name }}</button>
                        @empty
                            <p class="py-4 text-sm text-zinc-500">دسته‌بندی محصولی ثبت نشده است.</p>
                        @endforelse
                    </div>
                    <div class="py-3 text-zinc-600 dark:text-zinc-300">
                        @forelse($categories as $category)
                            <div x-cloak x-show="selectedTab === '{{ $category->id }}'"
                                class="grid min-w-0 grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-3" id="tabpanel-{{ $category->id }}" role="tabpanel"
                                aria-label="groups">
                                @foreach ($category->products as $product)
                                    <div class="flex min-w-0 flex-col justify-between rounded-xl border border-zinc-200 bg-white p-2 transition hover:border-emerald-300 hover:shadow-sm dark:border-zinc-700 dark:bg-zinc-900 dark:hover:border-emerald-800">
                                        <div class="mb-2 flex min-w-0 items-start justify-between gap-2">
                                            <div class="min-w-0">
                                                <h3 class="truncate text-sm font-semibold text-zinc-900 dark:text-white">{{ $product->name }}</h3>
                                                <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">{{ number_format($product->price) }} تومان</p>
                                            </div>
                                            <span x-show="tempBasket['{{ $product->id }}']" x-cloak
                                                class="inline-flex size-7 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-xs font-bold text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300"
                                                x-text="tempBasket['{{ $product->id }}']"></span>
                                        </div>
                                        <button type="button" @click="addToBasket('{{ $product->id }}')"
                                            aria-label="افزودن {{ $product->name }} به سفارش"
                                            class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg bg-emerald-50 px-3 py-2 text-sm font-semibold text-emerald-800 transition hover:bg-emerald-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600 dark:bg-emerald-950/50 dark:text-emerald-300 dark:hover:bg-emerald-950">
                                            <span aria-hidden="true" class="text-lg leading-none">+</span>
                                            افزودن
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        @empty
                        @endforelse
                    </div>
                </div>
            </form>
        </div>
    </section>

    <div x-cloak x-show="Object.keys(tempBasket).length > 0" x-transition.opacity
        class="fixed inset-x-0 bottom-0 z-30 border-t border-zinc-200 bg-white/95 px-3 pt-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] shadow-[0_-8px_24px_rgba(0,0,0,0.08)] backdrop-blur md:hidden dark:border-zinc-700 dark:bg-zinc-900/95">
        <div class="mx-auto flex max-w-lg items-center justify-between gap-3">
            <div class="min-w-0" aria-live="polite">
                <p class="text-xs text-zinc-500 dark:text-zinc-400"
                    x-text="Object.values(tempBasket).reduce((total, count) => total + count, 0) + ' قلم در سبد'"></p>
                <p class="mt-0.5 truncate text-sm font-bold tabular-nums text-zinc-900 dark:text-white">
                    <span x-text="getSumTempBasket().toLocaleString()"></span>
                    <span class="text-xs font-normal text-zinc-500 dark:text-zinc-400">تومان</span>
                </p>
            </div>
            <button type="button" @click="document.getElementById('order-basket').scrollIntoView({ behavior: 'smooth', block: 'center' })"
                class="min-h-11 shrink-0 rounded-xl bg-emerald-700 px-5 text-sm font-semibold text-white transition hover:bg-emerald-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">
                ادامه سفارش
            </button>
        </div>
    </div>

    <section class="min-w-0 rounded-2xl border border-zinc-200 bg-white p-3 shadow-sm sm:p-4 dark:border-zinc-700 dark:bg-zinc-900">

        <div class="mb-3 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-xl font-bold text-zinc-900 dark:text-white">سفارش‌های اخیر</h2>
            </div>
            <div class="relative w-full sm:max-w-xs">
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-neutral-400">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.603 10.601z" />
                    </svg>
                </div>
                <input type="text" wire:model.live.debounce.300ms="search"
                    placeholder="جستجوی شماره فاکتور، نام یا تلفن..."
                    class="w-full rounded-xl border border-neutral-300 bg-white py-2 pr-10 pl-8 text-sm text-neutral-900 placeholder-neutral-400 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500" />
                @if ($search)
                    <button type="button" wire:click="$set('search', '')"
                        class="absolute inset-y-0 left-0 flex items-center pl-3 text-neutral-400 hover:text-neutral-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                @endif
            </div>

        </div>

        <div class="grid gap-2 md:hidden">
            @forelse ($invoices as $invoice)
                @php
                    $customerName = $invoice->user?->name ?? ($invoice->snap_user_credentials['username'] ?? 'مشتری');
                    $customerMobile = $invoice->user?->mobile ?? ($invoice->snap_user_credentials['mobile'] ?? '');
                @endphp
                <article wire:key="mobile-invoice-{{ $invoice->id }}" class="rounded-xl border border-zinc-200 p-3 dark:border-zinc-700">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="font-bold text-zinc-900 dark:text-white">فاکتور #{{ $invoice->id }}</h3>
                            <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">{{ $invoice->getCreatedAtDate() }}</p>
                        </div>
                        @if ($invoice->is_snap)
                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300">اسنپ‌فود</span>
                        @elseif($invoice->paid_amount == 0)
                            <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-800 dark:bg-amber-950/50 dark:text-amber-300">پرداخت‌نشده</span>
                        @elseif($invoice->total_price > $invoice->paid_amount)
                            <span class="rounded-full bg-orange-50 px-3 py-1 text-xs font-semibold text-orange-800 dark:bg-orange-950/50 dark:text-orange-300">پرداخت ناقص</span>
                        @else
                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300">تسویه‌شده</span>
                        @endif
                    </div>
                    <div class="mt-3 grid grid-cols-2 gap-2 text-sm">
                        <div class="min-w-0">
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">مشتری</p>
                            <p class="mt-1 truncate font-medium text-zinc-800 dark:text-zinc-100">{{ $customerName }}</p>
                        </div>
                        <div class="min-w-0 text-left" dir="ltr">
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">تلفن</p>
                            <p class="mt-1 truncate font-medium text-zinc-800 dark:text-zinc-100">{{ $customerMobile ?: '—' }}</p>
                        </div>
                    </div>
                    <div class="mt-3 flex items-center justify-between border-t border-zinc-100 pt-2 dark:border-zinc-800">
                        <span class="text-sm text-zinc-500 dark:text-zinc-400">مبلغ کل</span>
                        <span class="font-bold tabular-nums text-zinc-900 dark:text-white">{{ number_format($invoice->total_price) }} <span class="text-xs font-normal text-zinc-500">تومان</span></span>
                    </div>
                    <div class="mt-3 flex flex-wrap items-center gap-1.5">
                        <a href="{{ route('invoice.view', ['invoiceId' => $invoice->id, 'secretKey' => $invoice->url_secret]) }}"
                            class="inline-flex min-h-10 items-center justify-center rounded-lg border border-zinc-200 px-3 text-xs font-medium text-zinc-700 hover:bg-zinc-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">فاکتور</a>
                        <button type="button" wire:click="printInvoice({{ $invoice->id }})"
                            class="inline-flex min-h-10 items-center justify-center rounded-lg border border-zinc-200 px-3 text-xs font-medium text-zinc-700 hover:bg-zinc-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">چاپ</button>
                        <button type="button" wire:click="showPreview({{ $invoice->id }})"
                            class="inline-flex min-h-10 items-center justify-center rounded-lg border border-zinc-200 px-3 text-xs font-medium text-zinc-700 hover:bg-zinc-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">جزئیات</button>
                        @if ($invoice->created_at->isToday() || Auth::user()->hasRole('admin'))
                            <button type="button" wire:click="editInvoice({{ $invoice->id }})"
                                class="inline-flex min-h-10 items-center justify-center rounded-lg border border-amber-200 px-3 text-xs font-medium text-amber-800 hover:bg-amber-50 dark:border-amber-900 dark:text-amber-300">ویرایش</button>
                        @endif
                        @if (!$invoice->is_snap)
                            <button type="button" wire:click="showPayment({{ $invoice->id }})"
                                class="inline-flex min-h-10 items-center justify-center rounded-lg bg-emerald-700 px-3 text-xs font-semibold text-white transition hover:bg-emerald-800">
                                @if ($invoice->paid_amount == 0)
                                    ثبت پرداخت
                                @elseif($invoice->total_price > $invoice->paid_amount)
                                    تکمیل پرداخت
                                @else
                                    پرداخت‌ها
                                @endif
                            </button>
                        @endif
                    </div>
                </article>
            @empty
                <div class="rounded-xl border border-dashed border-zinc-300 px-3 py-6 text-center text-sm text-zinc-500 dark:border-zinc-700 dark:text-zinc-400">
                    هیچ فاکتوری با این مشخصات پیدا نشد.
                </div>
            @endforelse
        </div>

        <div class="hidden overflow-x-auto md:block">
            <table class="w-full text-right text-sm text-neutral-600">
                <thead class="border-b border-neutral-300 bg-neutral-50 text-sm text-neutral-900">
                    <tr>
                        <th scope="col" class="p-3">شماره فاکتور</th>
                        <th scope="col" class="p-3">نام مشتری</th>
                        <th scope="col" class="p-3">شماره تلفن</th>
                        <th scope="col" class="p-3">تاریخ ثبت</th>
                        <th scope="col" class="p-3">مبلغ کل</th>
                        <th scope="col" class="p-3">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-300 dark:divide-neutral-700">
                    @forelse ($invoices as $invoice)
                        <tr wire:key="invoice-{{ $invoice->id }}" class="hover:bg-neutral-50 transition-colors">
                            <td class="p-3">{{ $invoice->id }}</td>
                            <td class="p-3">
                                {{ $invoice->user?->name ?? ($invoice->snap_user_credentials['username'] ?? '') }}
                            </td>
                            <td class="p-3 text-right">
                                {{ $invoice->user?->mobile ?? ($invoice->snap_user_credentials['mobile'] ?? '') }}
                            </td>
                            <td class="p-3">{{ $invoice->getCreatedAtDate() }}</td>
                            <td class="p-3 font-bold text-black">
                                {{ number_format($invoice->total_price) }} تومان
                            </td>
                            <td class="p-3">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('invoice.view', ['invoiceId' => $invoice->id, 'secretKey' => $invoice->url_secret]) }}"
                                        class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-neutral-200 bg-white text-blue-600 shadow-sm transition hover:border-blue-300 hover:bg-blue-50"
                                        aria-label="فاکتور">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5">
                                            <path fill="currentColor"
                                                d="M21 8V7l-3-3H6L3 7v11a1 1 0 0 0 1 1h16a1 1 0 0 0 1-1V8zm-2 0H5l1-3h12l1 3zM9 13h6v2H9v-2zm0-4h6v2H9V9z" />
                                        </svg>
                                        <span class="sr-only">فاکتور</span>
                                    </a>

                                    <button type="button" wire:click="printInvoice({{ $invoice->id }})"
                                        class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-neutral-200 bg-white text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50"
                                        aria-label="پرینت فیش">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5">
                                            <path fill="currentColor"
                                                d="M19 8h-1V3H6v5H5c-1.1 0-2 .9-2 2v7h4v4h10v-4h4v-7c0-1.1-.9-2-2-2zm-9-4h6v4H10V4zm9 15h-3v3H8v-3H5v-5h14v5zm-5-8H8V9h6v2z" />
                                        </svg>
                                        <span class="sr-only">پرینت فیش</span>
                                    </button>

                                    <button type="button" wire:click="showPreview({{ $invoice->id }})"
                                        class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-neutral-200 bg-white text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50"
                                        aria-label="مشاهده فاکتور">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5">
                                            <path fill="currentColor"
                                                d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm1-13h-2v6h2V7zm0 8h-2v2h2v-2z" />
                                        </svg>
                                        <span class="sr-only">مشاهده فاکتور</span>
                                    </button>

                                    @if ($invoice->created_at->isToday() || Auth::user()->hasRole('admin'))
                                        <button type="button" wire:click="editInvoice({{ $invoice->id }})"
                                            class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-yellow-300 bg-yellow-50 text-yellow-700 shadow-sm transition hover:border-yellow-400 hover:bg-yellow-100"
                                            aria-label="ویرایش">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                class="h-5 w-5">
                                                <path fill="currentColor"
                                                    d="M3 17.25V21h3.75l10.98-10.98l-3.75-3.75L3 17.25m16.71-11.04c.39-.39.39-1.02 0-1.41l-2.5-2.5a.9959.9959 0 0 0-1.41 0l-1.83 1.83l3.75 3.75l1.99-1.67z" />
                                            </svg>
                                            <span class="sr-only">ویرایش</span>
                                        </button>
                                    @endif

                                    @if ($invoice->is_snap)
                                        <span
                                            class="inline-flex items-center gap-2 rounded-full bg-emerald-100 px-3 py-2 text-sm font-semibold text-emerald-800">
                                            <span
                                                class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-600 text-white">!</span>
                                            اسنپ
                                        </span>
                                    @else
                                        @if ($invoice->paid_amount == 0)
                                            <button type="button" wire:click="showPayment({{ $invoice->id }})"
                                                class="whitespace-nowrap rounded-2xl bg-green-600 px-4 py-2 text-sm font-medium tracking-wide text-white transition hover:opacity-75 text-center focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-500 active:opacity-100 active:outline-offset-0 disabled:opacity-75 disabled:cursor-not-allowed dark:bg-green-500 dark:border-green-500 dark:text-white dark:focus-visible:outline-green-500 flex items-center gap-2">
                                                پرداخت
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    class="size-4">
                                                    <path fill="currentColor"
                                                        d="M19 14V6c0-1.1-.9-2-2-2H3c-1.1 0-2 .9-2 2v8c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2m-2 0H3V6h14zm-7-7c-1.66 0-3 1.34-3 3s1.34 3 3 3s3-1.34 3-3s-1.34-3-3-3m13 0v11c0 1.1-.9 2-2 2H4v-2h17V7z" />
                                                </svg>
                                            </button>
                                        @elseif($invoice->total_price > $invoice->paid_amount)
                                            <button type="button" wire:click="showPayment({{ $invoice->id }})"
                                                class="whitespace-nowrap rounded-2xl bg-orange-600 px-4 py-2 text-sm font-medium tracking-wide text-white transition hover:opacity-75 text-center focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-500 active:opacity-100 active:outline-offset-0 disabled:opacity-75 disabled:cursor-not-allowed dark:bg-orange-500 dark:border-orange-500 dark:text-white dark:focus-visible:outline-orange-500 flex items-center gap-2">
                                                پرداخت ناقص
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    class="size-4">
                                                    <path fill="currentColor"
                                                        d="M12 20a8 8 0 1 0 0-16a8 8 0 0 0 0 16m0 2C6.477 22 2 17.523 2 12S6.477 2 12 2s10 4.477 10 10s-4.477 10-10 10m-1-6h2v2h-2zm0-10h2v8h-2z" />
                                                </svg>
                                            </button>
                                        @else
                                            <button type="button" wire:click="showPayment({{ $invoice->id }})"
                                                class="whitespace-nowrap rounded-2xl bg-green-800 px-4 py-2 text-sm font-medium tracking-wide text-white transition hover:opacity-75 text-center focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-500 active:opacity-100 active:outline-offset-0 disabled:opacity-75 disabled:cursor-not-allowed dark:bg-green-700 dark:border-green-700 dark:text-white dark:focus-visible:outline-green-500 flex items-center gap-2">
                                                پرداخت شده
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    class="size-4">
                                                    <path fill="currentColor"
                                                        d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10s10-4.5 10-10S17.5 2 12 2m0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8s8 3.59 8 8s-3.59 8-8 8m4.59-12.42L10 14.17l-2.59-2.58L6 13l4 4l8-8z" />
                                                </svg>
                                            </button>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-neutral-400">
                                هیچ فاکتوری با این مشخصات پیدا نشد.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-5 flex justify-center">
            {{ $invoices->links() }}
        </div>
    </section>

    @if ($showModal)
        <div x-data="{
            modalIsOpen: @entangle('showModal'),
            realValue: @entangle('amount'),
            formatted: '',
        
            init() {
                this.formatted = this.realValue;
        
                this.$watch('realValue', value => {
                    this.formatted = value;
                });
            },
        
            formatNumber(value) {
                let raw = value.replace(/,/g, '');
                if (isNaN(raw)) return '';
        
                this.formatted = this.realValue;
        
                this.$watch('realValue', value => {
                    this.formatted = Number(value).toLocaleString();
                });
        
                this.realValue = raw;
                this.formatted = Number(raw).toLocaleString();
                $wire.amount = raw;
            }
        }">
            <div x-cloak x-show="modalIsOpen" x-transition.opacity.duration.200ms x-trap.inert.noscroll="modalIsOpen"
                x-on:keydown.esc.window="modalIsOpen = false" x-on:click.self="modalIsOpen = false"
                class="fixed inset-0 z-30 flex items-end justify-center overflow-y-auto bg-black/30 p-3 backdrop-blur-sm sm:items-center sm:p-6"
                role="dialog" aria-modal="true" aria-labelledby="defaultModalTitle">
                <!-- Modal Dialog -->
                <div class="my-auto max-h-[92dvh] w-full max-w-3xl overflow-y-auto rounded-2xl bg-white p-3 shadow-2xl sm:p-6 dark:bg-zinc-900">
                    <div class="sticky top-0 z-10 -mx-3 -mt-3 flex items-center gap-3 border-b border-zinc-200 bg-white px-3 pb-4 pt-3 dark:border-zinc-700 dark:bg-zinc-900 sm:-mx-6 sm:-mt-6 sm:px-6 sm:pt-6">
                        <div class="min-w-0 flex-1">
                            <h3 id="defaultModalTitle" class="text-lg font-bold text-zinc-900 dark:text-white">مدیریت پرداخت</h3>
                            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">ثبت دریافتی‌ها و بررسی مانده فاکتور</p>
                        </div>
                        <button type="button" wire:click="addPayment"
                            class="min-h-10 shrink-0 rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-800 {{ $invoice_price <= 0 ? 'hidden' : '' }}">
                            افزودن پرداخت
                        </button>
                        <button type="button" x-on:click="modalIsOpen = false"
                            class="inline-flex size-10 shrink-0 items-center justify-center rounded-lg border border-zinc-200 text-zinc-500 transition hover:bg-zinc-50 dark:border-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-800"
                            aria-label="بستن پنجره">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
                            </svg>
                        </button>
                    </div>
                    <div class="space-y-4 py-4">
                        @foreach ($payments as $payment)
                            <div class="rounded-xl border border-zinc-200 p-4 dark:border-zinc-700">
                                <h4 class="mb-4 font-semibold text-zinc-900 dark:text-white">ثبت دریافتی</h4>
                                <div class="grid gap-3 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <label for="payment-account-{{ $loop->index }}" class="mb-1.5 block text-sm font-medium text-zinc-700 dark:text-zinc-200">حساب دریافت</label>
                                        <select id="payment-account-{{ $loop->index }}" wire:model.defer="account"
                                            class="w-full rounded-lg border border-zinc-300 bg-white p-3 text-sm text-zinc-900 focus:border-emerald-600 focus:outline-none focus:ring-1 focus:ring-emerald-600 dark:border-zinc-600 dark:bg-zinc-800 dark:text-white">
                                            @foreach (\App\Models\Account::all() as $account)
                                                <option value="{{ $account->id }}">{{ $account->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label for="payment-date-{{ $loop->index }}" class="mb-1.5 block text-sm font-medium text-zinc-700 dark:text-zinc-200">تاریخ</label>
                                        <input id="payment-date-{{ $loop->index }}" type="text" data-jdp
                                            class="w-full rounded-lg border border-zinc-300 bg-white p-3 text-sm dark:border-zinc-600 dark:bg-zinc-800 dark:text-white"
                                            placeholder="تاریخ شمسی" wire:model="j_date" />
                                    </div>
                                    <div>
                                        <label for="payment-amount-{{ $loop->index }}" class="mb-1.5 block text-sm font-medium text-zinc-700 dark:text-zinc-200">مبلغ به تومان</label>
                                        <input id="payment-amount-{{ $loop->index }}" type="text" x-model="formatted"
                                            @input="formatNumber($event.target.value)"
                                            class="w-full rounded-lg border border-zinc-300 bg-white p-3 text-sm text-zinc-900 focus:border-emerald-600 focus:outline-none focus:ring-1 focus:ring-emerald-600 dark:border-zinc-600 dark:bg-zinc-800 dark:text-white"
                                            placeholder="مبلغ به تومان" />
                                        <input type="hidden" x-model="realValue" />
                                        <p x-text="num2persian(formatted) + ' تومان'" class="mt-1 text-xs text-zinc-500 dark:text-zinc-400"></p>
                                    </div>
                                </div>
                                <button type="button" wire:click="savePayment"
                                    class="mt-4 min-h-11 w-full rounded-lg bg-emerald-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-800 sm:w-auto">
                                    ثبت پرداخت
                                </button>
                            </div>
                        @endforeach

                        @if (session()->has('error'))
                            <div class="rounded-lg bg-red-50 p-3 text-sm text-red-800 dark:bg-red-950/40 dark:text-red-300">{{ session('error') }}</div>
                        @endif
                        @error('account')
                            <div class="rounded-lg bg-red-50 p-3 text-sm text-red-800 dark:bg-red-950/40 dark:text-red-300">{{ $message }}</div>
                        @enderror
                        @error('j_date')
                            <div class="rounded-lg bg-red-50 p-3 text-sm text-red-800 dark:bg-red-950/40 dark:text-red-300">{{ $message }}</div>
                        @enderror
                        @error('amount')
                            <div class="rounded-lg bg-red-50 p-3 text-sm text-red-800 dark:bg-red-950/40 dark:text-red-300">{{ $message }}</div>
                        @enderror

                        @if ($transactions->isNotEmpty())
                            <div class="rounded-xl border border-zinc-200 p-4 dark:border-zinc-700">
                                <h4 class="mb-3 font-semibold text-zinc-900 dark:text-white">تراکنش‌های ثبت‌شده</h4>
                                <div class="space-y-2">
                                    @foreach ($transactions as $transaction)
                                        <div class="flex flex-wrap items-center justify-between gap-2 rounded-lg bg-zinc-50 p-3 text-sm dark:bg-zinc-800/70">
                                            <div>
                                                <p class="font-medium text-zinc-800 dark:text-zinc-100">{{ $transaction->account->name }}</p>
                                                <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">{{ \App\Common\Jalalian::fromDateTime($transaction->transaction_date)->format('%d %B %Y') }}</p>
                                            </div>
                                            <p class="font-semibold tabular-nums text-zinc-900 dark:text-white">{{ number_format($transaction->amount) }} تومان</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="grid gap-3 sm:grid-cols-2">
                            <div class="flex items-center justify-between rounded-xl bg-emerald-50 p-4 text-sm dark:bg-emerald-950/40">
                                <span class="font-medium text-emerald-900 dark:text-emerald-200">جمع پرداختی</span>
                                <span class="font-bold tabular-nums text-emerald-900 dark:text-emerald-100">{{ number_format($paid_amount) }} تومان</span>
                            </div>
                            <div class="flex items-center justify-between rounded-xl bg-amber-50 p-4 text-sm dark:bg-amber-950/40">
                                <span class="font-medium text-amber-900 dark:text-amber-200">مبلغ مانده</span>
                                <span class="font-bold tabular-nums text-amber-900 dark:text-amber-100">{{ number_format($invoice_price) }} تومان</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if ($showPreviewModal)
        <div x-data="{ modalIsOpen: @entangle('showPreviewModal') }">
            <div x-cloak x-show="modalIsOpen" x-transition.opacity.duration.200ms x-trap.inert.noscroll="modalIsOpen"
                x-on:keydown.esc.window="$wire.call('closePreview')" x-on:click.self="$wire.call('closePreview')"
                class="fixed inset-0 z-40 flex items-end justify-center overflow-y-auto bg-black/30 p-3 backdrop-blur-sm sm:items-center sm:p-6"
                role="dialog" aria-modal="true" aria-labelledby="previewModalTitle">
                <div class="my-auto max-h-[92dvh] w-full max-w-3xl overflow-y-auto rounded-2xl bg-white shadow-xl">
                    <div class="sticky top-0 z-10 flex items-center justify-between border-b bg-white px-4 py-4 sm:px-6 dark:bg-zinc-900">
                        <div>
                            <h3 id="previewModalTitle" class="text-lg font-bold text-slate-900">پیش‌نمایش سفارش
                                #{{ $previewInvoice?->id ?? '' }}</h3>
                            <p class="text-sm text-slate-500">جزئیات سفارش و هزینه‌ها</p>
                        </div>
                        <button type="button" wire:click="closePreview"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-slate-50 text-slate-700 transition hover:bg-slate-100">
                            <span class="sr-only">بستن</span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5">
                                <path fill="currentColor"
                                    d="M18.3 5.71a1 1 0 0 0-1.41 0L12 10.59 7.11 5.7A1 1 0 1 0 5.7 7.11L10.59 12l-4.9 4.89a1 1 0 1 0 1.41 1.41L12 13.41l4.89 4.9a1 1 0 0 0 1.41-1.41L13.41 12l4.9-4.89a1 1 0 0 0 0-1.4z" />
                            </svg>
                        </button>
                    </div>
                    <div class="space-y-6 px-6 py-5">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                <h4 class="text-sm font-semibold text-slate-700">نام مشتری</h4>
                                <p class="mt-2 text-sm text-slate-900">
                                    {{ $previewInvoice?->user?->name ?? $previewInvoice?->snap_user_credentials['username'] }}
                                </p>
                            </div>
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                <h4 class="text-sm font-semibold text-slate-700">موبایل</h4>
                                <p class="mt-2 text-sm text-slate-900">
                                    {{ $previewInvoice?->user?->mobile ?? $previewInvoice?->snap_user_credentials['mobile'] }}
                                </p>
                            </div>
                            <div class="sm:col-span-2 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                <h4 class="text-sm font-semibold text-slate-700">آدرس</h4>
                                <p class="mt-2 text-sm text-slate-900">
                                    {{ $previewInvoice?->address?->address ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="rounded-3xl border border-slate-200 p-4">
                            <div class="mb-4 flex items-center justify-between text-sm font-semibold text-slate-700">
                                <span>اقلام خرید</span>
                                <span
                                    class="text-slate-500">{{ number_format($previewInvoice?->products->sum(fn($item) => $item->pivot?->quantity * $item->pivot?->unit_price)) }}
                                    تومان</span>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-right text-sm text-slate-600">
                                    <thead class="border-b border-slate-200 text-slate-900">
                                        <tr>
                                            <th class="py-3 pr-3 text-start">نام کالا</th>
                                            <th class="py-3 px-3">تعداد</th>
                                            <th class="py-3 px-3 text-start">جمع</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-200">
                                        @foreach ($previewInvoice?->products ?? [] as $product)
                                            <tr>
                                                <td class="py-3 pr-3 text-start text-sm text-slate-900">
                                                    {{ $product->name }}</td>
                                                <td class="py-3 px-3 text-sm">{{ $product->pivot?->quantity ?? 0 }}
                                                </td>
                                                <td class="py-3 px-3 text-sm text-slate-900">
                                                    {{ number_format(($product->pivot?->quantity ?? 0) * ($product->pivot?->unit_price ?? 0)) }}
                                                    تومان</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                <div class="flex items-center justify-between text-sm text-slate-700">
                                    <span>هزینه بسته‌بندی</span>
                                    <span
                                        class="font-semibold text-slate-900">{{ number_format($previewInvoice?->packaging_price ?? 0) }}
                                        تومان</span>
                                </div>
                            </div>
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                <div class="flex items-center justify-between text-sm text-slate-700">
                                    <span>هزینه ارسال</span>
                                    <span
                                        class="font-semibold text-slate-900">{{ number_format($previewInvoice?->courier_price ?? 0) }}
                                        تومان</span>
                                </div>
                            </div>
                            <div class="sm:col-span-2 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                <div class="flex items-center justify-between text-sm text-slate-700">
                                    <span>تخفیف</span>
                                    <span
                                        class="font-semibold text-slate-900">-{{ number_format($previewInvoice?->discount_price ?? 0) }}
                                        تومان</span>
                                </div>
                            </div>
                        </div>
                        <div class="rounded-3xl border border-slate-200 bg-slate-100 p-4">
                            <div class="flex items-center justify-between text-base font-semibold text-slate-900">
                                <span>جمع نهایی</span>
                                <span>{{ number_format(optional($previewInvoice)->total_price ?? 0) }} تومان</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 border-t px-6 py-4">
                        <button type="button" wire:click="closePreview"
                            class="rounded-2xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">
                            بستن
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{--   page loading when opens user's profile   --}}
    <div wire:loading wire:target="updateUserModal" x-data="{ modalIsOpen: @entangle('userModal') }">
        <div x-transition.opacity.duration.200ms x-trap.inert.noscroll="modalIsOpen"
            x-on:keydown.esc.window="modalIsOpen = false" x-on:click.self="modalIsOpen = false"
            class="fixed inset-0 z-30 flex items-end justify-center bg-black/20 p-4 pb-8 backdrop-blur-md sm:items-center lg:p-8 rounded-lg"
            role="dialog" aria-modal="true" aria-labelledby="defaultModalTitle">
            <!-- Modal Dialog -->
            <div x-show="modalIsOpen"
                x-transition:enter="transition ease-out duration-200 delay-100 motion-reduce:transition-opacity"
                x-transition:enter-start="opacity-0 scale-50" x-transition:enter-end="opacity-100 scale-100"
                class="flex justify-center items-center w-5xl flex-col gap-4 overflow-hidden rounded-2xl border text-neutral-600">
                <!-- Dialog Body -->
                <div class="px-4 py-8 overflow-y-auto">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true"
                        class="size-16 fill-on-surface motion-safe:animate-spin dark:fill-on-surface-dark">
                        <path d="M12,1A11,11,0,1,0,23,12,11,11,0,0,0,12,1Zm0,19a8,8,0,1,1,8-8A8,8,0,0,1,12,20Z"
                            opacity=".25" />
                        <path
                            d="M10.14,1.16a11,11,0,0,0-9,8.92A1.59,1.59,0,0,0,2.46,12,1.52,1.52,0,0,0,4.11,10.7a8,8,0,0,1,6.66-6.61A1.42,1.42,0,0,0,12,2.69h0A1.57,1.57,0,0,0,10.14,1.16Z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <iframe id="print-iframe" style="display: none;"></iframe>

    <div id="to-print" style="display: none;">

        <style>
            @font-face {
                font-family: "Peyda";
                /*a name to be used later*/
                src: url("/assets/fonts/woff/PeydaWebFaNum-Regular.woff");
                /*URL to font*/
            }

            @font-face {
                font-family: "PeydaBold";
                /*a name to be used later*/
                src: url("/assets/fonts/woff/PeydaWebFaNum-Bold.woff");
                /*URL to font*/
            }

            #to-print {
                width: 260px;
                /* Perfect for 58mm printer */
                font-family: sans-serif;
                direction: rtl;
                padding: 12px;
                background: #fff;
            }

            /* Header layout */
            .header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 12px;
            }

            .header-left {
                font-size: 12px;
                line-height: 1.5;
                text-align: center;
            }

            .header-right img {
                width: 70px;
            }

            .section-title {
                font-weight: bold;
                margin: 14px 0 6px 0;
                border-bottom: 1px dashed #000;
                padding-bottom: 4px;
                font-size: 14px;
            }

            .info {
                font-size: 13px;
                line-height: 1.7;
            }

            .print-table table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 6px;
                font-size: 13px;
            }

            .print-table table th {
                text-align: right;
                border-bottom: 1px dashed #aaa;
                padding: 6px 0;
            }

            .print-table table td {
                padding: 6px 0;
            }

            .print-table table td:nth-child(3) {
                text-align: left;
                font-weight: bold;
            }

            .print-table table td:last-child {
                text-align: left;
                font-weight: bold;
            }

            .total-box {
                margin-top: 12px;
                padding-top: 10px;
                border-top: 2px dashed #000;
                display: flex;
                justify-content: space-between;
                font-size: 15px;
                font-weight: bold;
            }

            .footer {
                text-align: center;
                margin-top: 16px;
                font-size: 12px;
                color: #555;
            }
        </style>

        <!-- HEADER -->
        <div class="header">

            <!-- LEFT: Date + Order ID -->
            <div class="header-left">
                <div>شماره سفارش<br><strong id="print-order-id"></strong><br>
                    <span id="print-order-date"></span>
                </div>
            </div>

            <!-- RIGHT: LOGO -->
            <div class="header-right">
                <img src="{{ url('/assets/logo/main.png') }}">
            </div>

        </div>

        <!-- ORDER DETAILS -->
        <div class="section-title">مشخصات مشتری</div>
        <div class="info">
            نام مشتری: <strong id="customer-name"></strong><br>
            موبایل: <strong id="customer-mobile"></strong><br>
            <small id="customer-address"></small>
        </div>

        <!-- ITEMS -->
        <div class="section-title">اقلام خرید</div>
        <div class="print-table">
            <table>
                <thead>
                    <tr>
                        <th>نام کالا</th>
                        <th>تعداد</th>
                        <th style="text-align: left;">قیمت (تومان)</th>
                    </tr>
                </thead>
                <tbody id="items-table">
                </tbody>
            </table>
        </div>

        <!-- DISCOUNT -->
        <div id="discount-box" class="total-box">
            <span>تخفیف:</span>
            <span id="discount-price">0</span>
        </div>

        <!-- DELIVERY -->
        <div id="delivery-box" class="total-box">
            <span>هزینه ارسال:</span>
            <span id="delivery-price">0</span>
        </div>

        <div id="packaging-box" class="total-box">
            <span>هزینه بسته بندی:</span>
            <span id="packaging-price">0</span>
        </div>

        <div id="tax-box" class="total-box">
            <span>مالیات بر ارزش افزوده:</span>
            <span id="tax-price">0</span>
        </div>

        <!-- FINAL TOTAL -->
        <div class="total-box" style="border-top: 2px solid #000; margin-top: 6px;">
            <span>جمع نهایی:</span>
            <span id="final-total">0</span>
        </div>

        <div class="footer">سپاس از خرید شما<br>منو دیجیتال: sirmouk.ir</div>

    </div>


    <!-- SnapFood Modal -->
    <div x-cloak x-data="{ isOpen: @entangle('showSnapModal') }" x-show="isOpen" x-transition.opacity.duration.200ms
        x-trap.inert.noscroll="isOpen" x-on:keydown.esc.window="$wire.call('closeSnapModal')"
        x-on:click.self="$wire.call('closeSnapModal')"
        class="fixed inset-0 z-30 flex items-end justify-center overflow-y-auto bg-black/30 p-3 backdrop-blur-sm sm:items-center sm:p-6">
        <div class="my-auto max-h-[92dvh] w-full max-w-md overflow-y-auto rounded-2xl bg-white p-5 shadow-2xl sm:p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-900">وارد کردن از اسنپ‌فود</h2>
                <button type="button" wire:click="closeSnapModal" class="text-gray-500 hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Error Message -->
            @if ($snapModalError)
                <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                    <p class="text-sm text-red-700">{{ $snapModalError }}</p>
                </div>
            @endif

            <!-- URL Input -->
            <div class="mb-4">
                <label for="snap_url" class="block mb-2 text-sm font-medium text-gray-900">
                    لینک سفارش اسنپ‌فود
                </label>
                <input type="text" id="snap_url" wire:model="snapFoodUrl" placeholder="https://snappfood.ir/..."
                    class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" />
                <p class="text-xs text-gray-500 mt-1">از صفحه پیگیری سفارش خود کپی کنید</p>
            </div>

            <!-- Submit Button -->
            <div class="flex gap-2">
                <button type="button" wire:click="importFromSnapFood" wire:loading.attr="disabled"
                    class="flex-1 px-4 py-2 bg-blue-500 text-white text-sm rounded-lg hover:bg-blue-600 transition disabled:bg-gray-400">
                    <span wire:loading.remove>واردکردن</span>
                    <span wire:loading class="flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true"
                            class="w-4 h-4 fill-white motion-safe:animate-spin inline-block mr-1">
                            <path d="M12,1A11,11,0,1,0,23,12,11,11,0,0,0,12,1Zm0,19a8,8,0,1,1,8-8A8,8,0,0,1,12,20Z"
                                opacity=".25" />
                            <path
                                d="M10.14,1.16a11,11,0,0,0-9,8.92A1.59,1.59,0,0,0,2.46,12,1.52,1.52,0,0,0,4.11,10.7a8,8,0,0,1,6.66-6.61A1.42,1.42,0,0,0,12,2.69h0A1.57,1.57,0,0,0,10.14,1.16Z" />
                        </svg>
                        در حال بارگذاری...
                    </span>
                </button>
                <button type="button" wire:click="closeSnapModal"
                    class="px-4 py-2 bg-gray-200 text-gray-900 text-sm rounded-lg hover:bg-gray-300 transition">
                    انصراف
                </button>
            </div>
        </div>
    </div>



</div>
