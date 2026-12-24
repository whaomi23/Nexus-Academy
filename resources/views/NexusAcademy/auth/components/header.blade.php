<div class="text-center mb-8">
    <div class="inline-flex items-center justify-center mb-4">
        <span class="w-24 h-24 rounded-[2rem] bg-gradient-to-br from-[#7C3AED] to-[#5B21B6] text-white flex items-center justify-center text-5xl font-black shadow-2xl">N</span>
    </div>
    <h2 class="text-2xl font-bold text-slate-900 mb-2">{{ $title }}</h2>
    @isset($subtitle)
        <p class="text-slate-500 text-sm">{{ $subtitle }}</p>
    @endisset
    @isset($slot)
        {{ $slot }}
    @endisset
</div>
