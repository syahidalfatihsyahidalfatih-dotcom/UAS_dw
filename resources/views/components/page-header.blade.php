@props(['title', 'description' => null])

<div class="flex flex-col gap-gutter-sm border-b border-outline-variant pb-gutter-md md:pb-gutter-lg">
    <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-navy-deep text-balance break-words">
        {{ $title }}
    </h1>
    <div class="w-10 md:w-12 h-1 bg-gold rounded-full"></div>
    @if ($description)
        <p class="font-body text-body-sm md:text-body-md text-on-surface-variant max-w-prose text-pretty">
            {{ $description }}
        </p>
    @endif
</div>
