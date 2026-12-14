@extends('layout')
@section('content')
  <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    #report, #report * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    @media print { nav, footer, .no-print { display: none !important; } }
  </style>

  @php
    $label = ['healthy' => 'Healthy', 'disease_detected' => 'Disease detected', 'unsupported' => 'Unsupported plant', 'inconclusive' => 'Inconclusive'][$status];
    $badge = ['healthy' => 'bg-[#EEF0E4] text-[#5C6638]', 'disease_detected' => 'bg-red-100 text-red-700', 'unsupported' => 'bg-yellow-100 text-yellow-800', 'inconclusive' => 'bg-yellow-100 text-yellow-800'][$status];
    $d = $status === 'disease_detected' ? $disease : null;
    $r = $d?->recommendation;
  @endphp

  <div class="bg-white font-['Urbanist',sans-serif]">
    <article id="report" class="text-[#4F5B66]">
      <header class="bg-[#F5F5F9] py-10">
        <div class="max-w-6xl mx-auto px-5">
        <div class="flex justify-between items-center gap-3 mb-4">
          <span class="font-bold text-[#6F7947]">TAROSA</span>
          <span class="rounded-full bg-white text-[#6F7947] border border-[#848F56] px-3 py-1 text-xs font-semibold">Analysis complete</span>
        </div>
        <h1 class="!font-['Urbanist',sans-serif] text-3xl md:text-5xl font-bold uppercase !text-[#848F56] mb-2">Plant Health Report</h1>
        <p>Your leaf analysis results are ready.</p>
        </div>
      </header>

      <div class="max-w-6xl mx-auto px-5 py-10 space-y-8 divide-y divide-[#E1E3D8] [&>*:not(:first-child)]:pt-8">
        <section>
          @if ($mock) <p class="rounded-lg bg-yellow-200 text-yellow-900 p-3 mb-4">MODE SIMULASI: hasil ini bukan analisis AI.</p> @endif
          <div class="flex justify-between items-center gap-3 mb-4">
            <h2 class="!font-['Urbanist',sans-serif] text-lg font-bold !text-[#2F3A2F]">Detection Overview</h2>
            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $badge }}">{{ $label }}</span>
          </div>
          <div class="grid md:grid-cols-2 gap-8">
            <figure>
              <img src="{{ $image }}" alt="Daun yang dianalisis" class="w-full aspect-[4/3] object-cover rounded-xl">
              <figcaption class="text-sm mt-2">Uploaded leaf image</figcaption>
            </figure>
            <dl class="space-y-5">
              @if ($plant)
                <div>
                  <dt class="text-sm">Plant identified</dt>
                  <dd class="text-lg font-bold text-[#2F3A2F]">{{ $plant->name }}</dd>
                  <dd class="text-sm italic">{{ data_get($plant, 'scientific_name') }}</dd>
                </div>
              @endif
              <div>
                <dt class="text-sm">Predicted condition</dt>
                <dd class="text-lg font-bold text-[#2F3A2F]">{{ $d?->disease_name ?? $label }}</dd>
              </div>
              @if ($plant)
                <div>
                  <dt class="text-sm">Model confidence</dt>
                  <dd class="text-2xl font-bold text-[#6F7947]">{{ number_format($confidence * 100, 1) }}%</dd>
                  <dd class="h-2 mt-2 rounded-full bg-[#E1E3D8] overflow-hidden">
                    <div class="h-full rounded-full bg-[#848F56]" style="width: {{ $confidence * 100 }}%"></div>
                  </dd>
                </div>
              @endif
            </dl>
          </div>
          @if ($status === 'inconclusive') <p class="mt-4">Unggah foto yang lebih jelas dengan pencahayaan cukup.</p> @endif
          @if ($status === 'unsupported') <p class="mt-4">Gunakan foto daun mangga, pisang, atau singkong.</p> @endif
        </section>

        @if ($status === 'disease_detected')
          <section>
            <h2 class="!font-['Urbanist',sans-serif] text-lg font-bold !text-[#2F3A2F] mb-2">Disease Information</h2>
            @if ($d)
              @if ($d->description) <p class="whitespace-pre-line">{{ $d->description }}</p> @endif
              @foreach (['Gejala' => $d->symptoms, 'Penyebab' => $d->causes, 'Bagian terdampak' => $d->affected_part] as $title => $text)
                @if ($text)
                  <h3 class="!font-['Urbanist',sans-serif] font-bold !text-[#6F7947] mt-4">{{ $title }}</h3>
                  <p class="whitespace-pre-line">{{ $text }}</p>
                @endif
              @endforeach
            @else
              <p>Informasi penyakit ini belum tersedia.</p>
            @endif
          </section>

          @if ($r)
            <section>
              <h2 class="!font-['Urbanist',sans-serif] text-lg font-bold !text-[#2F3A2F] mb-2">Recommended Treatment</h2>
              @foreach (['Penanganan' => $r->treatment, 'Pencegahan' => $r->prevention, 'Perawatan lanjutan' => $r->further_care, 'Hindari' => $r->things_to_avoid, 'Sumber' => $r->source_reference] as $title => $text)
                @if ($text)
                  <h3 class="!font-['Urbanist',sans-serif] font-bold !text-[#6F7947] mt-4">🌱 {{ $title }}</h3>
                  <p class="whitespace-pre-line break-words">{{ $text }}</p>
                @endif
              @endforeach
            </section>
          @endif
        @endif

        <div>
          <p class="text-xs mb-4">Hasil ini indikasi awal, bukan diagnosis pasti.</p>
          <div class="no-print flex flex-wrap gap-4">
            <button type="button" onclick="window.print()"
              class="rounded-full px-8 bg-[#848F56] text-white font-semibold py-3 hover:bg-[#6F7947]">Download Report</button>
            <a class="text-center rounded-full px-8 border border-[#848F56] !text-[#6F7947] font-semibold py-3 hover:bg-[#848F56]/10"
              href="{{ route('detection') }}">Analyze another plant</a>
          </div>
        </div>
      </div>
    </article>
  </div>
@endsection