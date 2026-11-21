
@extends('layouts.app')

@section('title', 'سلة المشتريات - MARKET')

@section('content')

<x-navbar />

@php
    $items = $cart?->items ?? collect();

    $subtotal = $items->sum(function ($item) {
        return $item->product->price * $item->quantity;
    });

    $shippingCost = (float) config('marketplace.shipping_cost', 8.00);

    $total = $subtotal + $shippingCost;
@endphp

<main class="max-w-7xl mx-auto px-4 py-10">

    {{-- Page Header --}}
    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">

        <div>
            <span class="inline-block bg-[#E7FF35] border-2 border-black
                         px-3 py-1 text-xs font-black mb-3">
                YOUR SHOPPING CART
            </span>

            <h1 class="text-3xl md:text-4xl font-black">
                سلة المشتريات
            </h1>

            <p class="text-gray-600 mt-2 font-medium">
                راجع منتجاتك قبل إتمام عملية الشراء.
            </p>
        </div>

        <a href="{{ route('home') }}"
           class="border-2 border-black bg-white px-5 py-3
                  font-black shadow-[3px_3px_0_#111]
                  hover:translate-x-0.5 hover:translate-y-0.5
                  hover:shadow-[1px_1px_0_#111] transition-all">
            ← متابعة التسوق
        </a>

    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="bg-[#E7FF35] border-2 border-black
                    p-4 mb-6 font-bold shadow-[3px_3px_0_#111]">
            {{ session('success') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="bg-red-100 border-2 border-red-600
                    p-4 mb-6 text-red-700 font-bold">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($items->isEmpty())

        {{-- Empty Cart --}}
        <div class="bg-white border-2 border-black
                    shadow-[6px_6px_0_#111]
                    py-20 px-6 text-center">

            <div class="w-24 h-24 mx-auto mb-6
                        bg-[#E7FF35] border-2 border-black
                        flex items-center justify-center
                        shadow-[4px_4px_0_#111]">

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="44" height="44" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round"
                     stroke-linejoin="round">
                    <path d="M3 3h2l2.4 12.4a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 2-1.6L22 8H6"/>
                    <circle cx="10" cy="21" r="1"/>
                    <circle cx="19" cy="21" r="1"/>
                </svg>

            </div>

            <h2 class="text-2xl font-black mb-3">
                سلتك فارغة!
            </h2>

            <p class="text-gray-500 font-medium mb-7">
                لم تقم بإضافة أي منتجات إلى سلة المشتريات بعد.
            </p>

            <a href="{{ route('home') }}"
               class="inline-block bg-[#155EEF] text-white
                      border-2 border-black px-8 py-4
                      font-black shadow-[4px_4px_0_#111]
                      hover:translate-x-1 hover:translate-y-1
                      hover:shadow-none transition-all">
                اكتشف المنتجات الآن
            </a>

        </div>

    @else

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- Cart Items --}}
            <div class="lg:col-span-2 space-y-5">

                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-black">
                        المنتجات في سلتك
                    </h2>

                    <span class="bg-[#155EEF] text-white
                                 border-2 border-black px-3 py-1
                                 text-sm font-black">
                        {{ $items->count() }} منتجات
                    </span>
                </div>

                @foreach($items as $item)

                    <div class="bg-white border-2 border-black
                                shadow-[4px_4px_0_#111] p-4">

                        <div class="flex flex-col sm:flex-row gap-5">

                            {{-- Product Image --}}
                            <div class="w-full sm:w-36 h-36 shrink-0
                                        bg-[#E6EBF5] border-2 border-black
                                        flex items-center justify-center">

                                @if($item->product->primaryImage)
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::url($item->product->primaryImage->image_path) }}"
                                        alt="{{ $item->product->name }}"
                                        class="w-full h-full object-cover"
                                    >
                                @else
                                    <span class="text-4xl font-black text-gray-400">
                                        M
                                    </span>
                                @endif

                            </div>

                            {{-- Product Details --}}
                            <div class="flex-1 min-w-0">

                                <div class="flex flex-wrap items-start
                                            justify-between gap-3">

                                    <div>
                                        <p class="text-xs font-bold text-gray-500 mb-2">
                                            {{ $item->product->category?->name ?? 'منتج' }}
                                        </p>

                                        <h3 class="text-lg font-black">
                                            {{ $item->product->name }}
                                        </h3>
                                    </div>

                                    <p class="text-lg font-black text-[#155EEF]">
                                        {{ number_format($item->product->price, 2) }}
                                        د.ت
                                    </p>

                                </div>

                                <div class="flex flex-wrap items-end
                                            justify-between gap-4 mt-6">

                                    {{-- Update Quantity --}}
                                    <form
                                        action="{{ route('cart.update', $item) }}"
                                        method="POST"
                                        class="flex items-end gap-2"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <div>
                                            <label class="block text-xs font-black mb-2">
                                                الكمية
                                            </label>

                                            <input
                                                type="number"
                                                name="quantity"
                                                min="1"
                                                max="{{ $item->product->quantity }}"
                                                value="{{ $item->quantity }}"
                                                required
                                                class="w-20 border-2 border-black
                                                       px-2 py-2 font-bold text-center
                                                       outline-none focus:ring-2
                                                       focus:ring-[#155EEF]"
                                            >
                                        </div>

                                        <button
                                            type="submit"
                                            class="bg-[#155EEF] text-white
                                                   border-2 border-black px-3 py-2
                                                   font-bold text-sm
                                                   shadow-[2px_2px_0_#111]
                                                   hover:translate-x-0.5
                                                   hover:translate-y-0.5
                                                   hover:shadow-none transition-all"
                                        >
                                            تحديث
                                        </button>

                                    </form>

                                    {{-- Remove Product --}}
                                    <form
                                        action="{{ route('cart.destroy', $item) }}"
                                        method="POST"
                                        onsubmit="return confirm('هل أنت متأكد من حذف هذا المنتج من السلة؟')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="text-red-600 font-black text-sm
                                                   underline underline-offset-4
                                                   hover:text-red-800"
                                        >
                                            حذف المنتج
                                        </button>

                                    </form>

                                </div>

                                <div class="border-t-2 border-gray-200 mt-5 pt-3
                                            flex justify-between items-center">

                                    <span class="text-sm text-gray-500 font-bold">
                                        إجمالي المنتج
                                    </span>

                                    <span class="font-black">
                                        {{ number_format($item->product->price * $item->quantity, 2) }}
                                        د.ت
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

            {{-- Order Summary --}}
            <aside class="lg:col-span-1">

                <div class="bg-white border-2 border-black
                            shadow-[6px_6px_0_#111] p-6
                            sticky top-6">

                    <h2 class="text-xl font-black mb-6">
                        ملخص الطلب
                    </h2>

                    <div class="space-y-5">

                        {{-- Quantity --}}
                        <div class="flex justify-between gap-3">
                            <span class="text-gray-600 font-medium">
                                إجمالي القطع
                            </span>

                            <span class="font-black">
                                {{ $items->sum('quantity') }}
                            </span>
                        </div>

                        {{-- Subtotal --}}
                        <div class="flex justify-between gap-3">
                            <span class="text-gray-600 font-medium">
                                المجموع الفرعي
                            </span>

                            <span class="font-black">
                                {{ number_format($subtotal, 2) }} د.ت
                            </span>
                        </div>

                        {{-- Shipping --}}
                        <div class="flex justify-between gap-3">
                            <span class="text-gray-600 font-medium">
                                تكلفة الشحن
                            </span>

                            <span class="font-black">
                                {{ number_format($shippingCost, 2) }} د.ت
                            </span>
                        </div>

                        {{-- Total --}}
                        <div class="border-t-2 border-dashed border-black pt-5">

                            <div class="flex justify-between items-center gap-3">
                                <span class="font-black text-lg">
                                    الإجمالي النهائي
                                </span>

                                <span class="text-2xl font-black text-[#155EEF]">
                                    {{ number_format($total, 2) }} د.ت
                                </span>
                            </div>

                            <p class="text-xs text-gray-500 mt-3">
                                يشمل الإجمالي تكلفة الشحن الثابتة للطلب.
                            </p>

                        </div>

                    </div>

                    <a
    href="{{ route('checkout.index') }}"
    class="block w-full mt-7 bg-[#155EEF] text-white
           border-2 border-black px-5 py-4
           text-center font-black text-lg
           shadow-[4px_4px_0_#111]
           hover:translate-x-1 hover:translate-y-1
           hover:shadow-none transition-all"
>
    إتمام الشراء
    <span class="mr-1">←</span>
</a>

                    <a href="{{ route('home') }}"
                       class="block text-center mt-5 font-bold
                              text-sm underline underline-offset-4">
                        متابعة التسوق
                    </a>

                </div>

            </aside>

        </div>

    @endif

</main>

@endsection
