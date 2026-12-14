@extends('layout')
@section('content')
  <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;600;700&display=swap" rel="stylesheet">

  <section class="relative overflow-hidden bg-[#F5F5F9] font-['Urbanist',sans-serif]">
    <div class="relative z-10 max-w-6xl mx-auto px-5 md:min-h-[36rem] flex items-center">
      <div class="pt-14 pb-8 md:py-14 md:w-1/2">
        <h1
          class="!font-['Urbanist',sans-serif] text-4xl md:text-5xl lg:text-6xl font-bold uppercase !leading-[1.2] !text-[#848F56] mb-5">
          Understand your plants, protect their future</h1>
        <p class="max-w-sm mb-8 text-[#4F5B66] leading-relaxed">Kenali kesehatan tanaman dengan teknologi AI. Rawat
          kehidupan, mulai dari sehelai daun.</p>
        <div class="flex flex-wrap gap-4">
          <a class="min-w-[10rem] text-center rounded-full border border-[#848F56] bg-[#848F56] !text-white px-6 py-2.5 font-semibold hover:bg-[#6F7947] transition-colors"
            href="{{ route('detection') }}">Detect your plant</a>
          <a class="min-w-[10rem] text-center rounded-full border border-[#848F56] !text-[#6F7947] px-6 py-2.5 font-semibold hover:bg-[#848F56]/10 transition-colors"
            href="{{ route('library') }}">Disease library</a>
        </div>
      </div>
    </div>

    {{-- Foto menempel ke tepi kanan dan bawah hero --}}
    <div class="h-80 md:h-auto md:absolute md:inset-y-0 md:right-0 md:w-[58%]">
      @if (file_exists(public_path('images/hero.png')))
        <img src="{{ asset('images/hero.png') }}" alt="Daun tropis"
          class="w-full h-full object-cover object-bottom mix-blend-multiply">
      @else @include('leaf') @endif
    </div>
  </section>

  <section class="max-w-6xl mx-auto px-5 py-14">
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-2xl font-bold uppercase">Tanaman didukung</h2><a
        class="rounded-full border border-[#527B58] px-5 py-2 text-sm" href="{{ route('library') }}">View all</a>
    </div>
    <div class="grid sm:grid-cols-3 gap-4">
      @foreach (['mango' => ['Mangga', 'Mangifera indica'], 'banana' => ['Pisang', 'Musa spp.'], 'cassava' => ['Singkong', 'Manihot esculenta']] as $slug => [$name, $sci])
        <a href="{{ route('library', ['plant' => $slug]) }}"
          class="block bg-white rounded-xl overflow-hidden border border-[#e3dccb]">
          <div class="h-56 bg-[#E8DFCE] flex items-center justify-center">
            @if (file_exists(public_path("images/$slug.jpg"))) <img src="{{ asset("images/$slug.jpg") }}"
              alt="Daun {{ $name }}" class="w-full h-full object-cover">
            @else <img src="{{ asset('images/emblem.png') }}" alt="" class="h-24 opacity-60"> @endif
          </div>
          <div class="p-4">
            <h3 class="text-lg font-bold">{{ $name }}</h3><i class="text-sm">{{ $sci }}</i>
          </div>
        </a>
      @endforeach
    </div>
  </section>
@endsection