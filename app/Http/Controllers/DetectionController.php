<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DetectionController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function about()
    {
        return view('about');
    }

    public function index()
    {
        return view('detection');
    }

    public function library(Request $request)
    {
        // Struktur objek disesuaikan persis dengan properti di library.blade.php
        $allDiseases = collect([
            (object) [
                'plant_slug'           => 'mango',
                'plant'                => (object) ['name' => 'Mangga (Mangifera indica)'],
                'disease_name'         => 'Antraknosa (Anthracnose)',
                'reference_image_path' => null,
                'description'          => 'Infeksi jamur Colletotrichum gloeosporioides yang menimbulkan bercak hitam nekrotik pada daun, bunga, dan buah mangga.',
                'symptoms'             => 'Bercak cokelat tua hingga hitam tidak beraturan pada helai daun muda, daun mengeriting, dan gugur sebelum waktunya.',
                'recommendation'       => (object) [
                    'treatment' => 'Pangkas bagian daun yang terinfeksi dan semprotkan fungisida berbahan aktif mankozeb atau tembaga hidroksida sesuai dosis.',
                ],
            ],
            (object) [
                'plant_slug'           => 'mango',
                'plant'                => (object) ['name' => 'Mangga (Mangifera indica)'],
                'disease_name'         => 'Embun Tepung (Powdery Mildew)',
                'reference_image_path' => null,
                'description'          => 'Penyakit jamur Oidium mangiferae yang membentuk lapisan serbuk putih keabu-abuan pada permukaan daun dan malai bunga.',
                'symptoms'             => 'Permukaan daun tertutup lapisan tepung putih, jaringan di bawahnya berubah keunguan lalu mengering.',
                'recommendation'       => (object) [
                    'treatment' => 'Aplikasikan fungisida berbahan aktif belerang (sulfur) atau heksakonazol pada pagi/sore hari.',
                ],
            ],
            (object) [
                'plant_slug'           => 'banana',
                'plant'                => (object) ['name' => 'Pisang (Musa spp.)'],
                'disease_name'         => 'Bercak Daun Sigatoka',
                'reference_image_path' => null,
                'description'          => 'Infeksi jamur Mycosphaerella yang merusak jaringan fotosintesis daun pisang sehingga menghambat pengisian buah.',
                'symptoms'             => 'Garis-garis kecil kuning pucat sejajar tulang daun yang melebar menjadi bercak cokelat tua dengan tepi kuning.',
                'recommendation'       => (object) [
                    'treatment' => 'Potong dan bakar daun yang kering parah, kurangi kelembapan kebun, serta semprot fungisida propikonazol atau mankozeb.',
                ],
            ],
            (object) [
                'plant_slug'           => 'banana',
                'plant'                => (object) ['name' => 'Pisang (Musa spp.)'],
                'disease_name'         => 'Layu Fusarium / Penyakit Panama',
                'reference_image_path' => null,
                'description'          => 'Penyakit tular tanah akibat jamur Fusarium oxysporum yang menyumbat pembuluh angkut air pada tanaman pisang.',
                'symptoms'             => 'Daun tua menguning dari bagian tepi ke arah tulang daun, tangkai daun patah menggantung membentuk rok di sekitar batang.',
                'recommendation'       => (object) [
                    'treatment' => 'Bongkar dan musnahkan rumpun terinfeksi, taburkan agens hayati Trichoderma sp. pada lubang tanam, serta sterilisasi alat.',
                ],
            ],
            (object) [
                'plant_slug'           => 'cassava',
                'plant'                => (object) ['name' => 'Singkong (Manihot esculenta)'],
                'disease_name'         => 'Penyakit Mosaik Singkong (CMD)',
                'reference_image_path' => null,
                'description'          => 'Infeksi virus Begomovirus yang ditularkan oleh kutu kebul (Bemisia tabaci) maupun stek batang yang terinfeksi.',
                'symptoms'             => 'Pola belang hijau muda hingga kuning pada helai daun disertai daun yang melintir, menyempit, dan kerdil.',
                'recommendation'       => (object) [
                    'treatment' => 'Cabut tanaman yang terinfeksi berat, kendalikan vektor kutu kebul, dan gunakan bibit stek sehat pada musim tanam berikutnya.',
                ],
            ],
            (object) [
                'plant_slug'           => 'cassava',
                'plant'                => (object) ['name' => 'Singkong (Manihot esculenta)'],
                'disease_name'         => 'Hawar Daun Bakteri (CBB)',
                'reference_image_path' => null,
                'description'          => 'Serangan bakteri Xanthomonas axonopodis yang menyebar cepat melalui percikan air hujan dan angin.',
                'symptoms'             => 'Bercak basah bersudut di antara tulang daun yang berubah menjadi cokelat hangus, diikuti daun layu dan rontok.',
                'recommendation'       => (object) [
                    'treatment' => 'Pangkas pucuk/daun bergejala, perbaiki drainase lahan, dan gunakan bakterisida berbahan aktif tembaga jika serangan meluas.',
                ],
            ],
        ]);

        // Filter sesuai slug di library.blade.php ('mango', 'banana', 'cassava')
        $plantFilter = $request->query('plant', '');
        $diseases = $plantFilter !== ''
            ? $allDiseases->where('plant_slug', $plantFilter)->values()
            : $allDiseases;

        return view('library', [
            'diseases' => $diseases,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png|max:5120',
        ]);

        $file = $request->file('image');
        $path = $file->store('uploads', 'public');
        $imageUrl = asset('storage/' . $path);
        $fullPath = storage_path('app/public/' . $path);

        // 1. Kirim foto ke Python YOLOv11 API
        $yoloResponse = Http::timeout(15)->attach(
            'image',
            file_get_contents($fullPath),
            $file->getClientOriginalName()
        )->post(env('YOLO_API_URL', 'http://127.0.0.1:5000/predict'));

        if ($yoloResponse->failed()) {
            return view('result', [
                'mock'       => true,
                'status'     => 'inconclusive',
                'image'      => $imageUrl,
                'plant'      => null,
                'confidence' => 0,
                'disease'    => null,
            ]);
        }

        $deteksi = $yoloResponse->json();
        $kelasRaw = strtolower($deteksi['kelas_raw'] ?? $deteksi['kelas'] ?? '');

        if (isset($deteksi['confidence'])) {
            $confidence = (float) $deteksi['confidence'];
        } elseif (isset($deteksi['akurasi'])) {
            $confidence = (float) $deteksi['akurasi'] / 100;
        } else {
            $confidence = 0.0;
        }

        // 2. Identifikasi tanaman dari label kelas model
        $plantName = $this->detectPlantName($kelasRaw);
        $plant = $plantName ? (object) ['name' => $plantName] : null;

        // 3. Tentukan status hasil
        if (!$plant) {
            $status = 'unsupported';
        } elseif ($confidence < 0.55) {
            $status = 'inconclusive';
        } elseif (str_contains($kelasRaw, 'sehat') || str_contains($kelasRaw, 'healthy')) {
            $status = 'healthy';
        } else {
            $status = 'disease_detected';
        }

        // 4. Minta rincian penyakit ke Gemini API jika terdeteksi sakit
        $disease = null;
        if ($status === 'disease_detected') {
            $disease = $this->getDiseaseDetailsFromGemini($kelasRaw, $plantName);
        }

        return view('result', [
            'mock'       => false,
            'status'     => $status,
            'image'      => $imageUrl,
            'plant'      => $plant,
            'confidence' => $confidence,
            'disease'    => $disease,
        ]);
    }

    private function detectPlantName(string $kelasRaw): ?string
    {
        if (str_contains($kelasRaw, 'mangga') || str_contains($kelasRaw, 'mango')) {
            return 'Mangga (Mangifera indica)';
        }
        if (str_contains($kelasRaw, 'pisang') || str_contains($kelasRaw, 'banana')) {
            return 'Pisang (Musa spp.)';
        }
        if (str_contains($kelasRaw, 'singkong') || str_contains($kelasRaw, 'cassava')) {
            return 'Singkong (Manihot esculenta)';
        }
        return null;
    }

    private function getDiseaseDetailsFromGemini(string $kelasRaw, string $plantName): ?object
{
    $apiKey = env('GEMINI_API_KEY');
    if (!$apiKey) {
        return (object) [
            'disease_name'   => 'API Key Belum Diatur',
            'description'    => 'GEMINI_API_KEY di file .env masih kosong.',
            'symptoms'       => null,
            'causes'         => null,
            'affected_part'  => null,
            'recommendation' => null,
        ];
    }

    $prompt = "Kamu adalah pakar agronomi Indonesia. Model AI mendeteksi penyakit tanaman dengan label kelas: '{$kelasRaw}' pada tanaman {$plantName}. "
            . "Berikan penjelasan komprehensif, praktis, dan akurat dalam bahasa Indonesia menggunakan struktur JSON persis seperti skema yang diminta.";

    $response = Http::withoutVerifying()
        ->timeout(25)
        ->post(
            "https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent?key={$apiKey}",
            [
                'contents' => [
                    ['parts' => [['text' => $prompt]]]
                ],
                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                    'responseSchema' => [
                        'type' => 'OBJECT',
                        'properties' => [
                            'disease_name'  => ['type' => 'STRING'],
                            'description'   => ['type' => 'STRING'],
                            'symptoms'      => ['type' => 'STRING'],
                            'causes'        => ['type' => 'STRING'],
                            'affected_part' => ['type' => 'STRING'],
                            'recommendation' => [
                                'type' => 'OBJECT',
                                'properties' => [
                                    'treatment'        => ['type' => 'STRING'],
                                    'prevention'       => ['type' => 'STRING'],
                                    'further_care'     => ['type' => 'STRING'],
                                    'things_to_avoid'  => ['type' => 'STRING'],
                                    'source_reference' => ['type' => 'STRING'],
                                ],
                                'required' => ['treatment', 'prevention', 'further_care', 'things_to_avoid', 'source_reference']
                            ]
                        ],
                        'required' => ['disease_name', 'description', 'symptoms', 'causes', 'affected_part', 'recommendation']
                    ]
                ]
            ]
        );

    if ($response->successful()) {
        $jsonText = $response->json('candidates.0.content.parts.0.text');
        // Bersihkan jika Gemini membungkus JSON dengan ```json ... ```
        $cleanJson = trim(preg_replace('/^```json|```$/m', '', $jsonText));
        return json_decode($cleanJson);
    }

    // Tampilkan detail error HTTP dari Google jika gagal
    return (object) [
        'disease_name'   => 'Gagal Memuat dari Gemini API (HTTP ' . $response->status() . ')',
        'description'    => $response->body(),
        'symptoms'       => null,
        'causes'         => null,
        'affected_part'  => null,
        'recommendation' => null,
    ];
}
}