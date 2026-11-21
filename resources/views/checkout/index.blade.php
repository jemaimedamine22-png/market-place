
@extends('layouts.app')

@section('title', 'إتمام الشراء - MARKET')

@section('content')
    <x-navbar />

    @php
        $items = $cart->items;

        $subtotal = $items->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        $shippingCost = (float) config('marketplace.shipping_cost', 8.00);
        $total = $subtotal + $shippingCost;
    @endphp

    <main class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">

        {{-- Page Heading --}}
        <div class="mb-10">
            <span class="inline-block border-2 border-black bg-[#E7FF35] px-4 py-2 text-sm font-black shadow-[3px_3px_0_#111]">
                الخطوة الأخيرة
            </span>

            <h1 class="mt-5 text-4xl font-black md:text-5xl">
                إتمام الشراء
                <span class="text-[#155EEF]">.</span>
            </h1>

            <p class="mt-3 text-gray-600">
                أدخل بيانات التوصيل وأكد طلبك.
            </p>
        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="mb-8 border-2 border-black bg-red-100 p-5 shadow-[5px_5px_0_#111]">
                <p class="mb-2 font-black text-red-700">
                    يرجى تصحيح الأخطاء التالية:
                </p>

                <ul class="list-inside list-disc space-y-1 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">

                {{-- Shipping Information --}}
                <section class="space-y-6 lg:col-span-2">

                    <div class="border-2 border-black bg-white p-6 shadow-[6px_6px_0_#111] sm:p-8">

                        <div class="mb-7 flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center border-2 border-black bg-[#155EEF] font-black text-white">
                                01
                            </span>

                            <h2 class="text-2xl font-black">
                                بيانات التوصيل
                            </h2>
                        </div>

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                            {{-- Name --}}
                            <div class="sm:col-span-2">
                                <label for="shipping_name" class="mb-2 block font-bold">
                                    الاسم الكامل *
                                </label>

                                <input
                                    type="text"
                                    id="shipping_name"
                                    name="shipping_name"
                                    value="{{ old('shipping_name', auth()->user()->name) }}"
                                    required
                                    maxlength="255"
                                    placeholder="أدخل اسم المستلم"
                                    class="w-full border-2 border-black bg-[#F7F4ED] px-4 py-3 font-medium outline-none transition focus:bg-white focus:ring-2 focus:ring-[#155EEF]"
                                >
                            </div>

                            {{-- Phone --}}
                            <div>
                                <label for="shipping_phone" class="mb-2 block font-bold">
                                    رقم الهاتف *
                                </label>

                                <input
                                    type="tel"
                                    id="shipping_phone"
                                    name="shipping_phone"
                                    value="{{ old('shipping_phone') }}"
                                    required
                                    maxlength="30"
                                    placeholder="مثال: 20 123 456"
                                    class="w-full border-2 border-black bg-[#F7F4ED] px-4 py-3 font-medium outline-none transition focus:bg-white focus:ring-2 focus:ring-[#155EEF]"
                                >
                            </div>

                            {{-- City --}}
                            <div>
                                <label for="shipping_city" class="mb-2 block font-bold">
                                    المدينة *
                                </label>

                                <input
                                    type="text"
                                    id="shipping_city"
                                    name="shipping_city"
                                    value="{{ old('shipping_city') }}"
                                    required
                                    maxlength="100"
                                    placeholder="مثال: صفاقس"
                                    class="w-full border-2 border-black bg-[#F7F4ED] px-4 py-3 font-medium outline-none transition focus:bg-white focus:ring-2 focus:ring-[#155EEF]"
                                >
                            </div>

                            {{-- Address --}}
                            <div class="sm:col-span-2">
                                <label for="shipping_address" class="mb-2 block font-bold">
                                    العنوان بالتفصيل *
                                </label>

                                <textarea
                                    id="shipping_address"
                                    name="shipping_address"
                                    rows="3"
                                    required
                                    maxlength="2000"
                                    placeholder="اسم الشارع، رقم المنزل، الحي..."
                                    class="w-full resize-y border-2 border-black bg-[#F7F4ED] px-4 py-3 font-medium outline-none transition focus:bg-white focus:ring-2 focus:ring-[#155EEF]"
                                >{{ old('shipping_address') }}</textarea>
                            </div>

                            {{-- Postal Code --}}
                            <div class="sm:col-span-2">
                                <label for="shipping_postal_code" class="mb-2 block font-bold">
                                    الرمز البريدي
                                    <span class="font-normal text-gray-500">(اختياري)</span>
                                </label>

                                <input
                                    type="text"
                                    id="shipping_postal_code"
                                    name="shipping_postal_code"
                                    value="{{ old('shipping_postal_code') }}"
                                    maxlength="20"
                                    placeholder="الرمز البريدي"
                                    class="w-full border-2 border-black bg-[#F7F4ED] px-4 py-3 font-medium outline-none transition focus:bg-white focus:ring-2 focus:ring-[#155EEF]"
                                >
                            </div>

                            {{-- Notes --}}
                            <div class="sm:col-span-2">
                                <label for="notes" class="mb-2 block font-bold">
                                    ملاحظات إضافية
                                    <span class="font-normal text-gray-500">(اختياري)</span>
                                </label>

                                <textarea
                                    id="notes"
                                    name="notes"
                                    rows="3"
                                    maxlength="2000"
                                    placeholder="أي معلومات إضافية تساعد في التوصيل..."
                                    class="w-full resize-y border-2 border-black bg-[#F7F4ED] px-4 py-3 font-medium outline-none transition focus:bg-white focus:ring-2 focus:ring-[#155EEF]"
                                >{{ old('notes') }}</textarea>
                            </div>

                        </div>
                    </div>

                    {{-- Payment Method --}}
                    <div class="border-2 border-black bg-white p-6 shadow-[6px_6px_0_#111] sm:p-8">

                        <div class="mb-6 flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center border-2 border-black bg-[#E7FF35] font-black">
                                02
                            </span>

                            <h2 class="text-2xl font-black">
                                طريقة الدفع
                            </h2>
                        </div>

                        <div class="border-2 border-black bg-[#F7F4ED] p-5">
                            <div class="flex items-start gap-4">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center border-2 border-black bg-[#E7FF35] text-2xl">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="2" y="5" width="20" height="14" rx="2"/>
                                        <path d="M2 10h20"/>
                                    </svg>
                                </div>

                                <div>
                                    <h3 class="font-black">
                                        الدفع عند الاستلام (COD)
                                    </h3>

                                    <p class="mt-1 text-sm text-gray-600">
                                        ادفع نقداً عند وصول طلبك إلى عنوانك.
                                    </p>

                                    <span class="mt-3 inline-block border-2 border-black bg-[#E7FF35] px-3 py-1 text-xs font-black">
                                        متاح حالياً
                                    </span>
                                </div>
                            </div>
                        </div>

                        <p class="mt-4 text-sm text-gray-500">
                            لا تحتاج إلى إدخال أي بيانات بنكية.
                        </p>
                    </div>

                </section>

                {{-- Order Summary --}}
                <aside class="lg:col-span-1">
                    <div class="sticky top-6 border-2 border-black bg-white p-6 shadow-[6px_6px_0_#111]">

                        <h2 class="mb-6 text-2xl font-black">
                            ملخص الطلب
                        </h2>

                        <div class="mb-6 space-y-4">
                            @foreach ($items as $item)
                                <div class="flex gap-3 border-b-2 border-dashed border-gray-300 pb-4">

                                    <div class="h-16 w-16 shrink-0 overflow-hidden border-2 border-black bg-[#F7F4ED]">
                                        @if ($item->product->primaryImage)
                                            <img
                                                src="{{ asset('storage/' . $item->product->primaryImage->image_path) }}"
                                                alt="{{ $item->product->name }}"
                                                class="h-full w-full object-cover"
                                            >
                                        @else
                                            <div class="flex h-full items-center justify-center text-xs font-bold">
                                                MARKET
                                            </div>
                                        @endif
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <h3 class="line-clamp-2 text-sm font-black">
                                            {{ $item->product->name }}
                                        </h3>

                                        <p class="mt-1 text-xs text-gray-500">
                                            الكمية: {{ $item->quantity }}
                                        </p>

                                        <p class="mt-1 font-black text-[#155EEF]">
                                            {{ number_format($item->product->price * $item->quantity, 2) }}
                                            د.ت
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="space-y-3 border-b-2 border-black pb-5">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">عدد المنتجات</span>
                                <strong>{{ $items->sum('quantity') }}</strong>
                            </div>

                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">المجموع الفرعي</span>
                                <strong>{{ number_format($subtotal, 2) }} د.ت</strong>
                            </div>

                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">تكلفة الشحن</span>
                                <strong>{{ number_format($shippingCost, 2) }} د.ت</strong>
                            </div>
                        </div>

                        <div class="my-5 flex items-center justify-between">
                            <span class="text-lg font-black">الإجمالي</span>

                            <span class="text-2xl font-black text-[#155EEF]">
                                {{ number_format($total, 2) }}
                                <span class="text-sm">د.ت</span>
                            </span>
                        </div>

                        <button
                            type="submit"
                            class="w-full border-2 border-black bg-[#155EEF] px-5 py-4 font-black text-white shadow-[5px_5px_0_#111] transition hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[3px_3px_0_#111] active:translate-x-[5px] active:translate-y-[5px] active:shadow-none"
                        >
                            تأكيد الطلب
                        </button>

                        <a
                            href="{{ route('cart.index') }}"
                            class="mt-5 block text-center text-sm font-bold underline decoration-2 underline-offset-4 hover:text-[#155EEF]"
                        >
                            العودة إلى السلة
                        </a>

                        <div class="mt-6 border-2 border-black bg-[#E7FF35] p-3 text-center text-xs font-bold">
                            طلبك لن يتم تأكيده إلا بعد الضغط على زر تأكيد الطلب.
                        </div>

                    </div>
                </aside>

            </div>
        </form>

    </main>
@endsection
