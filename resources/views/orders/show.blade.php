
@extends('layouts.app')

@section('title', 'تفاصيل الطلب - MARKET')

@section('content')
    <x-navbar />

    <main class="max-w-5xl mx-auto px-4 py-10">

        @php
            $statusLabels = [
                'pending' => 'في انتظار تأكيد البائع',
                'confirmed' => 'تم تأكيد الطلب',
                'processing' => 'قيد التجهيز',
                'shipped' => 'تم شحن الطلب',
                'delivered' => 'تم التسليم',
                'cancelled' => 'تم إلغاء الطلب',
                'vendor_partial' => 'تم إلغاء جزء من الطلب',
            ];

            $paymentLabels = [
                'unpaid' => 'غير مدفوع',
                'paid' => 'مدفوع',
                'refunded' => 'تم استرداد المبلغ',
            ];
        @endphp

        <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
            <div>
                <p class="text-sm font-bold text-gray-500 mb-2">
                    MARKET / طلباتي / تفاصيل الطلب
                </p>

                <h1 class="text-3xl md:text-4xl font-black">
                    تم استلام طلبك!
                </h1>

                <p class="mt-2 text-gray-600 font-medium">
                    شكراً لثقتك بنا. يمكنك متابعة تفاصيل طلبك هنا.
                </p>
            </div>

            <a href="{{ route('home') }}"
               class="border-2 border-black bg-[#E7FF35] px-5 py-3
                      font-black shadow-[4px_4px_0_#111]
                      hover:translate-x-1 hover:translate-y-1
                      hover:shadow-none transition-all">
                متابعة التسوق ←
            </a>
        </div>

        

@if($order->status === 'pending')
    <section class="mb-8 border-2 border-black bg-white
                    shadow-[5px_5px_0_#111] p-6">

        <h2 class="text-xl font-black mb-2">
            هل تريد إلغاء طلبك؟
        </h2>

        <p class="text-gray-600 font-medium mb-5">
            يمكنك إلغاء الطلب قبل تأكيد البائع له.
        </p>

        <form id="cancel-order-form"
              action="{{ route('orders.cancel', $order) }}"
              method="POST">

            @csrf

            <label for="cancel_reason"
                   class="block font-black mb-2">
                سبب الإلغاء
            </label>

            <textarea
                id="cancel_reason"
                name="reason"
                rows="3"
                required
                maxlength="1000"
                placeholder="اكتب سبب إلغاء الطلب..."
                class="w-full border-2 border-black bg-[#F7F4ED]
                       p-3 font-medium outline-none
                       focus:ring-2 focus:ring-[#155EEF]"
            >{{ old('reason') }}</textarea>

            @error('reason')
                <p class="text-red-600 font-bold mt-2">
                    {{ $message }}
                </p>
            @enderror

            <button
                type="button"
                onclick="openCancelModal()"
                class="mt-4 border-2 border-black bg-red-500
                       text-white px-6 py-3 font-black
                       shadow-[4px_4px_0_#111]
                       hover:translate-x-1 hover:translate-y-1
                       hover:shadow-none transition-all">
                إلغاء الطلب
            </button>

            {{-- Confirmation Modal --}}
            <div id="cancel-modal"
                 class="fixed inset-0 z-50 hidden items-center
                        justify-center bg-black/70 p-4">

                <div class="w-full max-w-md border-2 border-black
                            bg-[#F7F4ED] p-7
                            shadow-[8px_8px_0_#111]"
                     role="dialog"
                     aria-modal="true"
                     aria-labelledby="cancel-modal-title">

                    <div class="text-center">

                        <div class="mx-auto mb-5 flex h-20 w-20
                                    items-center justify-center
                                    border-2 border-black
                                    bg-[#E7FF35] text-4xl
                                    shadow-[3px_3px_0_#111]">
                            !
                        </div>

                        <h2 id="cancel-modal-title"
                            class="text-2xl font-black mb-3">
                            تأكيد إلغاء الطلب
                        </h2>

                        <p class="text-gray-700 font-bold leading-7">
                            هل أنت متأكد أنك تريد إلغاء هذا الطلب؟
                            لا يمكن التراجع عن هذا الإجراء.
                        </p>

                    </div>

                    <div class="grid grid-cols-2 gap-3 mt-8">

                        <button
                            type="button"
                            onclick="closeCancelModal()"
                            class="border-2 border-black bg-white
                                   px-4 py-3 font-black
                                   shadow-[3px_3px_0_#111]
                                   hover:bg-[#E6EBF5] transition-colors">
                            تراجع
                        </button>

                        <button
                            type="submit"
                            class="border-2 border-black bg-red-500
                                   text-white px-4 py-3 font-black
                                   shadow-[3px_3px_0_#111]
                                   hover:bg-red-600 transition-colors">
                            نعم، ألغِي الطلب
                        </button>

                    </div>

                </div>
            </div>

        </form>
    </section>

    <script>
        function openCancelModal() {
            const reason = document.getElementById('cancel_reason');

            if (!reason.value.trim()) {
                reason.focus();
                reason.reportValidity();
                return;
            }

            const modal = document.getElementById('cancel-modal');

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeCancelModal() {
            const modal = document.getElementById('cancel-modal');

            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.getElementById('cancel-modal')
            .addEventListener('click', function(event) {
                if (event.target === this) {
                    closeCancelModal();
                }
            });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeCancelModal();
            }
        });
    </script>
@endif



        <section class="border-2 border-black bg-white shadow-[6px_6px_0_#111] p-6 mb-8">
            <div class="flex flex-wrap justify-between gap-4">
                <div>
                    <p class="text-sm font-bold text-gray-500">رقم الطلب</p>
                    <p class="text-xl font-black mt-1">
                        {{ $order->order_number }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-bold text-gray-500">تاريخ الطلب</p>
                    <p class="font-bold mt-1">
                        {{ $order->created_at->format('Y-m-d H:i') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-bold text-gray-500">حالة الطلب</p>
                    <span class="inline-block mt-1 border-2 border-black bg-[#E7FF35] px-3 py-1 font-black">
                        {{ $statusLabels[$order->status] ?? $order->status }}
                    </span>
                </div>
            </div>
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div class="lg:col-span-2 space-y-8">

                <section class="border-2 border-black bg-white shadow-[5px_5px_0_#111] p-6">
                    <h2 class="text-xl font-black mb-6">
                        المنتجات المطلوبة
                    </h2>

                    @foreach($order->vendorOrders as $vendorOrder)
                        <div class="mb-6 last:mb-0">
                            <div class="bg-[#E6EBF5] border-2 border-black p-3 mb-4">
                                <p class="font-black">
                                    طلب المتجر: {{ $vendorOrder->id }}
                                </p>
                                <p class="text-sm font-bold mt-1">
                                    الحالة:
                                    {{ $statusLabels[$vendorOrder->status] ?? $vendorOrder->status }}
                                </p>
                            </div>

                            @foreach($vendorOrder->items as $item)
                                <div class="flex items-center gap-4 border-b-2 border-gray-200 py-4 last:border-0">
                                    <div class="flex-1 min-w-0">
                                        <h3 class="font-black">
                                            {{ $item->product_name }}
                                        </h3>

                                        <p class="text-sm text-gray-600 mt-1">
                                            الكمية: {{ $item->quantity }}
                                        </p>

                                        <p class="font-bold mt-2">
                                            {{ number_format((float) $item->product_price, 2) }}
                                            د.ت
                                        </p>
                                    </div>

                                    <div class="font-black text-lg whitespace-nowrap">
                                        {{ number_format((float) $item->product_price * $item->quantity, 2) }}
                                        د.ت
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </section>

                <section class="border-2 border-black bg-white shadow-[5px_5px_0_#111] p-6">
                    <h2 class="text-xl font-black mb-5">
                        معلومات التوصيل
                    </h2>

                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-500 font-bold">الاسم الكامل</p>
                            <p class="font-black">{{ $order->shipping_name }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 font-bold">رقم الهاتف</p>
                            <p class="font-black">{{ $order->shipping_phone }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 font-bold">المدينة</p>
                            <p class="font-black">{{ $order->shipping_city }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 font-bold">العنوان</p>
                            <p class="font-black">{{ $order->shipping_address }}</p>
                        </div>

                        @if($order->shipping_postal_code)
                            <div>
                                <p class="text-sm text-gray-500 font-bold">الرمز البريدي</p>
                                <p class="font-black">{{ $order->shipping_postal_code }}</p>
                            </div>
                        @endif

                        @if($order->notes)
                            <div>
                                <p class="text-sm text-gray-500 font-bold">ملاحظات</p>
                                <p class="font-black">{{ $order->notes }}</p>
                            </div>
                        @endif
                    </div>
                </section>

            </div>

            <aside class="h-fit border-2 border-black bg-[#F7F4ED] shadow-[5px_5px_0_#111] p-6">
                <h2 class="text-xl font-black mb-6">
                    ملخص الطلب
                </h2>

                <div class="space-y-4">
                    <div class="flex justify-between gap-3">
                        <span class="font-bold text-gray-600">المجموع الفرعي</span>
                        <span class="font-black">
                            {{ number_format((float) $order->subtotal, 2) }} د.ت
                        </span>
                    </div>

                    <div class="flex justify-between gap-3">
                        <span class="font-bold text-gray-600">الشحن</span>
                        <span class="font-black">
                            {{ number_format((float) $order->shipping_cost, 2) }} د.ت
                        </span>
                    </div>

                    <div class="border-t-2 border-black pt-4 flex justify-between gap-3">
                        <span class="font-black text-lg">الإجمالي</span>
                        <span class="font-black text-xl text-[#155EEF]">
                            {{ number_format((float) $order->total, 2) }} د.ت
                        </span>
                    </div>
                </div>

                <div class="mt-6 border-2 border-black bg-white p-4">
                    <p class="font-bold text-sm text-gray-500">طريقة الدفع</p>
                    <p class="font-black mt-1">الدفع عند الاستلام</p>

                    <p class="font-bold text-sm text-gray-500 mt-4">حالة الدفع</p>
                    <p class="font-black mt-1">
                        {{ $paymentLabels[$order->payment_status] ?? $order->payment_status }}
                    </p>
                </div>
            </aside>

        </div>
    </main>
@endsection
