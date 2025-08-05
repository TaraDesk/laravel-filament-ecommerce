<x-slot:title>
    Search | Taras Store
</x-slot>

<main>
    {{-- Navigation & Notification --}}
    <livewire:app.navigation />

    {{-- Heading & Menu --}}
    <section class="bg-white px-6 md:px-12 py-6 border-b border-gray-200/40">
        <div class="max-w-screen-3xl px-1 md:px-0 mx-auto space-y-4">
            <div>
                <div class="mb-3">
                    <a href="/home" wire:navigate
                       class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-100 transition">
                        <i class="fas fa-arrow-left mr-2 text-gray-500"></i>
                        Back
                    </a>
                </div>
            
                <h1 class="text-xl md:text-2xl font-semibold text-gray-800">
                    Search for "<span class="text-black">{{ $query ?? 'Batik' }}</span>"
                </h1>
            </div>
        </div>
    </section>
          
    {{-- Products --}}
    <section class="bg-white py-8">
        <div class="max-w-screen-3xl mx-auto px-6 lg:px-12">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" id="products-container">
                @if ($products->isEmpty())
                <div class="col-span-full flex flex-col items-center justify-center text-center p-10 bg-white border border-dashed border-gray-300 rounded-lg shadow-sm">
                    <h2 class="text-lg font-semibold text-gray-700">No matching products found</h2>
                    <p class="text-sm text-gray-500 mt-1">It looks like there’s no product with the name {{ $query }}. Please try searching again or explore our menu.</p>
                </div>
                @else
                    @foreach ($products as $product)
                        <livewire:menu.product :product="$product" />
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    {{-- Contact Us --}}
    <x-layouts.jumbotron>
        <h2 class="text-gray-900 text-4xl md:text-5xl font-bold tracking-tight mb-4">
            Have Questions? Get in Touch.
        </h2>
        <p class="max-w-2xl mx-auto text-center text-lg text-gray-600 mb-8">
            Our team is here to help. Whether it's about a product, your order, or our services — don’t hesitate to reach out.
        </p>
        <a href="/" target="_blank" class="inline-flex items-center justify-center px-6 py-3 text-base font-medium text-white bg-green-600 rounded-lg shadow-sm hover:bg-green-700 focus:outline-none focus:ring-4 focus:ring-green-300 transition">
            Contact Us
            <i class="fa-solid fa-paper-plane ms-2 ml-2"></i>
        </a>
    </x-layouts.jumbotron>

    {{-- Footer --}}
    <x-layouts.footer />

    {{-- Order Menu --}}
    <livewire:menu.order />

    {{-- Required Menu --}}
    <livewire:menu.required />
</main>