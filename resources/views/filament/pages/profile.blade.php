<x-filament-panels::page>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <x-filament::section>
        <x-slot name="heading">
            User Details
        </x-slot>

        <x-slot name="description">
            This is all the information we hold about the user.
        </x-slot>

        <div class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Name</label>
                <div class="text-lg font-semibold text-gray-900 dark:text-gray-400">
                    {{ Auth::user()->name }}
                </div>
            </div>
            
            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Email</label>
                <div class="text-sm text-gray-600 dark:text-gray-400">
                    {{ Auth::user()->email }}
                </div>
            </div>
            
            <div class="pt-6">
                <h3 class="text-sm font-semibold text-gray-800 dark:text-gray-200 mb-4">Actions</h3>
                <div class="flex gap-4 flex-wrap">        
                    <div>
                        {{ $this->updateAction }}
                    
                        <x-filament-actions::modals />
                    </div>
        
                    <div>
                        {{ $this->deleteAction }}
                    
                        <x-filament-actions::modals />
                    </div>
                </div>
            </div>
        </div>        
    </x-filament::section>
</x-filament-panels::page>
