<x-slot:title>
    Carts | Taras Store
</x-slot>

<main>
    {{-- Navigation & Notification --}}
    <livewire:app.navigation />

    {{-- Banner --}}
    <x-layouts.banner 
        icon="fas fa-shopping-cart" title="Your Cart"
        description="Review the items you've added, update quantities, or proceed to checkout when you're ready." />

    {{-- Carts --}}
    <section class="bg-white my-8">
        <div class="max-w-screen-3xl mx-auto px-6 lg:px-12">
            <div class="grid grid-cols-1  gap-4">
                @if ($carts->isEmpty())
                    <div class="col-span-full flex flex-col items-center justify-center text-center p-10 bg-white border border-dashed border-gray-300 rounded-lg shadow-sm">
                        <h2 class="text-lg font-semibold text-gray-700">Your cart is empty</h2>
                        <p class="text-sm text-gray-500 mt-1">Looks like you haven’t added anything yet.</p>
                        <a href="/explore" wire:navigate 
                        class="mt-4 inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-md transition">
                            <i class="fas fa-store mr-2"></i>
                            Browse Products
                        </a>
                    </div>
                @else
                    @foreach ($carts as $cart)
                        <livewire:menu.cart :cart="$cart"/>
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    {{-- Payment Menu --}}
    <livewire:menu.payment />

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
</main>
