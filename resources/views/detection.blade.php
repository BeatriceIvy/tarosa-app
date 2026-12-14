@extends('layout')
@section('content')
  <div class="max-w-6xl mx-auto px-5 py-8">
    <h1 class="text-4xl font-bold mb-6">Plant Health Detection</h1>
    @error('image')
      <p role="alert" class="mb-4 text-red-800">{{ $message }}</p>
    @enderror

    <form method="post" action="{{ route('detection.store') }}" enctype="multipart/form-data"
      class="grid md:grid-cols-5 gap-5 items-start"
      x-data="{
        url: null,
        busy: false,
        camOpen: false,
        stream: null,
        show() {
          this.url = $refs.f.files[0] ? URL.createObjectURL($refs.f.files[0]) : null;
        },
        async openCam() {
          try {
            this.stream = await navigator.mediaDevices.getUserMedia({
              video: { facingMode: { ideal: 'environment' } },
              audio: false
            });
            this.camOpen = true;
            this.$nextTick(() => {
              $refs.vid.srcObject = this.stream;
            });
          } catch (e) {
            alert('Kamera gagal diakses: ' + e.message);
          }
        },
        stopCam() {
          if (this.stream) {
            this.stream.getTracks().forEach(t => t.stop());
            this.stream = null;
          }
          this.camOpen = false;
        },
        snap() {
          const v = $refs.vid;
          const c = document.createElement('canvas');
          c.width = v.videoWidth;
          c.height = v.videoHeight;
          c.getContext('2d').drawImage(v, 0, 0);
          c.toBlob(blob => {
            const file = new File([blob], 'camera-capture.jpg', { type: 'image/jpeg' });
            const dt = new DataTransfer();
            dt.items.add(file);
            $refs.f.files = dt.files;
            this.show();
            this.stopCam();
          }, 'image/jpeg', 0.92);
        }
      }"
      @submit="stopCam(); busy = true">
      @csrf

      <div
        class="md:col-span-3 border-2 border-dashed border-[#527B58] rounded-2xl p-6 min-h-[20rem] flex flex-col items-center justify-center text-center"
        @dragover.prevent @drop.prevent="$refs.f.files = $event.dataTransfer.files; show()">

        <input x-ref="f" type="file" name="image" accept="image/jpeg,image/png" class="sr-only" tabindex="-1"
          @change="show()">

        {{-- Mode Kamera Aktif --}}
        <template x-if="camOpen">
          <div class="w-full flex flex-col items-center">
            <video x-ref="vid" autoplay playsinline class="max-h-72 w-full object-contain rounded-xl mb-4 bg-black"></video>
            <div class="flex gap-3">
              <button type="button" class="btn" @click="snap()">Ambil Foto</button>
              <button type="button" class="bg-white border border-red-600 text-red-700 rounded-lg px-5 py-2" @click="stopCam()">Batal</button>
            </div>
          </div>
        </template>

        {{-- Mode Upload / Pratinjau Gambar --}}
        <template x-if="!camOpen">
          <div class="flex flex-col items-center">
            <img :src="url || '{{ asset('images/emblem.png') }}'" alt="Pratinjau" class="max-h-72 rounded-xl mb-4"
              :class="url || 'h-20'">
            <p class="font-bold text-lg">Seret foto daun ke sini</p>
            <p class="text-sm mb-4">JPG atau PNG, maksimal 5 MB</p>
            <div class="flex gap-3">
              <button type="button" class="bg-white border border-[#527B58] rounded-lg px-5 py-2"
                @click="$refs.f.click()">Upload</button>
              <button type="button" class="bg-white border border-[#527B58] rounded-lg px-5 py-2"
                @click="openCam()">Camera</button>
            </div>
          </div>
        </template>
      </div>

      <aside class="md:col-span-2 bg-white rounded-2xl shadow-lg p-6">
        <h2 class="text-xl font-bold mb-3">Cara mendapatkan hasil yang jelas</h2>
        <ol class="list-decimal pl-5 space-y-2 mb-6">
          <li>Foto satu daun dari dekat.</li>
          <li>Gunakan cahaya terang dan pastikan fokus.</li>
          <li>Hanya untuk mangga, pisang, dan singkong.</li>
        </ol>
        <button class="btn w-full" :disabled="!url || busy" x-text="busy ? 'Menganalisis…' : 'Analyze Plant'">Analyze
          Plant</button>
      </aside>
    </form>
  </div>
@endsection