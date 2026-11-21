
@php
    $messages = [];

    if (session('success')) {
        $messages[] = [
            'type' => 'success',
            'title' => 'تمت العملية بنجاح!',
            'message' => session('success'),
        ];
    }

    if (session('error')) {
        $messages[] = [
            'type' => 'error',
            'title' => 'حدث خطأ!',
            'message' => session('error'),
        ];
    }

    if ($errors->any()) {
        foreach ($errors->all() as $error) {
            $messages[] = [
                'type' => 'error',
                'title' => 'يرجى مراجعة البيانات',
                'message' => $error,
            ];
        }
    }

    $notification = $messages[0] ?? null;
@endphp

@if($notification)
    <div id="market-notification"
         class="fixed inset-0 z-[100] flex items-center justify-center
                bg-black/70 p-4"
         role="alertdialog"
         aria-modal="true"
         aria-labelledby="market-notification-title">

        <div class="w-full max-w-md border-2 border-black
                    bg-[#F7F4ED] p-7
                    shadow-[8px_8px_0_#111]">

            <div class="text-center">

                @if($notification['type'] === 'success')
                    <div class="mx-auto mb-5 flex h-20 w-20
                                items-center justify-center
                                border-2 border-black bg-[#E7FF35]
                                text-4xl shadow-[3px_3px_0_#111]">
                        ✓
                    </div>
                @else
                    <div class="mx-auto mb-5 flex h-20 w-20
                                items-center justify-center
                                border-2 border-black bg-red-500
                                text-white text-4xl font-black
                                shadow-[3px_3px_0_#111]">
                        !
                    </div>
                @endif

                <h2 id="market-notification-title"
                    class="text-2xl font-black mb-3">
                    {{ $notification['title'] }}
                </h2>

                <div class="space-y-2 text-gray-700 font-bold leading-7">
                    @foreach($messages as $message)
                        <p>{{ $message['message'] }}</p>
                    @endforeach
                </div>

            </div>

            <button type="button"
                    onclick="closeMarketNotification()"
                    class="w-full mt-8 border-2 border-black
                           bg-[#155EEF] text-white px-5 py-3
                           font-black shadow-[4px_4px_0_#111]
                           hover:translate-x-1 hover:translate-y-1
                           hover:shadow-none transition-all">
                حسناً، فهمت
            </button>

        </div>
    </div>

    <script>
        function closeMarketNotification() {
            const notification =
                document.getElementById('market-notification');

            if (notification) {
                notification.remove();
            }
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeMarketNotification();
            }
        });
    </script>
@endif
