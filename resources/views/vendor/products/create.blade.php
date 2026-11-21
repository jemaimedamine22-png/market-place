@extends('layouts.app')

@section('title', 'إضافة منتج جديد - MARKET')

@section('content')

@include('components.navbar')

<main class="max-w-5xl mx-auto px-4 py-10">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center
                justify-between gap-5 mb-8">

        <div>
            <p class="text-[#155EEF] font-black text-sm mb-2">
                إدارة المنتجات
            </p>

            <h1 class="text-3xl font-black text-[#111111]">
                إضافة منتج جديد
            </h1>

            <p class="text-gray-600 mt-2">
                أضف تفاصيل منتجك ليكون جاهزاً للمراجعة والنشر.
            </p>
        </div>

        <a href="{{ route('vendor.dashboard') }}"
           class="inline-flex items-center justify-center
                  border-2 border-black bg-[#F7F4ED]
                  px-5 py-3 font-black
                  shadow-[4px_4px_0px_#111111]
                  hover:translate-x-1 hover:translate-y-1
                  hover:shadow-none transition-all">
            ← العودة للوحة التحكم
        </a>

    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="bg-red-100 border-2 border-black
                    p-5 mb-8 shadow-[4px_4px_0px_#111111]">

            <h3 class="font-black text-red-700 mb-3">
                يرجى تصحيح الأخطاء التالية:
            </h3>

            <ul class="list-disc pr-5 space-y-1 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif

    {{-- Product Form --}}
    <form action="{{ route('vendor.products.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white border-2 border-black
                 shadow-[6px_6px_0px_#111111]">

        @csrf

        {{-- Section Header --}}
        <div class="bg-[#155EEF] text-white
                    border-b-2 border-black px-6 py-5">

            <h2 class="text-xl font-black">
                معلومات المنتج
            </h2>

            <p class="text-sm mt-1 text-blue-100">
                أدخل المعلومات الأساسية للمنتج.
            </p>

        </div>

        <div class="p-6 md:p-8 space-y-7">

            {{-- Product Name --}}
            <div>
                <label for="name"
                       class="block font-black mb-2">
                    اسم المنتج <span class="text-red-600">*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    minlength="3"
                    maxlength="255"
                    placeholder="مثال: هاتف Samsung Galaxy"
                    class="w-full border-2 border-black bg-[#F7F4ED]
                           px-4 py-3 font-semibold outline-none
                           focus:ring-2 focus:ring-[#155EEF]"
                >

                @error('name')
                    <p class="text-red-600 text-sm font-bold mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Category --}}
            <div>
                <label for="category_id"
                       class="block font-black mb-2">
                    التصنيف
                </label>

                <select
                    id="category_id"
                    name="category_id"
                    class="w-full border-2 border-black bg-[#F7F4ED]
                           px-4 py-3 font-semibold outline-none
                           focus:ring-2 focus:ring-[#155EEF]">

                    <option value="">اختر تصنيف المنتج</option>

                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            @selected(old('category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach

                </select>

                @error('category_id')
                    <p class="text-red-600 text-sm font-bold mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Price and Quantity --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label for="price"
                           class="block font-black mb-2">
                        السعر <span class="text-red-600">*</span>
                    </label>

                    <div class="relative">
                        <input
                            type="number"
                            id="price"
                            name="price"
                            value="{{ old('price') }}"
                            required
                            min="0.01"
                            max="9999999999.99"
                            step="0.01"
                            placeholder="0.00"
                            class="w-full border-2 border-black bg-[#F7F4ED]
                                   px-4 py-3 pl-16 font-semibold outline-none
                                   focus:ring-2 focus:ring-[#155EEF]"
                        >

                        <span class="absolute left-4 top-1/2
                                     -translate-y-1/2 font-black">
                            TND
                        </span>
                    </div>

                    @error('price')
                        <p class="text-red-600 text-sm font-bold mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="quantity"
                           class="block font-black mb-2">
                        الكمية المتوفرة <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="number"
                        id="quantity"
                        name="quantity"
                        value="{{ old('quantity', 1) }}"
                        required
                        min="0"
                        step="1"
                        placeholder="مثال: 10"
                        class="w-full border-2 border-black bg-[#F7F4ED]
                               px-4 py-3 font-semibold outline-none
                               focus:ring-2 focus:ring-[#155EEF]"
                    >

                    @error('quantity')
                        <p class="text-red-600 text-sm font-bold mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

            </div>

            {{-- Description --}}
            <div>
                <label for="description"
                       class="block font-black mb-2">
                    وصف المنتج
                </label>

                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    maxlength="5000"
                    placeholder="اكتب وصفاً واضحاً عن المنتج ومميزاته..."
                    class="w-full border-2 border-black bg-[#F7F4ED]
                           px-4 py-3 font-semibold outline-none
                           focus:ring-2 focus:ring-[#155EEF] resize-y"
                >{{ old('description') }}</textarea>

                @error('description')
                    <p class="text-red-600 text-sm font-bold mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Product Images --}}
            <div>
                <label for="images"
                       class="block font-black mb-2">
                    صور المنتج
                </label>

                <div class="border-2 border-dashed border-black
                            bg-[#F7F4ED] p-6 text-center">

                    <div class="text-4xl mb-3">📸</div>

                    <p class="font-black mb-2">
                        اختر صور المنتج
                    </p>

                    <p class="text-sm text-gray-600 mb-4">
                        يمكنك رفع 5 صور كحد أقصى.
                        JPG, PNG, WEBP — حتى 5MB للصورة.
                    </p>

                    <input
                        type="file"
                        id="images"
                        name="images[]"
                        accept="image/jpeg,image/png,image/webp"
                        multiple
                        class="block w-full text-sm
                               file:mr-2 file:py-2 file:px-4
                               file:border-2 file:border-black
                               file:bg-[#E7FF35] file:font-black
                               file:cursor-pointer"
                    >

                </div>

                <p class="text-sm text-gray-600 mt-2">
                    الصورة الأولى ستكون الصورة الرئيسية للمنتج.
                </p>

                @error('images')
                    <p class="text-red-600 text-sm font-bold mt-2">
                        {{ $message }}
                    </p>
                @enderror

                {{-- Image Preview --}}
                <div id="image-preview"
                     class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5
                            gap-4 mt-5">
                </div>

            </div>

        </div>

        {{-- Form Footer --}}
        <div class="border-t-2 border-black bg-[#F7F4ED]
                    p-6 flex flex-col sm:flex-row
                    justify-between items-center gap-4">

            <p class="text-sm text-gray-600 text-center">
                سيتم إرسال المنتج للمراجعة قبل نشره.
            </p>

            <button
                type="submit"
                class="w-full sm:w-auto bg-[#E7FF35]
                       border-2 border-black px-8 py-3
                       font-black text-[#111111]
                       shadow-[4px_4px_0px_#111111]
                       hover:translate-x-1 hover:translate-y-1
                       hover:shadow-none transition-all">

                + إضافة المنتج

            </button>

        </div>

    </form>

</main>

{{-- Image Preview Script --}}
<script>
    const imageInput = document.getElementById('images');
    const imagePreview = document.getElementById('image-preview');

    imageInput.addEventListener('change', function () {
        imagePreview.innerHTML = '';

        const files = Array.from(this.files);

        if (files.length > 5) {
            alert('يمكنك اختيار 5 صور كحد أقصى.');
            this.value = '';
            return;
        }

        files.forEach((file, index) => {
            if (!file.type.startsWith('image/')) return;

            const reader = new FileReader();

            reader.onload = function (event) {
                const wrapper = document.createElement('div');

                wrapper.className =
                    'relative border-2 border-black bg-white ' +
                    'shadow-[3px_3px_0px_#111111] overflow-hidden';

                const image = document.createElement('img');

                image.src = event.target.result;
                image.alt = 'صورة المنتج ' + (index + 1);
                image.className = 'w-full h-32 object-cover';

                wrapper.appendChild(image);

                if (index === 0) {
                    const badge = document.createElement('span');

                    badge.textContent = 'الصورة الرئيسية';
                    badge.className =
                        'block bg-[#E7FF35] border-t-2 border-black ' +
                        'text-center text-xs font-black p-2';

                    wrapper.appendChild(badge);
                }

                imagePreview.appendChild(wrapper);
            };

            reader.readAsDataURL(file);
        });
    });
</script>

@endsection