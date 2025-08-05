<x-slot:title>
    Explore | Taras Store
</x-slot>

<main>
    {{-- Navigation & Notification --}}
    <livewire:app.navigation />

    {{-- CTA --}}
    <x-layouts.jumbotron>
        <h2 class="text-gray-900 text-4xl md:text-5xl font-bold tracking-tight mb-4">
            Explore What's New and Trending
        </h2>
        <p class="max-w-2xl mx-auto text-center text-lg text-gray-600">
            Dive into a curated world of fashion, lifestyle, and seasonal picks. Discover the latest styles, timeless essentials, and everything in between — all in one place.
        </p>
    </x-layouts.jumbotron>      

    {{-- Category Menu --}}
    <x-menu.category-menus />

    {{-- Products --}}
    <section class="bg-white py-8">
        <div class="max-w-screen-3xl mx-auto px-6 lg:px-12">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" id="products-container">
                @foreach ($products as $product)
                    <livewire:menu.product :product="$product" />
                @endforeach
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