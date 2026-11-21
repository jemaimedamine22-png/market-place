
@extends('layouts.app')

@section('title', 'لوحة تحكم البائع - MARKET')

@section('content')

@include('components.navbar')

<main class="max-w-7xl mx-auto px-4 py-10">

    {{-- Page Header --}}
    <div class="flex flex-col md:flex-row md:items-center
                justify-between gap-5 mb-10">

        <div>
            <p class="text-[#155EEF] font-black text-sm mb-2">
                VENDOR DASHBOARD
            </p>

            

            <p class="text-gray-600 font-medium mt-2">
                {{ $vendorProfile->store_name }}
            </p>
        </div>

        <div class="flex items-center gap-2">
            <span class="border-2 border-black px-4 py-2
                         font-black text-sm
                         {{ $vendorProfile->status === 'approved'
                            ? 'bg-[#E7FF35]'
                            : 'bg-[#E6EBF5]' }}">
                حالة المتجر:
                {{ $vendorProfile->status === 'approved'
                    ? 'معتمد'
                    : ($vendorProfile->status === 'pending'
                        ? 'قيد المراجعة'
                        : $vendorProfile->status) }}
            </span>
        </div>

    </div>

    {{-- Statistics --}}
    <div class="grid grid-cols-1 sm:grid-cols-2
                lg:grid-cols-4 gap-5 mb-10">

        <div class="bg-[#155EEF] text-white border-2 border-black
                    p-6 shadow-[5px_5px_0_#111]">
            <p class="font-bold text-sm">إجمالي المنتجات</p>
            <p class="text-4xl font-black mt-3">
                {{ $stats['total'] }}
            </p>
        </div>

        <div class="bg-[#E7FF35] border-2 border-black
                    p-6 shadow-[5px_5px_0_#111]">
            <p class="font-bold text-sm">المنتجات المقبولة</p>
            <p class="text-4xl font-black mt-3">
                {{ $stats['approved'] }}
            </p>
        </div>

        <div class="bg-white border-2 border-black
                    p-6 shadow-[5px_5px_0_#111]">
            <p class="font-bold text-sm">قيد المراجعة</p>
            <p class="text-4xl font-black mt-3">
                {{ $stats['pending'] }}
            </p>
        </div>

        <div class="bg-[#E6EBF5] border-2 border-black
                    p-6 shadow-[5px_5px_0_#111]">
            <p class="font-bold text-sm">المنتجات المرفوضة</p>
            <p class="text-4xl font-black mt-3">
                {{ $stats['rejected'] }}
            </p>
        </div>

    </div>

    {{-- Products Section --}}
    <section class="bg-white border-2 border-black
                    shadow-[5px_5px_0_#111]">

        <div class="flex flex-col sm:flex-row
                    sm:items-center justify-between gap-4
                    p-5 border-b-2 border-black">

            <div>
                <h2 class="text-2xl font-black">
                    منتجات متجري
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    إدارة ومتابعة جميع منتجاتك
                </p>
            </div>

            <button type="button"
                    disabled
                    class="bg-[#155EEF] text-white border-2 border-black
                           px-5 py-3 font-black
                           shadow-[3px_3px_0_#111]
                           opacity-70 cursor-not-allowed">
                + إضافة منتج قريباً
            </button>

        </div>

        @if($products->count())

            <div class="overflow-x-auto">

                <table class="w-full text-right min-w-[650px]">

                    <thead class="bg-[#F7F4ED] border-b-2 border-black">
                        <tr class="font-black text-sm">
                            <th class="p-4">المنتج</th>
                            <th class="p-4">التصنيف</th>
                            <th class="p-4">السعر</th>
                            <th class="p-4">الكمية</th>
                            <th class="p-4">الحالة</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($products as $product)

                            <tr class="border-b border-gray-200
                                       hover:bg-[#F7F4ED]">

                                <td class="p-4">
                                    <div class="flex items-center gap-3">

                                        @if($product->primaryImage)
                                            <img
                                                src="{{ asset('storage/' . $product->primaryImage->path) }}"
                                                alt="{{ $product->name }}"
                                                class="w-14 h-14 object-cover
                                                       border-2 border-black"
                                            >
                                        @else
                                            <div class="w-14 h-14 bg-[#E6EBF5]
                                                        border-2 border-black
                                                        flex items-center justify-center">
                                                📦
                                            </div>
                                        @endif

                                        <span class="font-black">
                                            {{ $product->name }}
                                        </span>

                                    </div>
                                </td>

                                <td class="p-4 font-medium">
                                    {{ $product->category?->name ?? 'بدون تصنيف' }}
                                </td>

                                <td class="p-4 font-black">
                                    {{ number_format($product->price, 2) }}
                                </td>

                                <td class="p-4 font-bold">
                                    {{ $product->quantity }}
                                </td>

                                <td class="p-4">
                                    @php
                                        $statusStyles = [
                                            'approved' => 'bg-[#E7FF35]',
                                            'pending' => 'bg-[#E6EBF5]',
                                            'rejected' => 'bg-red-200',
                                        ];

                                        $statusLabels = [
                                            'approved' => 'مقبول',
                                            'pending' => 'قيد المراجعة',
                                            'rejected' => 'مرفوض',
                                        ];
                                    @endphp

                                    <span class="inline-block border-2 border-black
                                                 px-3 py-1 text-xs font-black
                                                 {{ $statusStyles[$product->status] ?? 'bg-gray-200' }}">
                                        {{ $statusLabels[$product->status] ?? $product->status }}
                                    </span>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <div class="p-5">
                {{ $products->links() }}
            </div>

        @else

            <div class="py-16 px-5 text-center">

                <div class="text-6xl mb-5">📦</div>

                <h3 class="text-2xl font-black mb-2">
                    متجرك لا يحتوي على منتجات بعد
                </h3>

                <p class="text-gray-500 font-medium">
                    ستظهر منتجاتك هنا بمجرد إضافتها.
                </p>

            </div>

        @endif

    </section>

</main>

@endsection
