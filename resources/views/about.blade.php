@extends('layout')
@section('content')
  <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;600;700&display=swap" rel="stylesheet">

  <div class="font-['Urbanist',sans-serif]">
    <section class="bg-[#F5F5F9]">
      <div class="max-w-6xl mx-auto px-5 py-14 grid md:grid-cols-2 gap-10 items-center md:min-h-[28rem]">
        <div>
          <h1
            class="!font-['Urbanist',sans-serif] text-4xl md:text-5xl lg:text-6xl font-bold uppercase !leading-[1.2] !text-[#848F56] mb-5">
            Nature, Understood.</h1>
          <p class="max-w-md text-[#4F5B66] leading-relaxed">TAROSA membantu mengenali kondisi daun mangga, pisang, dan
            singkong dari sebuah foto, lalu menampilkan informasi perawatan.</p>
        </div>
        <img src="{{ asset('images/logo.png') }}" alt="Logo TAROSA" class="w-64 md:w-80 mx-auto mix-blend-multiply">
      </div>
    </section>

    <section class="max-w-6xl mx-auto px-5 py-14">
      <h2 class="!font-['Urbanist',sans-serif] text-2xl font-bold uppercase mb-6">Cara kerja</h2>
      <ol class="grid sm:grid-cols-3 gap-4">
        @foreach ([['Foto daunnya', 'Ambil foto daun mangga, pisang, atau singkong.'], ['Kenali kondisinya', 'TAROSA membaca foto dan memberi indikasi kondisi daun.'], ['Rawat tanamannya', 'Baca informasi perawatan sesuai hasil yang muncul.']] as [$judul, $isi])
          <li class="rounded-xl bg-[#F5F5F9] p-6">
            <span
              class="flex h-10 w-10 items-center justify-center rounded-full bg-[#848F56] text-white font-bold mb-4">{{ $loop->iteration }}</span>
            <h3 class="!font-['Urbanist',sans-serif] text-lg font-bold mb-2">{{ $judul }}</h3>
            <p class="text-[#4F5B66] leading-relaxed">{{ $isi }}</p>
          </li>
        @endforeach
      </ol>

      <div class="mt-10 flex flex-col md:flex-row md:items-center justify-between gap-6 border-t border-[#848F56]/30 pt-8">
        <p class="max-w-md text-[#4F5B66]">Hasil TAROSA adalah indikasi awal, bukan diagnosis pasti.</p>
        <div class="flex flex-wrap gap-4">
          <a class="rounded-full border border-[#848F56] bg-[#848F56] !text-white px-6 py-2.5 font-semibold hover:bg-[#6F7947] transition-colors"
            href="{{ route('detection') }}">Detect your plant</a>
          <a class="rounded-full border border-[#848F56] !text-[#6F7947] px-6 py-2.5 font-semibold hover:bg-[#848F56]/10 transition-colors"
            href="{{ route('library') }}">Disease library</a>
        </div>
      </div>
    </section>
  </div>
@endsection