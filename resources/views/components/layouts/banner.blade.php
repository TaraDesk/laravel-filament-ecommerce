@props(['icon', 'title', 'description'])

<section class="bg-white py-8 md:py-12 px-6 lg:px-12">
    <div class="max-w-screen-3xl mx-auto">
        <!-- Back button -->
        <div class="mb-8">
            <a href="/home" wire:navigate class="inline-flex items-center text-gray-600 hover:text-gray-900 transition-colors duration-200 group">
                <i class="fas fa-arrow-left w-4 h-4 mr-2 transform group-hover:-translate-x-1 transition-transform duration-200"></i>
                Back to Home
            </a>
        </div>
        
        <!-- Content layout -->
        <div class="flex flex-col lg:flex-row items-start gap-6 lg:gap-8">
            <!-- Icon -->
            <div class="flex-shrink-0 mt-1">
                <div class="w-16 h-16 md:w-20 md:h-20 rounded-xl bg-green-50 text-green-600 flex items-center justify-center">
                    <i class="{{ $icon }} text-3xl md:text-4xl"></i>
                </div>
            </div>
            
            <!-- Text content -->
            <div class="flex-1">
                <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-900 leading-tight md:leading-tight mb-3 tracking-tight">
                    {{ $title }}
                </h1>
                
                <div class="prose prose-lg text-gray-600 leading-relaxed max-w-3xl">
                    <p class="text-base md:text-lg">{{ $description }}</p>
                </div>
            </div>
        </div>
    </div>
</section>
  
  