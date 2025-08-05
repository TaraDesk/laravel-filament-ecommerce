<div class="fixed top-5 right-5 z-55 flex flex-col gap-4">
    @foreach ($errors as $error)
        <div class="flex items-center w-full max-w-xs p-4 space-x-4 text-red-700 bg-red-50 divide-x divide-red-200 rounded-lg shadow-sm" role="alert">
            <div class="inline-flex items-center justify-center shrink-0 w-8 h-8 text-red-600 bg-red-100 rounded-lg">
                <i class="fas fa-circle-xmark w-5 h-5"></i>
                <span class="sr-only">Error</span>
            </div>
            <div class="ms-3 text-sm font-normal">{{ $error }}</div>
            <button type="button" 
                class="ms-auto -mx-1.5 -my-1.5 bg-red-50 text-red-500 hover:text-red-800 rounded-lg focus:ring-2 focus:ring-red-300 p-1.5 hover:bg-red-100 inline-flex items-center justify-center h-8 w-8" aria-label="Close"
                onclick="this.parentElement.remove()">
                <span class="sr-only">Close</span>
                <i class="fas fa-xmark w-3 h-3"></i>
            </button>
        </div>
    @endforeach
</div>