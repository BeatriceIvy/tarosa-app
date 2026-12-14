@extends('layout')
@section('content')
<div class="max-w-6xl mx-auto px-5 py-8">
  <nav class="flex flex-wrap justify-center gap-3 mb-10" aria-label="Filter tanaman">
  @foreach (['' => 'Semua', 'mango' => 'Mangga', 'banana' => 'Pisang', 'cassava' => 'Singkong'] as $slug => $name)
    <a href="{{ route('library', array_filter(['plant' => $slug])) }}" class="rounded-full border border-[#183F32] px-6 py-3 uppercase text-sm {{ request('plant', '') === $slug ? 'bg-[#183F32] text-white' : '' }}">{{ $name }}</a>
  @endforeach
  </nav>
  <h1 class="text-4xl font-bold mb-6">Disease Library</h1>
  <div class="grid md:grid-cols-2 gap-6">
  @forelse ($diseases as $d)
    <article>
      @if ($d->reference_image_path) <img src="{{ Storage::url($d->reference_image_path) }}" alt="{{ $d->disease_name }}" class="w-full aspect-[16/10] object-cover">
      @else <div class="aspect-[16/10] bg-[#E8DFCE] flex items-center justify-center"><img src="{{ asset('images/emblem.png') }}" alt="" class="h-24 opacity-60"></div> @endif
      <h2 class="text-2xl font-bold mt-4">{{ $d->disease_name }}</h2>
      <p class="text-sm text-[#527B58]">{{ $d->plant?->name }}</p>
      <p class="my-2">{{ $d->description }}</p>
      <details><summary class="cursor-pointer underline">Gejala dan perawatan</summary>
        <p class="mt-2"><b>Gejala:</b> {{ $d->symptoms }}</p><p><b>Penanganan:</b> {{ $d->recommendation?->treatment ?? 'Belum tersedia' }}</p></details>
    </article>
  @empty
    <p>Belum ada data penyakit. Tambahkan lewat tabel diseases.</p>
  @endforelse
  </div>
</div>
@endsection
