<x-slot:title>
    Transactions | Taras Store
</x-slot>

<main>
    {{-- Navigation & Notification --}}
    <livewire:app.navigation />  

    {{-- Banner --}}
    <x-layouts.banner 
        icon="fas fa-receipt" title="Your Transactions"
        description="Review your order history, track statuses like completed or rejected, and manage your purchases with ease." />

    <section class="bg-white my-8">
        <div class="max-w-screen-3xl mx-auto px-6 lg:px-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @if ($transactions->isEmpty())
                    <div class="col-span-full flex flex-col items-center justify-center text-center p-10 bg-white border border-dashed border-gray-300 rounded-lg shadow-sm">
                        <h2 class="text-lg font-semibold text-gray-700">No transactions yet</h2>
                        <p class="text-sm text-gray-500 mt-1">You haven’t made any purchases yet. Start shopping to see your transactions here.</p>
                        <a href="/explore" wire:navigate 
                        class="mt-4 inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-md transition">
                            <i class="fas fa-shopping-bag mr-2"></i>
                            Shop Now
                        </a>
                    </div>
                @else
                    @foreach ($transactions as $transaction)
                        <livewire:menu.transaction :transaction="$transaction" />
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    @foreach ($transactions as $transaction)
        <x-modals.transaction :transaction="$transaction" />
    @endforeach
    
    <livewire:menu.rating />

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