<a href="{{ route('product.show', $product) }}" class="group block">
    <div class="relative aspect-[3/4] overflow-hidden bg-neutral-100">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy"
             class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
        <span class="absolute left-2 top-2 bg-black px-2 py-0.5 text-xs font-bold tracking-wide text-white">{{ strtoupper($product->badge) }}</span>
        @if (! $product->in_stock)
            <span class="absolute inset-0 flex items-center justify-center bg-white/70 text-lg font-bold">HABIS</span>
        @endif
    </div>
    <div class="mt-3">
        <h3 class="truncate text-lg font-bold leading-tight">{{ $product->name }}</h3>
        <p class="text-neutral-600">{{ rupiah($product->price) }}</p>
        <p class="text-sm text-neutral-500">{{ $product->type }}</p>
    </div>
</a>
