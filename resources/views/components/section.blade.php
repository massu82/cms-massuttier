@props(['id' => null, 'title' => null, 'subtitle' => null, 'wide' => false, 'slotContent' => null])

<section @if($id) id="{{ $id }}" @endif class="{{ $wide ? '' : 'max-w-7xl mx-auto' }} px-4 sm:px-6 lg:px-8 py-16">
    @if($title || $subtitle)
        <div class="mb-10">
            @if($title)   <h2 class="text-2xl md:text-3xl font-bold">{{ $title }}</h2> @endif
            @if($subtitle)<p class="text-gray-600 mt-2">{{ $subtitle }}</p> @endif
        </div>
    @endif
    @if($slotContent){!! $slotContent !!}@endif
    {{ $extra ?? '' }}
</section>
