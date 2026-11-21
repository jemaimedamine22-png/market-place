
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

            <p class="font-bold text-sm">
                إجمالي المنتجات
            </p>

            <p class="text-4xl font-black mt-3">
                {{ $stats['total'] }}
            </p>

        </div>

        <div class="bg-[#E7FF35] border-2 border-black
                    p-6 shadow-[5px_5px_0_#111]">

            <p class="font-bold text-sm">
                المنتجات المقبولة
            </p>

            <p class="text-4xl font-black mt-3">
                {{ $stats['approved'] }}
            </p>

        </div>

        <div class="bg-white border-2 border-black
                    p-6 shadow-[5px_5px_0_#111]">

            <p class="font-bold text-sm">
                قيد المراجعة
            </p>

            <p class="text-4xl font-black mt-3">
                {{ $stats['pending'] }}
            </p>

        </div>

        <div class="bg-[#E6EBF5] border-2 border-black
                    p-6 shadow-[5px_5px_0_#111]">

            <p class="font-bold text-sm">
                المنتجات المرفوضة
            </p>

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

            <a href="{{ route('vendor.products.create') }}"
               class="inline-flex items-center justify-center
                      bg-[#155EEF] text-white border-2 border-black
                      px-5 py-3 font-black
                      shadow-[3px_3px_0_#111]
                      hover:translate-x-1 hover:translate-y-1
                      hover:shadow-none transition-all">

                + إضافة منتج

            </a>

        </div>

        @if($products->count())

            <div class="overflow-x-auto">

                <table class="w-full text-right min-w-[900px]">

                    <thead class="bg-[#F7F4ED] border-b-2 border-black">

                        <tr class="font-black text-sm">

                            <th class="p-4">المنتج</th>
                            <th class="p-4">التصنيف</th>
                            <th class="p-4">السعر</th>
                            <th class="p-4">الكمية</th>
                            <th class="p-4">الحالة</th>
                            <th class="p-4">الإجراءات</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($products as $product)

                            <tr class="border-b border-gray-200
                                       hover:bg-[#F7F4ED]">

                                {{-- Product --}}
                                <td class="p-4">

                                    <div class="flex items-center gap-3">

                                        @if($product->primaryImage)

                                            <img
                                                src="{{ asset('storage/' . $product->primaryImage->image_path) }}"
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

                                {{-- Category --}}
                                <td class="p-4 font-medium">

                                    {{ $product->category?->name ?? 'بدون تصنيف' }}

                                </td>

                                {{-- Price --}}
                                <td class="p-4 font-black">

                                    {{ number_format($product->price, 2) }} TND

                                </td>

                                {{-- Quantity --}}
                                <td class="p-4 font-bold">

                                    {{ $product->quantity }}

                                </td>

                                {{-- Status --}}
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

                                {{-- Actions --}}
                                <td class="p-4">

                                    <div class="flex items-center gap-2">

                                        {{-- Edit --}}
                                        <a href="{{ route('vendor.products.edit', $product) }}"
                                           class="inline-flex items-center justify-center
                                                  bg-[#E7FF35] border-2 border-black
                                                  px-3 py-2 text-sm font-black
                                                  shadow-[2px_2px_0_#111]
                                                  hover:translate-x-0.5
                                                  hover:translate-y-0.5
                                                  hover:shadow-none transition-all">

                                            تعديل

                                        </a>

                                        {{-- Delete --}}
                                        <form
                                            action="{{ route('vendor.products.destroy', $product) }}"
                                            method="POST"
                                            class="delete-product-form">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="button"
                                                class="open-delete-modal
                                                       bg-red-200 border-2 border-black
                                                       px-3 py-2 text-sm font-black
                                                       shadow-[2px_2px_0_#111]
                                                       hover:translate-x-0.5
                                                       hover:translate-y-0.5
                                                       hover:shadow-none transition-all">

                                                حذف

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            <div class="p-5">

                {{ $products->links() }}

            </div>

        @else

            <div class="py-16 px-5 text-center">

                <div class="text-6xl mb-5">
                    📦
                </div>

                <h3 class="text-2xl font-black mb-2">
                    متجرك لا يحتوي على منتجات بعد
                </h3>

                <p class="text-gray-500 font-medium mb-6">
                    أضف أول منتج لك وابدأ في بناء متجرك.
                </p>

                <a href="{{ route('vendor.products.create') }}"
                   class="inline-block bg-[#155EEF] text-white
                          border-2 border-black px-6 py-3 font-black
                          shadow-[4px_4px_0_#111]">

                    + إضافة أول منتج

                </a>

            </div>

        @endif

    </section>

</main>

{{-- Delete Confirmation Modal --}}
<div id="delete-modal"
     class="fixed inset-0 z-[9999] hidden
            items-center justify-center
            bg-black/70 px-4">

    <div class="w-full max-w-md bg-[#F7F4ED]
                border-2 border-black
                shadow-[8px_8px_0_#111]
                p-7">

        <div class="text-center">

            <div class="text-5xl mb-4">
                🗑️
            </div>

            <h2 class="text-2xl font-black mb-3">
                تأكيد حذف المنتج
            </h2>

            <p class="text-gray-600 font-medium mb-7">
                هل أنت متأكد أنك تريد حذف هذا المنتج؟
                لا يمكن التراجع عن هذه العملية.
            </p>

            <div class="flex flex-col sm:flex-row gap-3">

                <button
                    type="button"
                    id="cancel-delete"
                    class="flex-1 bg-white border-2 border-black
                           px-5 py-3 font-black
                           shadow-[3px_3px_0_#111]
                           hover:translate-x-0.5
                           hover:translate-y-0.5
                           hover:shadow-none transition-all">

                    إلغاء

                </button>

                <button
                    type="button"
                    id="confirm-delete"
                    class="flex-1 bg-red-400 border-2 border-black
                           px-5 py-3 font-black
                           shadow-[3px_3px_0_#111]
                           hover:translate-x-0.5
                           hover:translate-y-0.5
                           hover:shadow-none transition-all">

                    نعم، احذف المنتج

                </button>

            </div>

        </div>

    </div>

</div>

<script>
   

    // Delete confirmation
    let selectedDeleteForm = null;

    const deleteModal = document.getElementById('delete-modal');
    const cancelDelete = document.getElementById('cancel-delete');
    const confirmDelete = document.getElementById('confirm-delete');

    document.querySelectorAll('.open-delete-modal').forEach(button => {

        button.addEventListener('click', function () {

            selectedDeleteForm = this.closest('.delete-product-form');

            deleteModal.classList.remove('hidden');
            deleteModal.classList.add('flex');

        });

    });

    function closeDeleteModal() {

        deleteModal.classList.add('hidden');
        deleteModal.classList.remove('flex');

        selectedDeleteForm = null;

    }

    cancelDelete.addEventListener('click', closeDeleteModal);

    deleteModal.addEventListener('click', function (event) {

        if (event.target === deleteModal) {
            closeDeleteModal();
        }

    });

    confirmDelete.addEventListener('click', function () {

        if (selectedDeleteForm) {
            selectedDeleteForm.submit();
        }

    });

    // Close modals with Escape
    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            if (!deleteModal.classList.contains('hidden')) {
                closeDeleteModal();
            }

            if (flashModal) {
                flashModal.remove();
            }

        }

    });
</script>

@endsection


