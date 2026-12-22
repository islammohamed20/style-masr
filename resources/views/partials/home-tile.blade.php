{{-- Small picture link beside the home hero. Variables: $title, $url, $image --}}
<a href="{{ $url }}" class="group relative flex-1 min-h-0 flex items-center rounded-sm overflow-hidden bg-black">
    <img src="{{ $image }}" alt="" loading="lazy" class="absolute inset-0 w-full h-full object-cover object-[50%_20%] transition duration-300 group-hover:scale-105">
    <span class="absolute inset-0 bg-gradient-to-l ltr:bg-gradient-to-r from-black/75 to-transparent to-80%"></span>
    <strong class="relative px-4 max-w-[75%] text-white text-[17px] leading-snug line-clamp-2">{{ $title }}</strong>
</a>
