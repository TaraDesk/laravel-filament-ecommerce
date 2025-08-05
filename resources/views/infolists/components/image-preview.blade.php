<x-dynamic-component :component="$getEntryWrapperView()" :entry="$entry">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <div>
        @if ($getRecord()->image)
            <img class="h-40 w-40 rounded-lg" src="{{ '/storage/' . $getRecord()->image }}" alt="">
        @else
            <img class="h-60 w-60 rounded-lg" src="{{ '/storage/' . $getRecord()->nota }}" alt="">
        @endif
    </div>
</x-dynamic-component>
