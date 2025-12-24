@props(['banners'])

@if($banners->count() > 0)
    <div 
        x-data="{
            activeSlide: 0,
            slides: {{ $banners->count() }},
            interval: null,
            
            startInterval() {
                this.interval = setInterval(() => {
                    this.next();
                }, 5000); // Cambia cada 5 segundos
            },
            
            stopInterval() {
                clearInterval(this.interval);
            },
            
            next() {
                this.activeSlide = this.activeSlide === (this.slides - 1) ? 0 : this.activeSlide + 1;
            },
            
            prev() {
                this.activeSlide = this.activeSlide === 0 ? (this.slides - 1) : this.activeSlide - 1;
            },

            goTo(index) {
                this.activeSlide = index;
            }
        }"
        x-init="startInterval()"
        @mouseenter="stopInterval()"
        @mouseleave="startInterval()"
        class="relative w-full overflow-hidden group bg-gray-100"
    >
        <div class="relative h-64 sm:h-80 md:h-96 lg:h-[500px] xl:h-[600px] w-full">
            @foreach($banners as $index => $banner)
                <div 
                    x-show="activeSlide === {{ $index }}"
                    x-transition:enter="transition transform duration-700 ease-out"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition transform duration-700 ease-in"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="absolute inset-0 w-full h-full"
                >
                    @if($banner->link)
                        <a href="{{ $banner->link }}" class="block w-full h-full">
                            <img src="{{ asset('storage/' . $banner->imagen) }}" alt="{{ $banner->titulo }}" class="w-full h-full object-cover">
                        </a>
                    @else
                        <img src="{{ asset('storage/' . $banner->imagen) }}" alt="{{ $banner->titulo }}" class="w-full h-full object-cover">
                    @endif
                </div>
            @endforeach
        </div>

        <button 
            @click="prev()" 
            class="absolute left-2 top-1/2 -translate-y-1/2 bg-black/30 hover:bg-black/50 text-white p-2 rounded-full opacity-0 group-hover:opacity-100 transition duration-300"
        >
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
        </button>

        <button 
            @click="next()" 
            class="absolute right-2 top-1/2 -translate-y-1/2 bg-black/30 hover:bg-black/50 text-white p-2 rounded-full opacity-0 group-hover:opacity-100 transition duration-300"
        >
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
        </button>

        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex space-x-2">
            @foreach($banners as $index => $banner)
                <button 
                    @click="goTo({{ $index }})" 
                    class="w-2.5 h-2.5 rounded-full transition-colors duration-300"
                    :class="activeSlide === {{ $index }} ? 'bg-white scale-110' : 'bg-white/50 hover:bg-white/80'"
                ></button>
            @endforeach
        </div>
    </div>
@endif