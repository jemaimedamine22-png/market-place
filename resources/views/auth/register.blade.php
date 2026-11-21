
@extends('layouts.app')

@section('title', 'إنشاء حساب - MARKET')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-10 bg-[#F7F4ED]">

    <div class="w-full max-w-md">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="flex items-center justify-center gap-3 mb-8">
            <span class="text-4xl font-black tracking-tight">MARKET</span>
            <span class="w-12 h-12 flex items-center justify-center
                         bg-[#155EEF] text-white border-2 border-black
                         text-2xl font-black shadow-[3px_3px_0_#111]">
                M
            </span>
        </a>

        {{-- Register Card --}}
        <div class="bg-white border-2 border-black shadow-[6px_6px_0_#111] p-7 md:p-9">

            <div class="mb-7">
                <span class="inline-block bg-[#E7FF35] border-2 border-black
                             px-3 py-1 text-xs font-black mb-4">
                    JOIN MARKET
                </span>

                <h1 class="text-3xl font-black">إنشاء حساب جديد</h1>

                <p class="text-gray-500 mt-2 font-medium">
                    أنشئ حسابك وابدأ تجربة التسوق معنا.
                </p>
            </div>

            <form action="{{ route('register.store') }}" method="POST" class="space-y-5">
                @csrf

                {{-- Name --}}
                <div>
                    <label for="name" class="block font-black text-sm mb-2">
                        الاسم الكامل
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autocomplete="name"
                        placeholder="أدخل اسمك الكامل"
                        class="w-full border-2 border-black px-4 py-3
                               outline-none focus:ring-2 focus:ring-[#155EEF]
                               font-medium"
                    >

                    @error('name')
                        <p class="text-red-600 text-sm font-bold mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block font-black text-sm mb-2">
                        البريد الإلكتروني
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        placeholder="example@email.com"
                        dir="ltr"
                        class="w-full border-2 border-black px-4 py-3
                               outline-none focus:ring-2 focus:ring-[#155EEF]
                               font-medium text-left"
                    >

                    @error('email')
                        <p class="text-red-600 text-sm font-bold mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="block font-black text-sm mb-2">
                        كلمة المرور
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        placeholder="8 أحرف على الأقل"
                        class="w-full border-2 border-black px-4 py-3
                               outline-none focus:ring-2 focus:ring-[#155EEF]
                               font-medium"
                    >

                    @error('password')
                        <p class="text-red-600 text-sm font-bold mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Confirm Password --}}
                <div>
                    <label for="password_confirmation" class="block font-black text-sm mb-2">
                        تأكيد كلمة المرور
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        placeholder="أعد كتابة كلمة المرور"
                        class="w-full border-2 border-black px-4 py-3
                               outline-none focus:ring-2 focus:ring-[#155EEF]
                               font-medium"
                    >
                </div>

                {{-- Submit --}}
                <button
                    type="submit"
                    class="w-full bg-[#155EEF] text-white border-2 border-black
                           px-5 py-4 font-black text-lg
                           shadow-[4px_4px_0_#111]
                           hover:translate-x-1 hover:translate-y-1
                           hover:shadow-none transition-all">
                    إنشاء الحساب
                </button>
            </form>

            <div class="border-t-2 border-black mt-7 pt-6 text-center">
                <p class="font-medium text-gray-600">
                    لديك حساب بالفعل؟
                    <a href="{{ route('login') }}"
                       class="font-black text-[#155EEF] underline underline-offset-4">
                        تسجيل الدخول
                    </a>
                </p>
            </div>

        </div>

        <p class="text-center text-xs text-gray-500 font-bold mt-7">
            © {{ date('Y') }} MARKET. جميع الحقوق محفوظة.
        </p>

    </div>
</div>
@endsection
