@props(['heading', 'id' => ''])

<section class="bg-white py-16" id="{{ $id }}">
    <div class="max-w-screen-3xl mx-auto px-6 lg:px-12">
        <h2 class="text-4xl font-bold text-center text-gray-900 mb-12 tracking-tight">
            {{ $heading }}
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            {{ $slot }}
        </div>
    </div>
</section>
