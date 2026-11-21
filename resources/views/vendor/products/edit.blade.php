
@extends('layouts.app')

@section('title', 'تعديل المنتج - MARKET')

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
                تعديل المنتج
            </h1>

            <p class="text-gray-600 mt-2">
                قم بتحديث معلومات منتجك وصوره.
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

    <form action="{{ route('vendor.products.update', $product) }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white border-2 border-black
                 shadow-[6px_6px_0px_#111111]">

        @csrf
        @method('PUT')

        {{-- Section Header --}}
        <div class="bg-[#155EEF] text-white
                    border-b-2 border-black px-6 py-5">

            <h2 class="text-xl font-black">
                معلومات المنتج
            </h2>

            <p class="text-sm mt-1 text-blue-100">
                قم بتحديث المعلومات التي تريد تغييرها.
            </p>

        </div>

        <div class="p-6 md:p-8 space-y-7">

            {{-- Product Name --}}
            <div>
                <label for="name" class="block font-black mb-2">
                    اسم المنتج <span class="text-red-600">*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $product->name) }}"
                    required
                    minlength="3"
                    maxlength="255"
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
                <label for="category_id" class="block font-black mb-2">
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
                            @selected(old('category_id', $product->category_id) == $category->id)>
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
                    <label for="price" class="block font-black mb-2">
                        السعر <span class="text-red-600">*</span>
                    </label>

                    <div class="relative">
                        <input
                            type="number"
                            id="price"
                            name="price"
                            value="{{ old('price', $product->price) }}"
                            required
                            min="0.01"
                            max="9999999999.99"
                            step="0.01"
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
                    <label for="quantity" class="block font-black mb-2">
                        الكمية المتوفرة <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="number"
                        id="quantity"
                        name="quantity"
                        value="{{ old('quantity', $product->quantity) }}"
                        required
                        min="0"
                        step="1"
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
                <label for="description" class="block font-black mb-2">
                    وصف المنتج
                </label>

                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    maxlength="5000"
                    class="w-full border-2 border-black bg-[#F7F4ED]
                           px-4 py-3 font-semibold outline-none
                           focus:ring-2 focus:ring-[#155EEF] resize-y"
                >{{ old('description', $product->description) }}</textarea>

                @error('description')
                    <p class="text-red-600 text-sm font-bold mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Existing Images --}}
            <div>
                <h3 class="font-black text-lg mb-3">
                    الصور الحالية
                </h3>

                @if ($product->images->count())
                    <div class="grid grid-cols-2 sm:grid-cols-3
                                md:grid-cols-5 gap-4">

                        @foreach ($product->images as $image)
                            <label class="relative block cursor-pointer">

                                <div class="border-2 border-black bg-white
                                            shadow-[3px_3px_0px_#111111]
                                            overflow-hidden">

                                    <img
                                        src="{{ asset('storage/' . $image->image_path) }}"
                                        alt="صورة المنتج"
                                        class="w-full h-32 object-cover"
                                    >

                                    <div class="p-3 bg-[#F7F4ED]">

                                        <div class="flex items-center gap-2">
                                            <input
                                                type="checkbox"
                                                name="delete_images[]"
                                                value="{{ $image->id }}"
                                                class="w-4 h-4 accent-red-600"
                                            >

                                            <span class="text-xs font-black">
                                                حذف الصورة
                                            </span>
                                        </div>

                                        @if ($image->is_primary)
                                            <span class="block mt-2
                                                         text-xs font-black
                                                         text-[#155EEF]">
                                                الصورة الرئيسية
                                            </span>
                                        @endif

                                    </div>
                                </div>

                            </label>
                        @endforeach

                    </div>
                @else
                    <div class="border-2 border-black bg-[#F7F4ED]
                                p-5 text-center text-gray-600">
                        لا توجد صور لهذا المنتج حالياً.
                    </div>
                @endif

                <p class="text-sm text-gray-600 mt-3">
                    حدد الصور التي تريد حذفها.
                </p>
            </div>

            {{-- New Images --}}
            <div>
                <label for="images" class="block font-black mb-2">
                    إضافة صور جديدة
                </label>

                <div class="border-2 border-dashed border-black
                            bg-[#F7F4ED] p-6 text-center">

                    <div class="text-4xl mb-3">📸</div>

                    <p class="font-black mb-2">
                        اختر الصور الجديدة
                    </p>

                    <p class="text-sm text-gray-600 mb-4">
                        الحد الأقصى الإجمالي 5 صور.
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

                <div id="image-preview"
                     class="grid grid-cols-2 sm:grid-cols-3
                            md:grid-cols-5 gap-4 mt-5">
                </div>

                @error('images')
                    <p class="text-red-600 text-sm font-bold mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

        </div>

        {{-- Footer --}}
        <div class="border-t-2 border-black bg-[#F7F4ED]
                    p-6 flex flex-col sm:flex-row
                    justify-between items-center gap-4">

            <p class="text-sm text-gray-600 text-center">
                بعد التعديل سيعود المنتج إلى المراجعة.
            </p>

            <button
                type="submit"
                class="w-full sm:w-auto bg-[#E7FF35]
                       border-2 border-black px-8 py-3
                       font-black text-[#111111]
                       shadow-[4px_4px_0px_#111111]
                       hover:translate-x-1 hover:translate-y-1
                       hover:shadow-none transition-all">

                حفظ التعديلات

            </button>

        </div>

    </form>

</main>

<script>
    const imageInput = document.getElementById('images');
    const imagePreview = document.getElementById('image-preview');

    imageInput.addEventListener('change', function () {
        imagePreview.innerHTML = '';

        const files = Array.from(this.files);

        const existingImages = {{ $product->images->count() }};

        const deletedImages = document.querySelectorAll(
            'input[name="delete_images[]"]:checked'
        ).length;

        const remainingImages = existingImages - deletedImages;

        if (remainingImages + files.length > 5) {
            alert('الحد الأقصى هو 5 صور إجمالاً. احذف بعض الصور الحالية أولاً.');
            this.value = '';
            return;
        }

        files.forEach((file, index) => {
            if (!file.type.startsWith('image/')) return;

            const reader = new FileReader();

            reader.onload = function (event) {
                const wrapper = document.createElement('div');

                wrapper.className =
                    'border-2 border-black bg-white ' +
                    'shadow-[3px_3px_0px_#111111] overflow-hidden';

                const image = document.createElement('img');

                image.src = event.target.result;
                image.alt = 'صورة جديدة ' + (index + 1);
                image.className = 'w-full h-32 object-cover';

                wrapper.appendChild(image);

                imagePreview.appendChild(wrapper);
            };

            reader.readAsDataURL(file);
        });
    });

    document.querySelectorAll('input[name="delete_images[]"]')
        .forEach((checkbox) => {
            checkbox.addEventListener('change', function () {
                const files = Array.from(imageInput.files);

                const existingImages = {{ $product->images->count() }};

                const deletedImages = document.querySelectorAll(
                    'input[name="delete_images[]"]:checked'
                ).length;

                if (existingImages - deletedImages + files.length > 5) {
                    alert('عدد الصور يتجاوز الحد الأقصى.');
                    this.checked = false;
                }
            });
        });
</script>

@endsection
