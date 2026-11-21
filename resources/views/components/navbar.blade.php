
{{-- Announcement Bar --}}
<div class="bg-[#155EEF] border-b-2 border-black text-white px-4 py-2 text-center text-sm font-bold">
    <p>🚚 تسوّق الآن واستمتع بعروض مميزة وشحن سريع!</p>
</div>

{{-- Main Navbar --}}
<header class="bg-[#F7F4ED] border-b-2 border-black">

    <div class="max-w-7xl mx-auto px-4">

        <div class="flex flex-wrap items-center justify-between gap-4">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2 shrink-0">
                <span class="text-3xl font-black tracking-tight">
                    MARKET
                </span>

                <span class="bg-[#155EEF] text-white border-2 border-black
                             w-10 h-10 flex items-center justify-center
                             text-xl font-black shadow-[3px_3px_0_#111]">
                    M
                </span>
            </a>

            {{-- Search --}}
            <form action="#" method="GET"
                  class="order-3 md:order-2 w-full md:w-auto md:flex-1 md:max-w-xl">

                <div class="flex border-2 border-black bg-white
                            shadow-[3px_3px_0_#111]">

                    <input
                        type="search"
                        name="search"
                        placeholder="ابحث عن منتج أو متجر..."
                        class="w-full min-w-0 bg-transparent px-4 py-3
                               outline-none text-sm font-medium
                               placeholder:text-gray-500"
                    >

                    <button type="submit"
                            class="bg-[#155EEF] text-white px-5
                                   border-r-2 border-black font-bold
                                   hover:bg-[#104bc4] transition-colors">
                        بحث
                    </button>

                </div>
            </form>

            {{-- Actions --}}
            <div class="order-2 md:order-3 flex items-center gap-2">

                @auth

                    {{-- My Orders --}}
                    <a href="{{ route('orders.index') }}"
                       class="hidden sm:flex items-center gap-2
                              bg-[#E6EBF5] border-2 border-black
                              px-3 py-2 font-black text-sm
                              shadow-[3px_3px_0_#111]
                              hover:translate-x-0.5 hover:translate-y-0.5
                              hover:shadow-[1px_1px_0_#111]
                              transition-all">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             width="19" height="19" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="2.5" stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M8 6h13"/>
                            <path d="M8 12h13"/>
                            <path d="M8 18h13"/>
                            <path d="M3 6h.01"/>
                            <path d="M3 12h.01"/>
                            <path d="M3 18h.01"/>
                        </svg>

                        <span>طلباتي</span>
                    </a>

                    {{-- Admin Dashboard Button --}}
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                           class="hidden sm:flex items-center gap-2
                                  bg-[#155EEF] text-white border-2 border-black
                                  px-3 py-2 font-black text-sm
                                  shadow-[3px_3px_0_#111]
                                  hover:translate-x-0.5 hover:translate-y-0.5
                                  hover:shadow-[1px_1px_0_#111]
                                  transition-all">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 width="19" height="19" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor"
                                 stroke-width="2.5" stroke-linecap="round"
                                 stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="7"/>
                                <rect x="14" y="3" width="7" height="7"/>
                                <rect x="14" y="14" width="7" height="7"/>
                                <rect x="3" y="14" width="7" height="7"/>
                            </svg>

                            <span>لوحة الإدارة</span>
                        </a>
                    @endif

                    {{-- User Account Button --}}
                    @php
                        $user = auth()->user();

                        if ($user->isAdmin()) {
                            $accountUrl = route('admin.dashboard');
                        } elseif ($user->vendorProfile?->status === 'approved') {
                            $accountUrl = route('vendor.dashboard');
                        } else {
                            $accountUrl = route('home');
                        }
                    @endphp

                    <a href="{{ $accountUrl }}"
                       class="hidden sm:flex items-center gap-2
                              bg-[#E7FF35] border-2 border-black
                              px-3 py-2 font-black text-sm
                              shadow-[3px_3px_0_#111]
                              hover:translate-x-0.5 hover:translate-y-0.5
                              hover:shadow-[1px_1px_0_#111]
                              transition-all">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             width="19" height="19" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="2.5" stroke-linecap="round"
                             stroke-linejoin="round">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                        </svg>

                        <span>{{ $user->name }}</span>
                    </a>

                    {{-- Logout Button --}}
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit"
                                class="hidden sm:flex items-center justify-center
                                       border-2 border-black bg-white px-3 py-2
                                       font-bold text-sm shadow-[2px_2px_0_#111]
                                       hover:bg-red-100 transition-colors">
                            تسجيل الخروج
                        </button>
                    </form>

                @else

                    {{-- Login Button --}}
                    <a href="{{ route('login') }}"
                       class="hidden sm:flex items-center justify-center
                              border-2 border-black bg-white px-3 py-2
                              font-bold text-sm shadow-[2px_2px_0_#111]
                              hover:bg-[#E6EBF5] transition-colors">
                        تسجيل الدخول
                    </a>

                    {{-- Register Button --}}
                    <a href="{{ route('register') }}"
                       class="hidden sm:flex items-center justify-center
                              border-2 border-black bg-[#155EEF] text-white px-3 py-2
                              font-bold text-sm shadow-[2px_2px_0_#111]
                              hover:bg-[#104bc4] transition-colors">
                        إنشاء حساب
                    </a>

                @endauth

                {{-- Favorites --}}
                <a href="#"
                   aria-label="المفضلة"
                   class="relative flex items-center justify-center
                          w-11 h-11 border-2 border-black bg-white
                          shadow-[2px_2px_0_#111]
                          hover:bg-[#E6EBF5] transition-colors">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="21" height="21" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="2.5" stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8z"/>
                    </svg>

                </a>

                {{-- Cart --}}
                <a href="{{ route('cart.index') }}"
                   aria-label="سلة المشتريات"
                   class="relative flex items-center justify-center
                          w-11 h-11 border-2 border-black bg-[#E7FF35]
                          shadow-[2px_2px_0_#111]
                          hover:bg-[#d8f020] transition-colors">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="21" height="21" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="2.5" stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M3 3h2l2.4 12.4a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 2-1.6L22 8H6"/>
                        <circle cx="10" cy="21" r="1"/>
                        <circle cx="19" cy="21" r="1"/>
                    </svg>

                    <span class="absolute -top-2 -left-2 bg-[#155EEF]
                                 text-white border-2 border-black
                                 min-w-5 h-5 px-1 text-xs flex items-center
                                 justify-center font-bold">
                        @auth
                            {{ auth()->user()->cart?->items()->sum('quantity') ?? 0 }}
                        @else
                            0
                        @endauth
                    </span>

                </a>

            </div>

        </div>

    </div>

    {{-- Categories Navigation --}}
    <nav class="border-t-2 border-black bg-white">

        <div class="max-w-7xl mx-auto px-4">

            <div class="flex items-center gap-2 overflow-x-auto py-3
                        whitespace-nowrap text-sm font-bold">

                <a href="#"
                   class="bg-[#155EEF] text-white border-2 border-black
                          px-4 py-2 shadow-[2px_2px_0_#111]">
                    جميع التصنيفات
                </a>

                <a href="#" class="px-3 py-2 hover:bg-[#E6EBF5]">الإلكترونيات</a>
                <a href="#" class="px-3 py-2 hover:bg-[#E6EBF5]">الأزياء</a>
                <a href="#" class="px-3 py-2 hover:bg-[#E6EBF5]">المنزل</a>
                <a href="#" class="px-3 py-2 hover:bg-[#E6EBF5]">الجمال</a>
                <a href="#" class="px-3 py-2 hover:bg-[#E6EBF5]">الرياضة</a>
                <a href="#" class="px-3 py-2 hover:bg-[#E6EBF5]">الكتب</a>
                <a href="#" class="px-3 py-2 hover:bg-[#E6EBF5]">الألعاب</a>

            </div>

        </div>

    </nav>

</header>

