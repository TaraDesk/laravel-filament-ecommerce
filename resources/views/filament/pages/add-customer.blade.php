<x-filament-panels::page>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <x-filament::section>
        <x-slot name="heading">
            New Customer
        </x-slot>

        <x-slot name="description">
            Please provide the customer's information below.
        </x-slot>

        {{-- Account Information --}}
        <x-filament::fieldset>
            <x-slot name="label">
                Account Information
            </x-slot>

            <div class="mb-5 flex flex-col gap-2">
                <label for="name" class="text-sm">Name <span class="text-red-500">*</span></label>
                <x-filament::input.wrapper>
                    <x-filament::input type="text" wire:model="name" placeholder="Full Name" />
                </x-filament::input.wrapper>
                @error('name')
                    <span class="text-sm text-red-500">
                        {{ $message }}
                    </span>  
                @enderror
            </div>

            <div class="mb-5 flex flex-col gap-2">
                <label for="email" class="text-sm">Email <span class="text-red-500">*</span></label>
                <x-filament::input.wrapper>
                    <x-filament::input type="email" wire:model="email" placeholder="Email Address" />
                </x-filament::input.wrapper>
                @error('email')
                    <span class="text-sm text-red-500">
                        {{ $message }}
                    </span>  
                @enderror
            </div>

            <div class="flex flex-col gap-2">
                <label for="password" class="text-sm">Password <span class="text-red-500">*</span></label>
                <x-filament::input.wrapper>
                    <x-filament::input type="password" wire:model="password" placeholder="Password" />
                </x-filament::input.wrapper>
                @error('password')
                    <span class="text-sm text-red-500">
                        {{ $message }}
                    </span>  
                @enderror
            </div>
        </x-filament::fieldset>

        {{-- Contact Details --}}
        <x-filament::fieldset class="mt-6">
            <x-slot name="label">
                Contact Details
            </x-slot>

            <div class="mb-5 flex flex-col gap-2">
                <label for="phone" class="text-sm">Phone</label>
                <x-filament::input.wrapper>
                    <x-filament::input type="tel" wire:model="phone" placeholder="Phone Number" />
                </x-filament::input.wrapper>
                @error('phone')
                    <span class="text-sm text-red-500">
                        {{ $message }}
                    </span>  
                @enderror
            </div>

            <div class="flex flex-col gap-2">
                <label for="address" class="text-sm">Address</label>
                <x-filament::input.wrapper>
                    <x-filament::input type="text" wire:model="address" placeholder="Address" />
                </x-filament::input.wrapper>
                @error('address')
                    <span class="text-sm text-red-500">
                        {{ $message }}
                    </span>  
                @enderror
            </div>
        </x-filament::fieldset>


        {{-- Authority --}}
        <x-filament::fieldset class="mt-6">
            <x-slot name="label">
                Customer Authority
            </x-slot>

            <div class="flex items-center gap-3">
                <x-filament::input.checkbox wire:model="is_admin" id="isAdmin" />
                <label for="isAdmin" class="text-sm text-gray-700">
                    Is Admin
                </label>
            </div>            
        </x-filament::fieldset>

        <x-filament::button wire:click="save" class="mt-6">
            Add Customer
        </x-filament::button>

    </x-filament::section>
</x-filament-panels::page>
