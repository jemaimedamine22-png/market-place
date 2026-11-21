
@extends('layouts.app')

@section('title', 'طلباتي - MARKET')

@section('content')
    <x-navbar />

    <main class="max-w-6xl mx-auto px-4 py-10">

        <div class="flex flex-wrap justify-between items-center gap-4 mb-10">
            <div>
                <p class="text-sm font-bold text-gray-500 mb-2">
                    MARKET / حسابي / طلباتي
                </p>

                <h1 class="text-3xl md:text-4xl font-black">
                    طلباتي
                </h1>

                <p class="text-gray-600 font-medium mt-2">
                    تابع جميع مشترياتك واطلع على تفاصيل طلباتك.
                </p>
            </div>

            <a href="{{ route('home') }}"
               class="border-2 border-black bg-[#E7FF35] px-5 py-3
                      font-black shadow-[4px_4px_0_#111]
                      hover:translate-x-1 hover:translate-y-1
                      hover:shadow-none transition-all">
                مواصلة التسوق ←
            </a>
        </div>

        @php
            $statusLabels = [
                'pending' => 'في انتظار التأكيد',
                'confirmed' => 'تم التأكيد',
                'processing' => 'قيد التجهيز',
                'shipped' => 'تم الشحن',
                'delivered' => 'تم التسليم',
                'cancelled' => 'ملغى',
                'vendor_partial' => 'ملغى جزئياً',
            ];

            $statusColors = [
                'pending' => 'bg-[#E7FF35]',
                'confirmed' => 'bg-blue-200',
                'processing' => 'bg-blue-200',
                'shipped' => 'bg-purple-200',
                'delivered' => 'bg-green-200',
                'cancelled' => 'bg-red-200',
                'vendor_partial' => 'bg-orange-200',
            ];
        @endphp

        @if($orders->isEmpty())

            <section class="border-2 border-black bg-white shadow-[6px_6px_0_#111]
                            p-10 text-center">
                <div class="text-6xl mb-5">📦</div>

                <h2 class="text-2xl font-black mb-3">
                    لم تقم بأي طلب بعد
                </h2>

                <p class="text-gray-600 font-medium mb-7">
                    عندما تشتري منتجات من MARKET ستظهر طلباتك هنا.
                </p>

                <a href="{{ route('home') }}"
                   class="inline-block bg-[#155EEF] text-white border-2 border-black
                          px-7 py-3 font-black shadow-[4px_4px_0_#111]
                          hover:translate-x-1 hover:translate-y-1
                          hover:shadow-none transition-all">
                    اكتشف المنتجات
                </a>
            </section>

        @else

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-black">
                    سجل الطلبات
                </h2>

                <span class="border-2 border-black bg-[#E6EBF5] px-4 py-2 font-black">
                    {{ $orders->total() }} طلب
                </span>
            </div>

            <div class="space-y-6">
                @foreach($orders as $order)

                    <article class="border-2 border-black bg-white
                                    shadow-[5px_5px_0_#111] overflow-hidden">

                        <div class="bg-[#F7F4ED] border-b-2 border-black
                                    p-5 flex flex-wrap justify-between gap-4">

                            <div>
                                <p class="text-xs font-bold text-gray-500">
                                    رقم الطلب
                                </p>

                                <p class="font-black text-lg mt-1">
                                    {{ $order->order_number }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-bold text-gray-500">
                                    تاريخ الطلب
                                </p>

                                <p class="font-bold mt-1">
                                    {{ $order->created_at->format('Y-m-d H:i') }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-bold text-gray-500">
                                    الحالة
                                </p>

                                <span class="inline-block mt-1 border-2 border-black
                                             px-3 py-1 font-black
                                             {{ $statusColors[$order->status] ?? 'bg-gray-200' }}">
                                    {{ $statusLabels[$order->status] ?? $order->status }}
                                </span>
                            </div>

                        </div>

                        <div class="p-5 flex flex-wrap items-center justify-between gap-5">

                            <div>
                                <p class="text-sm text-gray-500 font-bold">
                                    إجمالي الطلب
                                </p>

                                <p class="text-2xl font-black text-[#155EEF] mt-1">
                                    {{ number_format((float) $order->total, 2) }}
                                    د.ت
                                </p>

                                <p class="text-xs text-gray-500 font-bold mt-2">
                                    الدفع عند الاستلام
                                </p>
                            </div>

                            <a href="{{ route('orders.show', $order) }}"
                               class="inline-block bg-[#155EEF] text-white
                                      border-2 border-black px-6 py-3
                                      font-black shadow-[4px_4px_0_#111]
                                      hover:translate-x-1 hover:translate-y-1
                                      hover:shadow-none transition-all">
                                عرض التفاصيل ←
                            </a>

                        </div>

                    </article>

                @endforeach
            </div>

            <div class="mt-8">
                {{ $orders->links() }}
            </div>

        @endif

    </main>
@endsection
