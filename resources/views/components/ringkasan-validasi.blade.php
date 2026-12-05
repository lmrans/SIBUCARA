@if ($errors->default->any())
    <div role="alert" tabindex="-1" data-ringkasan-validasi
        data-kolom-salah='@json(array_keys($errors->default->messages()))'
        class="mx-auto max-w-7xl px-4 pt-5 focus:outline-none sm:px-6 lg:px-8">
        <div class="flex flex-col gap-2 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-900">
            <h3 class="font-semibold">{{ __('Periksa isian berikut') }}</h3>
            <ul class="list-disc space-y-1 pl-5">
                @foreach (array_unique($errors->default->all()) as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif