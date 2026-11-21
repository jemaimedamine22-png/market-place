
@extends('layouts.app')

@section('title', $product->name . ' - MARKET')

@section('content')

    <x-navbar />

    <main class="max-w-7xl mx-auto px-4 py-8">

        {{-- Breadcrumb --}}
        <nav class="flex flex-wrap items-center gap-2 text-sm font-bold mb-8">
            <a href="{{ route('home') }}" class="hover:text-[#155EEF]">
                الرئيسية
            </a>
            <span class="text-gray-400">/</span>

            @if($product->category)
                <span class="text-gray-500">{{ $product->category->name }}</span>
                <span class="text-gray-400">/</span>
            @endif

            <span>{{ $product->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            {{-- Product Images --}}
            <section>
                <div class="bg-white border-2 border-black
                            shadow-[6px_6px_0_#111] overflow-hidden">

                    <div class="aspect-square bg-[#E6EBF5]">
                        @if($product->primaryImage)
                            <img
                                src="{{ asset('storage/' . $product->primaryImage->image_path) }}"
                                alt="{{ $product->name }}"
                                class="w-full h-full object-contain p-5"
                            >
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <span class="text-7xl font-black text-[#155EEF]">
                                    {{ mb_substr($product->name, 0, 1) }}
                                </span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Additional Images --}}
                @if($product->images->count() > 1)
                    <div class="grid grid-cols-4 gap-3 mt-4">
                        @foreach($product->images as $image)
                            <div class="aspect-square bg-white border-2 border-black
                                        shadow-[2px_2px_0_#111] overflow-hidden">
                                <img
                                    src="{{ asset('storage/' . $image->image_path) }}"
                                    alt="{{ $product->name }}"
                                    class="w-full h-full object-cover"
                                >
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- Product Information --}}
            <section class="bg-white border-2 border-black
                            shadow-[6px_6px_0_#111] p-6 md:p-8">

                <div class="flex items-center justify-between gap-3 mb-5">
                    <span class="bg-[#E7FF35] border-2 border-black
                                 px-3 py-2 text-xs font-black">
                        منتج معتمد
                    </span>

                    @if($product->category)
                        <span class="text-sm font-bold text-gray-500">
                            {{ $product->category->name }}
                        </span>
                    @endif
                </div>

                <h1 class="text-3xl md:text-4xl font-black leading-tight">
                    {{ $product->name }}
                </h1>

                <div class="mt-6 bg-[#E6EBF5] border-2 border-black p-5">
                    <p class="text-sm font-bold text-gray-600 mb-2">
                        السعر
                    </p>

                    <p class="text-3xl font-black text-[#155EEF]">
                        {{ number_format((float) $product->price, 2) }}
                        <span class="text-lg">د.ت</span>
                    </p>
                </div>

                {{-- Stock --}}
                <div class="flex items-center gap-3 mt-6">
                    <span class="w-3 h-3 rounded-full
                        {{ $product->quantity > 0 ? 'bg-green-500' : 'bg-red-500' }}">
                    </span>

                    <p class="font-bold">
                        @if($product->quantity > 0)
                            متوفر في المخزون ({{ $product->quantity }} قطعة)
                        @else
                            غير متوفر حالياً
                        @endif
                    </p>
                </div>

                {{-- Description --}}
                <div class="mt-7 border-t-2 border-black pt-6">
                    <h2 class="text-xl font-black mb-3">
                        وصف المنتج
                    </h2>

                    <p class="text-gray-600 leading-8 whitespace-pre-line">
                        {{ $product->description ?: 'لا يوجد وصف لهذا المنتج حالياً.' }}
                    </p>
                </div>

                {{-- Store --}}
                @if($product->vendorProfile)
                    <div class="mt-7 bg-[#F7F4ED] border-2 border-black p-4">
                        <p class="text-xs text-gray-500 font-bold mb-2">
                            يباع بواسطة
                        </p>

                        <p class="font-black text-lg">
                            {{ $product->vendorProfile->store_name }}
                        </p>
                    </div>
                @endif

                {{-- Add to Cart --}}
                @if($product->quantity > 0)

                    @auth
                        <form
                            action="{{ route('cart.store') }}"
                            method="POST"
                            class="mt-7"
                        >
                            @csrf

                            <input
                                type="hidden"
                                name="product_id"
                                value="{{ $product->id }}"
                            >

                            <div class="mb-4">
                                <label
                                    for="quantity"
                                    class="block font-black mb-2"
                                >
                                    الكمية المطلوبة
                                </label>

                                <input
                                    type="number"
                                    id="quantity"
                                    name="quantity"
                                    value="{{ old('quantity', 1) }}"
                                    min="1"
                                    max="{{ $product->quantity }}"
                                    required
                                    class="w-full border-2 border-black
                                           px-4 py-3 font-bold
                                           focus:outline-none
                                           focus:ring-2 focus:ring-[#155EEF]"
                                >

                                @error('quantity')
                                    <p class="text-red-600 text-sm font-bold mt-2">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            @error('product')
                                <p class="text-red-600 text-sm font-bold mb-3">
                                    {{ $message }}
                                </p>
                            @enderror

                            <button
                                type="submit"
                                class="w-full bg-[#155EEF] text-white
                                       border-2 border-black px-6 py-4
                                       font-black text-lg
                                       shadow-[4px_4px_0_#111]
                                       hover:translate-x-[-2px]
                                       hover:translate-y-[-2px]
                                       hover:shadow-[6px_6px_0_#111]
                                       transition-all"
                            >
                                إضافة إلى السلة
                            </button>
                        </form>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="block w-full mt-7 bg-[#155EEF] text-white
                                   border-2 border-black px-6 py-4
                                   font-black text-lg text-center
                                   shadow-[4px_4px_0_#111]
                                   hover:translate-x-[-2px]
                                   hover:translate-y-[-2px]
                                   hover:shadow-[6px_6px_0_#111]
                                   transition-all"
                        >
                            سجل الدخول لإضافة المنتج إلى السلة
                        </a>
                    @endauth

                @else
                    <button
                        type="button"
                        disabled
                        class="w-full mt-7 bg-gray-300 text-gray-600
                               border-2 border-black px-6 py-4
                               font-black text-lg cursor-not-allowed"
                    >
                        المنتج غير متوفر
                    </button>
                @endif

                <p class="text-xs text-gray-500 text-center mt-4 font-bold">
                    الدفع عند الاستلام متاح في MARKET
                </p>

            </section>
        </div>

    </main>

@endsection
