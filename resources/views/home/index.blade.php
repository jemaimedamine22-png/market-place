
@extends('layouts.app')

@section('title', 'MARKET - اكتشف عالم التسوق')

@section('content')

    {{-- Navbar --}}
    <x-navbar />

    <main>

        {{-- Hero Section --}}
        <section class="max-w-7xl mx-auto px-4 py-8 md:py-14">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- Hero Content --}}
                <div class="bg-[#155EEF] border-2 border-black
                            shadow-[6px_6px_0_#111]
                            p-7 md:p-12 flex flex-col justify-center
                            min-h-[390px] relative overflow-hidden">

                    <span class="inline-flex items-center gap-2
                                 bg-[#E7FF35] border-2 border-black
                                 px-4 py-2 text-sm font-black w-fit
                                 shadow-[3px_3px_0_#111]">
                        <span class="w-2 h-2 bg-black rounded-full"></span>
                        مرحباً بك في MARKET
                    </span>

                    <h1 class="text-white text-4xl md:text-6xl
                               font-black leading-tight mt-8">
                        كل ما تبحث عنه،
                        <span class="text-[#E7FF35] block">
                            في مكان واحد.
                        </span>
                    </h1>

                    <p class="text-white/90 text-base md:text-lg
                              font-medium leading-8 mt-5 max-w-lg">
                        اكتشف منتجات متنوعة من متاجر مختلفة،
                        وتسوق بسهولة وأمان مع MARKET.
                    </p>

                    <div class="flex flex-wrap gap-4 mt-8">

                        <a href="#featured"
                           class="inline-flex items-center justify-center
                                  bg-[#E7FF35] text-black
                                  border-2 border-black px-7 py-4
                                  font-black
                                  shadow-[4px_4px_0_#111]
                                  hover:translate-x-1 hover:translate-y-1
                                  hover:shadow-none transition-all">
                            اكتشف المنتجات
                            <span class="mr-3 text-xl">←</span>
                        </a>

                        <a href="#categories"
                           class="inline-flex items-center justify-center
                                  bg-white text-black
                                  border-2 border-black px-7 py-4
                                  font-bold
                                  shadow-[4px_4px_0_#111]
                                  hover:translate-x-1 hover:translate-y-1
                                  hover:shadow-none transition-all">
                            التصنيفات
                        </a>

                    </div>

                    {{-- Decorative shapes --}}
                    <div class="absolute -bottom-16 -left-12
                                w-44 h-44 border-[12px]
                                border-white/15 rotate-12
                                pointer-events-none">
                    </div>

                </div>

                {{-- Product Collage --}}
                <div class="bg-[#E6EBF5] border-2 border-black
                            shadow-[6px_6px_0_#111]
                            min-h-[390px] p-5 md:p-8
                            relative overflow-hidden">

                    <div class="flex justify-between items-center mb-5">
                        <span class="font-black text-xl">
                            اكتشف الجديد
                        </span>

                        <span class="bg-[#E7FF35] border-2 border-black
                                     px-3 py-1 text-xs font-black">
                            NEW COLLECTION
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-4 h-[290px]">

                        {{-- Main Product --}}
                        <div class="row-span-2 relative bg-white
                                    border-2 border-black
                                    shadow-[3px_3px_0_#111]
                                    overflow-hidden">

                            <img
                                src="https://images.unsplash.com/photo-1592750475338-74b7b21085ab?w=700"
                                alt="Smartphone"
                                class="w-full h-full object-cover"
                            >

                            <div class="absolute bottom-3 right-3
                                        bg-[#E7FF35] border-2 border-black
                                        px-3 py-2 font-black text-sm">
                                إلكترونيات
                            </div>

                        </div>

                        {{-- Headphones --}}
                        <div class="relative bg-[#E7FF35]
                                    border-2 border-black
                                    shadow-[3px_3px_0_#111]
                                    overflow-hidden">

                            <img
                                src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500"
                                alt="Headphones"
                                class="w-full h-full object-cover"
                            >

                            <span class="absolute top-2 right-2
                                         bg-white border-2 border-black
                                         px-2 py-1 text-xs font-black">
                                عروض
                            </span>

                        </div>

                        {{-- Shoes --}}
                        <div class="relative bg-[#155EEF]
                                    border-2 border-black
                                    shadow-[3px_3px_0_#111]
                                    overflow-hidden">

                            <img
                                src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500"
                                alt="Sneakers"
                                class="w-full h-full object-cover"
                            >

                            <span class="absolute bottom-2 right-2
                                         bg-[#E7FF35] border-2 border-black
                                         px-2 py-1 text-xs font-black">
                                أزياء
                            </span>

                        </div>

                    </div>

                    <div class="absolute top-20 left-3 bg-[#155EEF]
                                text-white border-2 border-black
                                px-3 py-2 font-black -rotate-6
                                shadow-[3px_3px_0_#111]">
                        SHOP NOW!
                    </div>

                </div>

            </div>

        </section>

        {{-- Benefits --}}
        <section class="max-w-7xl mx-auto px-4 pb-12">

            <div class="grid grid-cols-1 sm:grid-cols-3
                        border-2 border-black bg-white
                        shadow-[4px_4px_0_#111]">

                <div class="p-5 flex items-center gap-4
                            border-b-2 sm:border-b-0 sm:border-l-2
                            border-black">
                    <span class="text-3xl">🚚</span>
                    <div>
                        <h3 class="font-black">شحن سريع</h3>
                        <p class="text-sm text-gray-600">
                            توصيل طلباتك إلى باب منزلك
                        </p>
                    </div>
                </div>

                <div class="p-5 flex items-center gap-4
                            border-b-2 sm:border-b-0 sm:border-l-2
                            border-black">
                    <span class="text-3xl">💳</span>
                    <div>
                        <h3 class="font-black">الدفع عند الاستلام</h3>
                        <p class="text-sm text-gray-600">
                            تسوق وادفع عند وصول طلبك
                        </p>
                    </div>
                </div>

                <div class="p-5 flex items-center gap-4">
                    <span class="text-3xl">🏪</span>
                    <div>
                        <h3 class="font-black">متاجر متعددة</h3>
                        <p class="text-sm text-gray-600">
                            منتجات من بائعين مختلفين
                        </p>
                    </div>
                </div>

            </div>

        </section>

        
{{-- Categories Section --}}
<section id="categories" class="max-w-7xl mx-auto px-4 py-12">
    <div class="flex items-end justify-between mb-7">
        <div>
            <span class="text-[#155EEF] font-black text-sm">EXPLORE</span>
            <h2 class="text-3xl font-black mt-2">تصفح التصنيفات</h2>
        </div>

        <span class="hidden sm:block font-bold text-gray-500">
            اكتشف ما يناسبك
        </span>
    </div>

    @if($categories->isNotEmpty())
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">
            @foreach($categories as $category)
                <a href="{{ url('/categories/' . $category->slug) }}"
                   class="group bg-white border-2 border-black
                          shadow-[4px_4px_0_#111]
                          hover:translate-x-1 hover:translate-y-1
                          hover:shadow-none transition-all overflow-hidden">

                    <div class="aspect-[4/3] bg-[#E6EBF5] border-b-2 border-black
                                overflow-hidden flex items-center justify-center">

                        @if($category->image)
                            <img
                                src="{{ asset('storage/' . $category->image) }}"
                                alt="{{ $category->name }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                            >
                        @else
                            <span class="text-5xl font-black text-[#155EEF]">
                                {{ mb_substr($category->name, 0, 1) }}
                            </span>
                        @endif
                    </div>

                    <div class="p-4 flex items-center justify-between gap-2">
                        <h3 class="font-black text-lg">
                            {{ $category->name }}
                        </h3>

                        <span class="text-xl font-black group-hover:-translate-x-1 transition-transform">
                            ←
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <div class="border-2 border-dashed border-black bg-white p-8 text-center">
            <p class="font-bold text-gray-600">
                لا توجد تصنيفات متاحة حالياً.
            </p>
        </div>
    @endif
</section>


        
{{-- Featured Products --}}
<section id="featured" class="bg-[#111111] text-white py-14">
    <div class="max-w-7xl mx-auto px-4">

        <div class="flex items-end justify-between gap-4 mb-8">
            <div>
                <span class="text-[#E7FF35] font-black text-sm">
                    HANDPICKED FOR YOU
                </span>

                <h2 class="text-3xl md:text-4xl font-black mt-3">
                    منتجات مختارة
                </h2>

                <p class="text-gray-400 mt-3">
                    اكتشف أحدث المنتجات المتوفرة في MARKET.
                </p>
            </div>

            <span class="hidden sm:block border-2 border-white px-4 py-2 font-bold">
                {{ $products->count() }} منتجات
            </span>
        </div>

        @if($products->isNotEmpty())

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                @foreach($products as $product)

                    <article class="bg-white text-[#111111] border-2 border-white
                                    shadow-[4px_4px_0_#155EEF] overflow-hidden
                                    group">

                        {{-- Product Image --}}
                        <div class="relative aspect-square bg-[#E6EBF5]
                                    border-b-2 border-black overflow-hidden">

                            @if($product->primaryImage)
                                <img
                                    src="{{ asset('storage/' . $product->primaryImage->image_path) }}"
                                    alt="{{ $product->name }}"
                                    class="w-full h-full object-cover
                                           group-hover:scale-105 transition-transform duration-300"
                                >
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <span class="text-6xl font-black text-[#155EEF]">
                                        {{ mb_substr($product->name, 0, 1) }}
                                    </span>
                                </div>
                            @endif

                            <span class="absolute top-3 right-3 bg-[#E7FF35]
                                         border-2 border-black px-3 py-1
                                         text-xs font-black">
                                متوفر
                            </span>
                        </div>

                        {{-- Product Information --}}
                        <div class="p-4">

                            <p class="text-xs text-gray-500 font-bold mb-2">
                                {{ $product->category?->name ?? 'منتج' }}
                            </p>

                            <h3 class="font-black text-lg line-clamp-2 min-h-14">
                                {{ $product->name }}
                            </h3>

                            <div class="flex items-center justify-between gap-2 mt-4">

                                <p class="text-xl font-black text-[#155EEF]">
                                    {{ number_format((float) $product->price, 2) }}
                                    <span class="text-sm">د.ت</span>
                                </p>

                                <span class="text-xs font-bold text-gray-500">
                                    {{ $product->quantity }} متوفر
                                </span>

                            </div>

                            <a href="{{ route('products.show', $product->slug) }}"
                               class="mt-5 flex items-center justify-center
                                      w-full bg-[#E7FF35] border-2 border-black
                                      px-4 py-3 font-black
                                      shadow-[3px_3px_0_#111]
                                      hover:translate-x-1 hover:translate-y-1
                                      hover:shadow-none transition-all">
                                عرض المنتج
                            </a>

                        </div>
                    </article>

                @endforeach

            </div>

        @else

            <div class="border-2 border-dashed border-white/40 p-10 text-center">
                <p class="text-gray-300 font-bold">
                    لا توجد منتجات متاحة حالياً.
                </p>
            </div>

        @endif

    </div>
</section>

    </main>

@endsection
