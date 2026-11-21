
@extends('layouts.app')

@section('title', 'لوحة الإدارة - MARKET')

@section('content')

<div class="min-h-screen bg-[#F7F4ED]">

    <div class="flex min-h-screen items-stretch">

        {{-- Sidebar --}}
        <aside id="admin-sidebar"
               class="sticky top-0 flex h-screen w-24 shrink-0 flex-col overflow-y-auto border-l-2 border-black bg-[#111111] text-white sm:w-64 xl:w-72">

            <div class="border-b-2 border-white/20 px-3 py-6 sm:px-6 sm:py-7">
                <a href="{{ route('admin.dashboard') }}"
                   class="block text-center text-xl font-black tracking-tight sm:text-3xl sm:text-right">
                    MARKET<span class="text-[#E7FF35]">.</span>
                </a>

                <div class="mt-3 hidden items-center justify-center gap-2 border-2 border-[#E7FF35] bg-[#E7FF35] px-2 py-1 text-xs font-black text-black sm:flex">
                    <span class="h-2 w-2 rounded-full bg-black"></span>
                    ADMIN PANEL
                </div>

                <div class="mt-3 flex justify-center sm:hidden">
                    <span class="h-2 w-2 rounded-full bg-[#E7FF35]"></span>
                </div>
            </div>

            {{-- Admin Profile --}}
            <div class="mx-2 mt-5 flex flex-col items-center gap-2 border-2 border-white/20 bg-white/5 p-2 sm:mx-4 sm:mt-7 sm:flex-row sm:gap-3 sm:p-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center border-2 border-black bg-[#155EEF] text-xl font-black text-white sm:h-12 sm:w-12">
                    {{ mb_substr(auth()->user()->name, 0, 1) }}
                </div>

                <div class="hidden min-w-0 sm:block">
                    <p class="truncate font-black">{{ auth()->user()->name }}</p>
                    <p class="mt-1 text-xs font-bold text-gray-400">مدير النظام</p>
                </div>

                <span class="hidden mr-auto text-[#E7FF35] sm:block">●</span>
            </div>

            {{-- Navigation --}}
            <div class="px-2 pt-7 sm:px-4 sm:pt-8">
                <p class="mb-4 hidden px-2 text-xs font-black uppercase tracking-widest text-gray-500 sm:block">
                    القائمة الرئيسية
                </p>

                <nav class="space-y-2">
                    @foreach([
                        ['title' => 'الرئيسية', 'icon' => '⌂', 'url' => route('admin.dashboard'), 'active' => true],
                        ['title' => 'المنتجات', 'icon' => '▦', 'url' => '#pending-products', 'active' => false],
                        ['title' => 'البائعون', 'icon' => '♙', 'url' => '#users', 'active' => false],
                        ['title' => 'الطلبات', 'icon' => '▤', 'url' => '#orders', 'active' => false],
                        ['title' => 'التصنيفات', 'icon' => '◈', 'url' => '#categories', 'active' => false],
                        ['title' => 'المستخدمون', 'icon' => '♧', 'url' => '#users', 'active' => false],
                    ] as $item)

                        <a href="{{ $item['url'] }}"
                           title="{{ $item['title'] }}"
                           class="flex flex-col items-center justify-center gap-1 border-2 px-2 py-3 text-center font-black transition-all sm:flex-row sm:justify-start sm:gap-4 sm:px-3 sm:py-3 sm:text-right
                           {{ $item['active']
                               ? 'border-[#E7FF35] bg-[#E7FF35] text-black shadow-[3px_3px_0_#155EEF] sm:shadow-[4px_4px_0_#155EEF]'
                               : 'border-transparent text-gray-300 hover:border-white hover:bg-white/10 hover:text-white' }}">

                            <span class="text-xl">{{ $item['icon'] }}</span>

                            <span class="hidden text-sm sm:inline">{{ $item['title'] }}</span>

                            @if($item['title'] === 'المنتجات' && $stats['pending_products'] > 0)
                                <span class="flex h-5 min-w-5 items-center justify-center border border-black bg-[#E7FF35] px-1 text-xs text-black sm:mr-auto">
                                    {{ $stats['pending_products'] }}
                                </span>
                            @endif
                        </a>
                    @endforeach
                </nav>
            </div>

            {{-- System Status --}}
            <div class="mx-2 mt-auto mb-5 border-2 border-white/20 p-2 sm:mx-4 sm:p-4">
                <div class="flex flex-col items-center gap-2 sm:flex-row">
                    <span class="h-3 w-3 shrink-0 rounded-full bg-[#E7FF35]"></span>
                    <p class="hidden text-xs font-black sm:block">النظام يعمل بشكل طبيعي</p>
                </div>

                <p class="mt-2 hidden text-xs text-gray-400 sm:block">
                    MARKET Administration
                </p>
            </div>

            {{-- Logout --}}
            <div class="border-t-2 border-white/20 p-2 sm:p-5">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                            title="تسجيل الخروج"
                            class="flex w-full flex-col items-center justify-center gap-1 border-2 border-black bg-[#155EEF] px-2 py-3 font-black text-white shadow-[3px_3px_0_#E7FF35] transition-all hover:translate-x-1 hover:translate-y-1 hover:shadow-none sm:flex-row sm:gap-3 sm:shadow-[4px_4px_0_#E7FF35]">
                        <span>↪</span>
                        <span class="hidden text-sm sm:inline">تسجيل الخروج</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content --}}
        <main class="min-w-0 flex-1">

            {{-- Topbar --}}
            <header class="sticky top-0 z-50 isolate border-b-2 border-black bg-[#F7F4ED] px-4 py-4 md:px-8">
                <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">

                    <div>
                        <p class="text-xs font-bold text-gray-500 sm:text-sm">
                            MARKET / لوحة الإدارة
                        </p>

                        <h1 class="mt-1 text-xl font-black sm:text-3xl">
                            لوحة التحكم
                            <span class="text-[#155EEF]">.</span>
                        </h1>
                    </div>

                    {{-- Topbar Actions --}}
                    <div class="flex flex-wrap items-center gap-3">

                        {{-- Back to Store --}}
                        <a href="{{ route('home') }}"
                           title="العودة إلى المتجر"
                           class="inline-flex items-center gap-2 border-2 border-black bg-[#E7FF35] px-3 py-2 text-sm font-black text-black shadow-[3px_3px_0_#111] transition-all hover:translate-x-0.5 hover:translate-y-0.5 hover:shadow-[1px_1px_0_#111]">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-5 w-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2.5">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M15 19l-7-7 7-7" />
                            </svg>

                            <span>العودة إلى المتجر</span>
                        </a>

                        {{-- Search --}}
                        <div class="hidden items-center gap-3 border-2 border-black bg-white px-4 py-2 shadow-[3px_3px_0_#111] sm:flex">
                            <span class="text-gray-500">⌕</span>
                            <input type="search"
                                   placeholder="ابحث هنا..."
                                   class="w-36 border-0 bg-transparent text-sm font-bold outline-none focus:ring-0 md:w-48">
                        </div>

                        {{-- Notifications (Visual Only) --}}
                        <div class="flex h-10 w-10 items-center justify-center border-2 border-black bg-[#E7FF35] text-xl font-black shadow-[3px_3px_0_#111] sm:h-11 sm:w-11">
                            !
                        </div>

                        {{-- Admin Avatar --}}
                        <div class="flex h-10 w-10 items-center justify-center border-2 border-black bg-[#155EEF] text-xl font-black text-white shadow-[3px_3px_0_#111] sm:h-11 sm:w-11">
                            {{ mb_substr(auth()->user()->name, 0, 1) }}
                        </div>

                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <div class="relative z-0 space-y-12 p-4 sm:p-6 md:p-8">

                {{-- Welcome Section --}}
                <section class="relative z-0 scroll-mt-24 overflow-hidden border-2 border-black bg-[#155EEF] p-6 text-white shadow-[5px_5px_0_#111] sm:p-7 md:p-10">

                    <div class="relative z-10 max-w-2xl">
                        <div class="mb-4 inline-flex border-2 border-black bg-[#E7FF35] px-3 py-1 text-xs font-black text-black">
                            ADMINISTRATOR
                        </div>

                        <h2 class="text-2xl font-black leading-tight sm:text-3xl md:text-4xl">
                            مرحباً بعودتك، {{ auth()->user()->name }}!
                        </h2>

                        <p class="mt-4 max-w-xl text-sm font-bold leading-7 text-white/85 md:text-base">
                            إليك نظرة عامة على نشاط منصة MARKET.
                            تابع المنتجات والبائعين والطلبات
                            وأدر عمليات المنصة من مكان واحد.
                        </p>

                        <a href="#pending-products"
                           class="mt-7 inline-flex items-center gap-3 border-2 border-black bg-[#E7FF35] px-4 py-3 text-sm font-black text-black shadow-[4px_4px_0_#111] transition-all hover:translate-x-1 hover:translate-y-1 hover:shadow-none sm:px-5">
                            مراجعة المنتجات المعلقة
                            <span>←</span>
                        </a>
                    </div>

                    <div class="pointer-events-none absolute -left-8 -top-12 text-[180px] font-black leading-none text-white/10 sm:text-[230px]">
                        M
                    </div>

                    <div class="pointer-events-none absolute bottom-5 left-8 h-20 w-20 rotate-12 border-4 border-[#E7FF35]"></div>
                </section>

                {{-- Statistics --}}
                <section class="scroll-mt-24">
                    <div class="mb-7 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="mb-3 text-sm font-black text-[#155EEF]">OVERVIEW</p>
                            <h2 class="text-xl font-black sm:text-2xl">إحصائيات المنصة</h2>
                        </div>

                        <span class="border-2 border-black bg-[#E7FF35] px-3 py-2 text-xs font-black shadow-[3px_3px_0_#111]">
                            إجمالي البيانات
                        </span>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

                        <div class="border-2 border-black bg-white p-5 shadow-[5px_5px_0_#111]">
                            <div class="flex items-center justify-between">
                                <div class="flex h-12 w-12 items-center justify-center border-2 border-black bg-[#E6EBF5] text-2xl">♙</div>
                                <span class="text-xs font-black text-gray-400">USERS</span>
                            </div>
                            <p class="mt-5 text-sm font-bold text-gray-500">إجمالي المستخدمين</p>
                            <p class="mt-1 text-3xl font-black" dir="ltr">{{ number_format($stats['users']) }}</p>
                            <p class="mt-3 text-xs font-bold text-gray-500">جميع الحسابات المسجلة</p>
                        </div>

                        <div class="border-2 border-black bg-[#E7FF35] p-5 shadow-[5px_5px_0_#111]">
                            <div class="flex items-center justify-between">
                                <div class="flex h-12 w-12 items-center justify-center border-2 border-black bg-white text-2xl">▣</div>
                                <span class="text-xs font-black">VENDORS</span>
                            </div>
                            <p class="mt-5 text-sm font-bold">إجمالي البائعين</p>
                            <p class="mt-1 text-3xl font-black" dir="ltr">{{ number_format($stats['vendors']) }}</p>
                            <p class="mt-3 text-xs font-bold">{{ number_format($stats['pending_vendors']) }} بائع بانتظار المراجعة</p>
                        </div>

                        <div class="border-2 border-black bg-[#155EEF] p-5 text-white shadow-[5px_5px_0_#111]">
                            <div class="flex items-center justify-between">
                                <div class="flex h-12 w-12 items-center justify-center border-2 border-black bg-[#E7FF35] text-2xl text-black">▦</div>
                                <span class="text-xs font-black text-white/70">PRODUCTS</span>
                            </div>
                            <p class="mt-5 text-sm font-bold text-white/80">إجمالي المنتجات</p>
                            <p class="mt-1 text-3xl font-black" dir="ltr">{{ number_format($stats['products']) }}</p>
                            <p class="mt-3 text-xs font-bold">{{ number_format($stats['pending_products']) }} منتج بانتظار الموافقة</p>
                        </div>

                        <div class="border-2 border-black bg-white p-5 shadow-[5px_5px_0_#111]">
                            <div class="flex items-center justify-between">
                                <div class="flex h-12 w-12 items-center justify-center border-2 border-black bg-[#F7F4ED] text-2xl">▤</div>
                                <span class="text-xs font-black text-gray-400">ORDERS</span>
                            </div>
                            <p class="mt-5 text-sm font-bold text-gray-500">إجمالي الطلبات</p>
                            <p class="mt-1 text-3xl font-black" dir="ltr">{{ number_format($stats['orders']) }}</p>
                            <p class="mt-3 text-xs font-bold text-gray-500">{{ number_format($stats['pending_orders']) }} طلب بانتظار المعالجة</p>
                        </div>
                    </div>
                </section>

                {{-- Product Moderation --}}
                <section id="pending-products" class="scroll-mt-24">

                    <div class="mb-7 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="mb-3 text-sm font-black text-[#155EEF]">PRODUCT MODERATION</p>
                            <h2 class="text-xl font-black sm:text-2xl">المنتجات بانتظار الموافقة</h2>
                            <p class="mt-3 text-sm font-bold text-gray-500">
                                راجع المنتجات ثم وافق عليها أو ارفضها مع توضيح السبب.
                            </p>
                        </div>

                        <div class="border-2 border-black bg-[#E7FF35] px-4 py-2 font-black shadow-[3px_3px_0_#111]">
                            {{ $stats['pending_products'] }} منتج
                        </div>
                    </div>

                    <div class="overflow-hidden border-2 border-black bg-white shadow-[5px_5px_0_#111]">

                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[1050px] text-right">

                                <thead class="border-b-2 border-black bg-[#111111] text-white">
                                    <tr>
                                        <th class="px-5 py-4 text-sm font-black">المنتج</th>
                                        <th class="px-5 py-4 text-sm font-black">البائع</th>
                                        <th class="px-5 py-4 text-sm font-black">التصنيف</th>
                                        <th class="px-5 py-4 text-sm font-black">السعر</th>
                                        <th class="px-5 py-4 text-sm font-black">الحالة</th>
                                        <th class="px-5 py-4 text-sm font-black">الإجراءات</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y-2 divide-gray-200">

                                    @forelse($pendingProducts as $product)

                                        <tr class="transition-colors hover:bg-[#F7F4ED]">

                                            <td class="px-5 py-4">
                                                <div class="flex items-center gap-3">
                                                    <div class="h-14 w-14 shrink-0 overflow-hidden border-2 border-black bg-[#E6EBF5]">
                                                        @if($product->primaryImage?->image_path)
                                                            <img
                                                                src="{{ asset('storage/' . $product->primaryImage->image_path) }}"
                                                                alt="{{ $product->name }}"
                                                                class="h-full w-full object-cover">
                                                        @else
                                                            <div class="flex h-full items-center justify-center text-2xl">▦</div>
                                                        @endif
                                                    </div>

                                                    <div class="max-w-[200px]">
                                                        <p class="font-black">{{ $product->name }}</p>
                                                        <p class="mt-1 text-xs font-bold text-gray-400">#{{ $product->id }}</p>
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="px-5 py-4">
                                                <p class="font-bold">
                                                    {{ $product->vendorProfile?->store_name ?? 'غير معروف' }}
                                                </p>
                                            </td>

                                            <td class="px-5 py-4">
                                                <span class="text-sm font-bold">
                                                    {{ $product->category?->name ?? 'بدون تصنيف' }}
                                                </span>
                                            </td>

                                            <td class="px-5 py-4">
                                                <p class="font-black" dir="ltr">
                                                    {{ number_format((float) $product->price, 2) }}
                                                </p>
                                                <p class="text-xs font-bold text-gray-400">TND</p>
                                            </td>

                                            <td class="px-5 py-4">
                                                <span class="inline-flex border-2 border-black bg-[#E7FF35] px-3 py-1 text-xs font-black">
                                                    قيد المراجعة
                                                </span>
                                            </td>

                                            <td class="px-5 py-4">
                                                <div class="flex items-center gap-2">

                                                    <button type="button"
                                                            onclick="openApproveModal('{{ $product->id }}', @js($product->name))"
                                                            class="whitespace-nowrap border-2 border-black bg-[#155EEF] px-3 py-2 text-xs font-black text-white shadow-[3px_3px_0_#111] transition-all hover:translate-x-1 hover:translate-y-1 hover:shadow-none">
                                                        ✓ موافقة
                                                    </button>

                                                    <button type="button"
                                                            onclick="openRejectModal('{{ $product->id }}', @js($product->name))"
                                                            class="whitespace-nowrap border-2 border-black bg-[#FCA5A5] px-3 py-2 text-xs font-black text-black shadow-[3px_3px_0_#111] transition-all hover:translate-x-1 hover:translate-y-1 hover:shadow-none">
                                                        ✕ رفض
                                                    </button>

                                                </div>
                                            </td>

                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="6" class="px-5 py-12 text-center">
                                                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center border-2 border-black bg-[#E7FF35] text-3xl shadow-[3px_3px_0_#111]">
                                                    ✓
                                                </div>

                                                <p class="text-lg font-black">لا توجد منتجات معلقة</p>
                                                <p class="mt-2 text-sm font-bold text-gray-500">
                                                    جميع المنتجات تمت مراجعتها حالياً.
                                                </p>
                                            </td>
                                        </tr>

                                    @endforelse

                                </tbody>
                            </table>
                        </div>

                        <div class="border-t-2 border-black bg-[#F7F4ED] px-5 py-4">
                            <p class="text-xs font-bold text-gray-500">
                                يتم عرض آخر 5 منتجات بانتظار المراجعة.
                            </p>
                        </div>
                    </div>
                </section>

                {{-- Recent Orders --}}
                <section id="orders" class="scroll-mt-24">

                    <div class="mb-6 flex items-center justify-between">
                        <div>
                            <p class="mb-3 text-xs font-black text-[#155EEF]">RECENT ORDERS</p>
                            <h2 class="text-xl font-black">أحدث الطلبات</h2>
                        </div>

                        <span class="border-2 border-black bg-[#E7FF35] px-3 py-2 text-xs font-black">
                            {{ $stats['orders'] }} طلب
                        </span>
                    </div>

                    <div class="border-2 border-black bg-white shadow-[5px_5px_0_#111]">
                        @forelse($recentOrders as $order)
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b-2 border-gray-200 p-5 last:border-0">

                                <div class="flex items-center gap-3">
                                    <div class="flex h-11 w-11 items-center justify-center border-2 border-black bg-[#E6EBF5] text-xl">
                                        ▤
                                    </div>

                                    <div>
                                        <p class="font-black">#{{ $order->order_number }}</p>
                                        <p class="mt-1 text-xs font-bold text-gray-500">
                                            {{ $order->user?->name ?? 'مستخدم غير معروف' }}
                                        </p>
                                    </div>
                                </div>

                                <div class="text-left">
                                    <p class="font-black" dir="ltr">
                                        {{ number_format((float) $order->total, 2) }} TND
                                    </p>

                                    <span class="mt-1 inline-block border border-black px-2 py-1 text-xs font-black
                                        {{ $order->status === 'confirmed'
                                            ? 'bg-[#E7FF35]'
                                            : ($order->status === 'cancelled' ? 'bg-red-200' : 'bg-[#E6EBF5]') }}">

                                        @switch($order->status)
                                            @case('pending')
                                                قيد الانتظار
                                                @break
                                            @case('confirmed')
                                                مؤكد
                                                @break
                                            @case('cancelled')
                                                ملغي
                                                @break
                                            @case('delivered')
                                                تم التسليم
                                                @break
                                            @default
                                                {{ $order->status }}
                                        @endswitch
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="p-10 text-center">
                                <p class="font-black">لا توجد طلبات حتى الآن</p>
                            </div>
                        @endforelse
                    </div>
                </section>

                {{-- User and Vendor Management --}}
                <section id="users" class="scroll-mt-24">

                    <div class="mb-7 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="mb-3 text-xs font-black text-[#155EEF]">USER MANAGEMENT</p>
                            <h2 class="text-xl font-black sm:text-2xl">إدارة المستخدمين والبائعين</h2>
                            <p class="mt-3 text-sm font-bold text-gray-500">
                                يمكنك ترقية أي مستخدم إلى بائع أو إيقاف صلاحية البيع وإعادة تفعيلها.
                            </p>
                        </div>

                        <span class="border-2 border-black bg-[#E7FF35] px-4 py-2 text-xs font-black shadow-[3px_3px_0_#111]">
                            {{ $stats['users'] }} مستخدم
                        </span>
                    </div>

                    <div class="overflow-hidden border-2 border-black bg-white shadow-[5px_5px_0_#111]">

                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[850px] text-right">

                                <thead class="border-b-2 border-black bg-[#111111] text-white">
                                    <tr>
                                        <th class="px-5 py-4 text-sm font-black">المستخدم</th>
                                        <th class="px-5 py-4 text-sm font-black">البريد الإلكتروني</th>
                                        <th class="px-5 py-4 text-sm font-black">نوع الحساب</th>
                                        <th class="px-5 py-4 text-sm font-black">حالة البيع</th>
                                        <th class="px-5 py-4 text-sm font-black">الإجراءات</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y-2 divide-gray-200">

                                    @forelse($users as $user)

                                        @php
                                            $vendorStatus = $user->vendorProfile?->status;
                                        @endphp

                                        <tr class="transition-colors hover:bg-[#F7F4ED]">

                                            <td class="px-5 py-4">
                                                <div class="flex items-center gap-3">
                                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center border-2 border-black bg-[#155EEF] text-lg font-black text-white">
                                                        {{ mb_substr($user->name, 0, 1) }}
                                                    </div>

                                                    <div>
                                                        <p class="font-black">{{ $user->name }}</p>
                                                        <p class="mt-1 text-xs font-bold text-gray-400">
                                                            #{{ $user->id }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="px-5 py-4">
                                                <p class="text-sm font-bold" dir="ltr">
                                                    {{ $user->email }}
                                                </p>
                                            </td>

                                            <td class="px-5 py-4">
                                                @if($user->is_admin)
                                                    <span class="inline-flex border-2 border-black bg-[#155EEF] px-3 py-1 text-xs font-black text-white">
                                                        مدير النظام
                                                    </span>
                                                @elseif($user->vendorProfile)
                                                    <span class="inline-flex border-2 border-black bg-[#E7FF35] px-3 py-1 text-xs font-black">
                                                        بائع
                                                    </span>
                                                @else
                                                    <span class="inline-flex border-2 border-black bg-[#E6EBF5] px-3 py-1 text-xs font-black">
                                                        مستخدم عادي
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="px-5 py-4">
                                                @if($user->is_admin)
                                                    <span class="text-xs font-bold text-gray-400">غير قابل للتطبيق</span>

                                                @elseif($vendorStatus === 'approved')
                                                    <span class="inline-flex border-2 border-black bg-[#E7FF35] px-3 py-1 text-xs font-black">
                                                        معتمد
                                                    </span>

                                                @elseif($vendorStatus === 'suspended')
                                                    <span class="inline-flex border-2 border-black bg-red-200 px-3 py-1 text-xs font-black">
                                                        موقوف
                                                    </span>

                                                @elseif($vendorStatus)
                                                    <span class="inline-flex border-2 border-black bg-[#E6EBF5] px-3 py-1 text-xs font-black">
                                                        {{ $vendorStatus }}
                                                    </span>

                                                @else
                                                    <span class="text-xs font-bold text-gray-400">ليس بائعاً</span>
                                                @endif
                                            </td>

                                            <td class="px-5 py-4">
                                                @if(!$user->is_admin)

                                                    <div class="flex flex-wrap items-center gap-2">

                                                        @if($vendorStatus !== 'approved')
                                                            <button
                                                                type="button"
                                                                onclick="openVendorAction('promote', @js($user->id), @js($user->name))"
                                                                class="whitespace-nowrap border-2 border-black bg-[#155EEF] px-3 py-2 text-xs font-black text-white shadow-[3px_3px_0_#111] transition-all hover:translate-x-1 hover:translate-y-1 hover:shadow-none">

                                                                {{ $user->vendorProfile ? '↻ إعادة التفعيل' : '+ ترقية إلى بائع' }}
                                                            </button>
                                                        @endif

                                                        @if($vendorStatus === 'approved')
                                                            <button
                                                                type="button"
                                                                onclick="openVendorAction('revoke', @js($user->id), @js($user->name))"
                                                                class="whitespace-nowrap border-2 border-black bg-red-200 px-3 py-2 text-xs font-black text-black shadow-[3px_3px_0_#111] transition-all hover:translate-x-1 hover:translate-y-1 hover:shadow-none">
                                                                ✕ إيقاف البيع
                                                            </button>
                                                        @endif

                                                    </div>

                                                @else
                                                    <span class="text-xs font-bold text-gray-400">
                                                        لا يمكن تعديل حساب المدير
                                                    </span>
                                                @endif
                                            </td>

                                        </tr>

                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-5 py-12 text-center">
                                                <p class="text-lg font-black">لا يوجد مستخدمون</p>
                                            </td>
                                        </tr>
                                    @endforelse

                                </tbody>
                            </table>
                        </div>

                        <div class="flex flex-col justify-between gap-4 border-t-2 border-black bg-[#F7F4ED] px-5 py-4 sm:flex-row sm:items-center">

                            <p class="text-xs font-bold text-gray-500">
                                عرض {{ $users->firstItem() ?? 0 }} إلى {{ $users->lastItem() ?? 0 }}
                                من أصل {{ $users->total() }} مستخدم
                            </p>

                            <div>
                                {{ $users->withQueryString()->fragment('users')->links() }}
                            </div>

                        </div>

                    </div>
                </section>

                {{-- Platform Summary --}}
                <section id="categories" class="scroll-mt-24">
                    <div class="mb-7">
                        <p class="mb-3 text-xs font-black text-[#155EEF]">PLATFORM SUMMARY</p>
                        <h2 class="text-2xl font-black">ملخص حالة المنصة</h2>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">

                        <div class="border-2 border-black bg-white p-5 shadow-[4px_4px_0_#111]">
                            <p class="text-sm font-bold text-gray-500">المنتجات المعتمدة</p>
                            <p class="mt-3 text-3xl font-black">{{ number_format($stats['approved_products']) }}</p>
                            <div class="mt-4 h-2 border border-black bg-gray-200">
                                <div class="h-full bg-[#155EEF]"
                                     style="width: {{ $stats['products'] > 0 ? ($stats['approved_products'] / $stats['products']) * 100 : 0 }}%">
                                </div>
                            </div>
                        </div>

                        <div class="border-2 border-black bg-white p-5 shadow-[4px_4px_0_#111]">
                            <p class="text-sm font-bold text-gray-500">المنتجات المرفوضة</p>
                            <p class="mt-3 text-3xl font-black">{{ number_format($stats['rejected_products']) }}</p>
                            <p class="mt-4 text-xs font-bold text-gray-400">إجمالي المنتجات التي تم رفضها</p>
                        </div>

                        <div class="border-2 border-black bg-white p-5 shadow-[4px_4px_0_#111]">
                            <p class="text-sm font-bold text-gray-500">الطلبات المؤكدة</p>
                            <p class="mt-3 text-3xl font-black">{{ number_format($stats['confirmed_orders']) }}</p>
                            <p class="mt-4 text-xs font-bold text-gray-400">طلبات تم تأكيدها</p>
                        </div>

                        <div class="border-2 border-black bg-white p-5 shadow-[4px_4px_0_#111]">
                            <p class="text-sm font-bold text-gray-500">الطلبات الملغاة</p>
                            <p class="mt-3 text-3xl font-black">{{ number_format($stats['cancelled_orders']) }}</p>
                            <p class="mt-4 text-xs font-bold text-gray-400">إجمالي الطلبات الملغاة</p>
                        </div>

                    </div>
                </section>

                {{-- Footer --}}
                <footer class="border-t-2 border-black pt-7">
                    <div class="flex flex-col justify-between gap-3 text-sm font-bold text-gray-500 sm:flex-row sm:items-center">
                        <p>© {{ date('Y') }} MARKET. جميع الحقوق محفوظة.</p>
                        <p>
                            لوحة إدارة MARKET
                            <span class="text-[#155EEF]">●</span>
                            الإصدار الأول
                        </p>
                    </div>
                </footer>

            </div>
        </main>
    </div>
</div>

{{-- Approve Product Modal --}}
<div id="approve-modal"
     class="fixed inset-0 z-[110] hidden items-center justify-center bg-black/70 px-4 py-6">

    <div class="w-full max-w-lg border-2 border-black bg-[#F7F4ED] shadow-[8px_8px_0_#E7FF35]">

        <div class="flex items-center justify-between border-b-2 border-black bg-[#111111] px-5 py-4 text-white">

            <h3 class="text-lg font-black">
                الموافقة على المنتج
            </h3>

            <button type="button"
                    onclick="closeApproveModal()"
                    class="flex h-9 w-9 items-center justify-center border-2 border-white bg-[#E7FF35] text-xl font-black text-black hover:bg-red-300">
                ×
            </button>

        </div>

        <form id="approve-form"
              action="{{ route('admin.products.approve', ['product' => '__PRODUCT__']) }}"
              method="POST"
              class="p-5">

            @csrf

            <div class="mb-5 flex h-16 w-16 items-center justify-center border-2 border-black bg-[#E7FF35] text-3xl font-black shadow-[3px_3px_0_#111]">
                ✓
            </div>

            <p class="mb-3 text-sm font-bold text-gray-600">
                هل أنت متأكد من الموافقة على المنتج التالي؟
            </p>

            <p id="approve-product-name"
               class="mb-5 border-2 border-black bg-white p-3 font-black">
            </p>

            <p class="text-sm font-bold leading-7 text-gray-600">
                بعد الموافقة، سيصبح المنتج معتمداً ومؤهلاً للظهور في المتجر.
            </p>

            <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row">

                <button type="button"
                        onclick="closeApproveModal()"
                        class="flex-1 border-2 border-black bg-white px-4 py-3 font-black shadow-[3px_3px_0_#111] hover:bg-gray-100">
                    إلغاء
                </button>

                <button type="submit"
                        class="flex-1 border-2 border-black bg-[#155EEF] px-4 py-3 font-black text-white shadow-[3px_3px_0_#111] transition-all hover:translate-x-1 hover:translate-y-1 hover:shadow-none">
                    ✓ تأكيد الموافقة
                </button>

            </div>

        </form>
    </div>
</div>

{{-- Reject Product Modal --}}
<div id="reject-modal"
     class="fixed inset-0 z-[110] hidden items-center justify-center bg-black/70 px-4 py-6">

    <div class="w-full max-w-lg border-2 border-black bg-[#F7F4ED] shadow-[8px_8px_0_#FCA5A5]">

        <div class="flex items-center justify-between border-b-2 border-black bg-[#111111] px-5 py-4 text-white">

            <h3 class="text-lg font-black">
                رفض المنتج
            </h3>

            <button type="button"
                    onclick="closeRejectModal()"
                    class="flex h-9 w-9 items-center justify-center border-2 border-white bg-[#FCA5A5] text-xl font-black text-black">
                ×
            </button>

        </div>

        <form id="reject-form"
              action="{{ route('admin.products.reject', ['product' => '__PRODUCT__']) }}"
              method="POST"
              class="p-5">

            @csrf

            <div class="mb-5 flex h-16 w-16 items-center justify-center border-2 border-black bg-red-200 text-3xl font-black shadow-[3px_3px_0_#111]">
                !
            </div>

            <p class="mb-3 text-sm font-bold text-gray-600">
                هل أنت متأكد من رفض المنتج التالي؟
            </p>

            <p id="reject-product-name"
               class="mb-5 border-2 border-black bg-white p-3 font-black">
            </p>

            <label for="rejection_reason" class="mb-2 block text-sm font-black">
                سبب الرفض
            </label>

            <textarea
                id="rejection_reason"
                name="rejection_reason"
                rows="4"
                minlength="10"
                maxlength="2000"
                required
                placeholder="اكتب سبب رفض المنتج..."
                class="w-full border-2 border-black bg-white p-3 text-sm font-bold outline-none focus:ring-2 focus:ring-[#155EEF]"></textarea>

            <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row">

                <button type="button"
                        onclick="closeRejectModal()"
                        class="flex-1 border-2 border-black bg-white px-4 py-3 font-black shadow-[3px_3px_0_#111]">
                    إلغاء
                </button>

                <button type="submit"
                        class="flex-1 border-2 border-black bg-red-200 px-4 py-3 font-black text-black shadow-[3px_3px_0_#111]">
                    ✕ تأكيد الرفض
                </button>

            </div>

        </form>
    </div>
</div>

{{-- Vendor Action Confirmation Modal --}}
<div id="vendor-action-modal"
     class="fixed inset-0 z-[120] hidden items-center justify-center bg-black/70 px-4 py-6">

    <div class="w-full max-w-lg border-2 border-black bg-[#F7F4ED] shadow-[8px_8px_0_#E7FF35]">

        <div class="flex items-center justify-between border-b-2 border-black bg-[#111111] px-5 py-4 text-white">

            <h3 id="vendor-action-title" class="text-lg font-black">
                تأكيد العملية
            </h3>

            <button type="button"
                    onclick="closeVendorActionModal()"
                    class="flex h-9 w-9 items-center justify-center border-2 border-white bg-[#E7FF35] text-xl font-black text-black">
                ×
            </button>

        </div>

        <form id="vendor-action-form" method="POST" class="p-5">

            @csrf

            <div id="vendor-action-icon"
                 class="mb-5 flex h-16 w-16 items-center justify-center border-2 border-black bg-[#E7FF35] text-3xl font-black shadow-[3px_3px_0_#111]">
                ✓
            </div>

            <p id="vendor-action-message" class="mb-3 text-sm font-bold leading-7 text-gray-600"></p>

            <p id="vendor-action-user-name"
               class="mb-5 border-2 border-black bg-white p-3 font-black">
            </p>

            <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row">

                <button type="button"
                        onclick="closeVendorActionModal()"
                        class="flex-1 border-2 border-black bg-white px-4 py-3 font-black shadow-[3px_3px_0_#111]">
                    إلغاء
                </button>

                <button id="vendor-action-submit"
                        type="submit"
                        class="flex-1 border-2 border-black bg-[#155EEF] px-4 py-3 font-black text-white shadow-[3px_3px_0_#111]">
                    تأكيد
                </button>

            </div>

        </form>
    </div>
</div>

<script>
    // ==========================================
    // Approve Product Modal
    // ==========================================

    const approveModal = document.getElementById('approve-modal');
    const approveForm = document.getElementById('approve-form');
    const approveProductName = document.getElementById('approve-product-name');

    const approveActionTemplate = @js(route('admin.products.approve', ['product' => '__PRODUCT__']));

    function openApproveModal(productId, productName) {
        approveForm.action = approveActionTemplate.replace('__PRODUCT__', productId);

        approveProductName.textContent = productName;

        approveModal.classList.remove('hidden');
        approveModal.classList.add('flex');

        document.body.classList.add('overflow-hidden');
    }

    function closeApproveModal() {
        approveModal.classList.add('hidden');
        approveModal.classList.remove('flex');

        document.body.classList.remove('overflow-hidden');
    }


    // ==========================================
    // Reject Product Modal
    // ==========================================

    const rejectModal = document.getElementById('reject-modal');
    const rejectForm = document.getElementById('reject-form');
    const rejectProductName = document.getElementById('reject-product-name');
    const rejectionReason = document.getElementById('rejection_reason');

    const rejectActionTemplate = @js(route('admin.products.reject', ['product' => '__PRODUCT__']));

    function openRejectModal(productId, productName) {
        rejectForm.action = rejectActionTemplate.replace('__PRODUCT__', productId);

        rejectProductName.textContent = productName;
        rejectionReason.value = '';

        rejectModal.classList.remove('hidden');
        rejectModal.classList.add('flex');

        document.body.classList.add('overflow-hidden');

        setTimeout(() => rejectionReason.focus(), 100);
    }

    function closeRejectModal() {
        rejectModal.classList.add('hidden');
        rejectModal.classList.remove('flex');

        document.body.classList.remove('overflow-hidden');
    }


    // ==========================================
    // Vendor Promotion / Revocation Modal
    // ==========================================

    const vendorActionModal = document.getElementById('vendor-action-modal');
    const vendorActionForm = document.getElementById('vendor-action-form');
    const vendorActionTitle = document.getElementById('vendor-action-title');
    const vendorActionIcon = document.getElementById('vendor-action-icon');
    const vendorActionMessage = document.getElementById('vendor-action-message');
    const vendorActionUserName = document.getElementById('vendor-action-user-name');
    const vendorActionSubmit = document.getElementById('vendor-action-submit');

    const vendorPromoteActionTemplate = @js(route('admin.users.promote', ['user' => '__USER__']));
    const vendorRevokeActionTemplate = @js(route('admin.users.revoke-vendor', ['user' => '__USER__']));

    function openVendorAction(action, userId, userName) {

        const isPromote = action === 'promote';

        vendorActionForm.action = (
            isPromote
                ? vendorPromoteActionTemplate
                : vendorRevokeActionTemplate
        ).replace('__USER__', userId);

        vendorActionTitle.textContent = isPromote
            ? 'ترقية المستخدم إلى بائع'
            : 'إيقاف صلاحية البائع';

        vendorActionIcon.textContent = isPromote ? '✓' : '!';

        vendorActionIcon.className = isPromote
            ? 'mb-5 flex h-16 w-16 items-center justify-center border-2 border-black bg-[#E7FF35] text-3xl font-black shadow-[3px_3px_0_#111]'
            : 'mb-5 flex h-16 w-16 items-center justify-center border-2 border-black bg-red-200 text-3xl font-black shadow-[3px_3px_0_#111]';

        vendorActionMessage.textContent = isPromote
            ? 'هل أنت متأكد من منح هذا المستخدم صلاحية البيع؟ سيتم إنشاء متجر جديد أو إعادة تفعيل متجره السابق.'
            : 'هل أنت متأكد من إيقاف صلاحية البيع لهذا المستخدم؟ ستبقى بيانات المتجر والمنتجات والطلبات محفوظة.';

        vendorActionUserName.textContent = userName;

        vendorActionSubmit.textContent = isPromote
            ? '✓ تأكيد الترقية'
            : 'تأكيد إيقاف البيع';

        vendorActionSubmit.className = isPromote
            ? 'flex-1 border-2 border-black bg-[#155EEF] px-4 py-3 font-black text-white shadow-[3px_3px_0_#111]'
            : 'flex-1 border-2 border-black bg-red-200 px-4 py-3 font-black text-black shadow-[3px_3px_0_#111]';

        vendorActionModal.classList.remove('hidden');
        vendorActionModal.classList.add('flex');

        document.body.classList.add('overflow-hidden');
    }

    function closeVendorActionModal() {
        vendorActionModal.classList.add('hidden');
        vendorActionModal.classList.remove('flex');

        document.body.classList.remove('overflow-hidden');
    }


    // ==========================================
    // Close Modals When Clicking Outside
    // ==========================================

    approveModal.addEventListener('click', function (event) {
        if (event.target === approveModal) {
            closeApproveModal();
        }
    });

    rejectModal.addEventListener('click', function (event) {
        if (event.target === rejectModal) {
            closeRejectModal();
        }
    });

    vendorActionModal.addEventListener('click', function (event) {
        if (event.target === vendorActionModal) {
            closeVendorActionModal();
        }
    });


    // ==========================================
    // Close Modals With Escape
    // ==========================================

    document.addEventListener('keydown', function (event) {

        if (event.key !== 'Escape') {
            return;
        }

        if (!approveModal.classList.contains('hidden')) {
            closeApproveModal();
        }

        if (!rejectModal.classList.contains('hidden')) {
            closeRejectModal();
        }

        if (!vendorActionModal.classList.contains('hidden')) {
            closeVendorActionModal();
        }
    });
</script>

@endsection
