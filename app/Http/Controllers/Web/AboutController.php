<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\HomepageSection;
use App\Models\Atlet;
use App\Models\Cabor;
use App\Models\Pelatih;
use App\Models\Event;

class AboutController extends Controller
{
    public function index()
    {
        $hero = HomepageSection::where('section_name', 'hero')->first();
        $stats = [
            'total_athletes' => Atlet::count(),
            'total_sport_branches' => Cabor::count(),
            'total_coaches' => Pelatih::count(),
            'total_events' => Event::count(),
        ];
        $vision = "Menjadikan Kalimantan Selatan sebagai pusat pengembangan olahraga prestasi yang unggul, berdaya saing, dan berkarakter, dengan menghasilkan atlet-atlet berkelas nasional dan internasional yang membanggakan Bumi Lambung Mangkurat.";
        $missions = [
            'Mengidentifikasi dan membina bibit-bibit atlet berbakat sejak dini melalui sistem pembinaan berjenjang',
            'Menyediakan sarana dan prasarana olahraga yang memadai dan berkualitas standar nasional',
            'Meningkatkan kualitas pelatih, pembina, dan tenaga keolahragaan melalui pelatihan berkelanjutan',
            'Membangun kerjasama strategis dengan berbagai pihak untuk kemajuan olahraga daerah',
            'Mengembangkan program sport science untuk mendukung peningkatan prestasi atlet'
        ];
        $values = [
            [
                'title' => 'Pembinaan Berkelanjutan',
                'description' => 'Mengembangkan atlet muda berbakat melalui program pembinaan yang sistematis, terstruktur, dan berkesinambungan untuk menciptakan prestasi jangka panjang yang berkelanjutan.'
            ],
            [
                'title' => 'Prestasi Gemilang',
                'description' => 'Meraih prestasi terbaik di tingkat regional, nasional, dan internasional melalui kerja keras, dedikasi tinggi, dan dukungan penuh dari seluruh stakeholder olahraga.'
            ],
            [
                'title' => 'Sportivitas Tinggi',
                'description' => 'Menjunjung tinggi nilai-nilai fair play, integritas, dan sportivitas dalam setiap kompetisi, menjadikan karakter sebagai bagian integral dari pencapaian prestasi.'
            ]
        ];
        $histories = [
            [
                'title' => 'Sejarah Olahraga Kalimantan Selatan',
                'content' => 'Perkembangan olahraga di Kalimantan Selatan tidak terlepas dari peran masyarakat Banua dan dukungan pemerintah daerah dalam membina generasi muda. Beragam permainan tradisional seperti balogo, bagasing, dan permainan rakyat lainnya telah menjadi bagian penting dari budaya masyarakat. Tradisi ini turut membentuk dasar aktivitas fisik masyarakat sebelum masuknya berbagai cabang olahraga modern.

Memasuki masa setelah kemerdekaan, kegiatan olahraga mulai mendapat perhatian lebih melalui pembentukan perkumpulan dan komunitas olahraga di berbagai daerah. Seiring berjalannya waktu, pemerintah provinsi dan kabupaten/kota mulai menyelenggarakan kompetisi tingkat daerah sebagai sarana pembinaan atlet. Upaya pembinaan ini semakin berkembang beberapa dekade berikutnya melalui organisasi olahraga daerah, fasilitas latihan, serta penyelenggaraan event resmi yang lebih terstruktur.'
            ],
            [
                'title' => 'Prestasi di Kancah Nasional',
                'content' => 'Atlet Kalimantan Selatan berpartisipasi secara rutin dalam ajang nasional seperti PORPROV, PORWIL, Kejurnas, dan PON. Sejumlah cabang olahraga seperti pencak silat, dayung, atletik, gulat, dan tinju kerap menjadi penyumbang medali bagi kontingen Kalsel dalam berbagai edisi PON'
            ],
            [
                'title' => 'Komitmen Pemerintah Daerah',
                'content' => 'Pemerintah Provinsi Kalimantan Selatan bersama KONI Kalsel terus meningkatkan sarana dan prasarana olahraga seperti stadion, GOR, dan venue cabang olahraga lainnya. Berbagai program pembinaan atlet, pemberian bantuan prestasi, serta penyelenggaraan event daerah menjadi bagian dari upaya meningkatkan kualitas olahraga di Kalimantan Selatan.'
            ],
            [
                'title' => 'Masa Depan Olahraga Kalimantan Selatan',
                'content' => 'Ke depan, olahraga Kalimantan Selatan diarahkan pada penguatan pembinaan usia dini, peningkatan kualitas pelatih, serta pemanfaatan teknologi pendukung pelatihan. Dengan dukungan berbagai pihak, diharapkan muncul lebih banyak atlet yang mampu berprestasi di tingkat nasional.'
            ]
        ];
        $programs = [
            [
                'icon' => 'bi-trophy-fill',
                'title' => 'Pembinaan Atlet Berbakat',
                'description' => 'Program identifikasi dan pembinaan atlet berbakat sejak usia dini melalui sistem seleksi berjenjang dan pemusatan latihan (Pelatda) dengan didukung oleh pelatih bersertifikat nasional dan internasional.'
            ],
            [
                'icon' => 'bi-heart-pulse-fill',
                'title' => 'Sport Science Center',
                'description' => 'Pusat sport science yang dilengkapi dengan teknologi modern untuk analisis performa atlet, program nutrisi, psikologi olahraga, dan pemulihan cedera untuk mendukung pencapaian prestasi optimal.'
            ],
            [
                'icon' => 'bi-building-fill',
                'title' => 'Infrastruktur Berkualitas',
                'description' => 'Pengembangan dan pemeliharaan sarana prasarana olahraga bertaraf nasional dan internasional seperti stadion, GOR, kolam renang, lapangan atletik, dan fasilitas pendukung lainnya.'
            ],
            [
                'icon' => 'bi-people-fill',
                'title' => 'Pelatihan Pelatih',
                'description' => 'Program peningkatan kompetensi pelatih melalui sertifikasi, workshop, seminar, dan studi banding ke pusat-pusat pelatihan olahraga terbaik di Indonesia dan luar negeri.'
            ],
            [
                'icon' => 'bi-graph-up-arrow',
                'title' => 'Event Olahraga Daerah',
                'description' => 'Penyelenggaraan event olahraga rutin seperti PORPROV, Kejuaraan Daerah, dan kompetisi antar klub untuk menjaring bibit atlet dan meningkatkan iklim kompetisi yang sehat.'
            ],
            [
                'icon' => 'bi-award-fill',
                'title' => 'Sistem Reward Prestasi',
                'description' => 'Program penghargaan dan apresiasi bagi atlet, pelatih, dan pembina yang berprestasi di tingkat nasional dan internasional untuk memotivasi pencapaian prestasi lebih tinggi.'
            ]
        ];
        $caborUnggulan = [
            [
                'name' => 'Pencak Silat',
                'achievement' => 'Kontributor medali terbesar di PON dengan ratusan medali emas, perak, dan perunggu. Atlet Kalsel rutin menjadi andalan Tim Nasional.'
            ],
            [
                'name' => 'Atletik',
                'achievement' => 'Menghasilkan sprinter dan pelari jarak menengah terbaik nasional dengan rekor-rekor yang membanggakan.'
            ],
            [
                'name' => 'Renang',
                'achievement' => 'Perenang Kalsel konsisten meraih medali di kejuaraan nasional dan SEA Games dengan dukungan fasilitas kolam renang modern.'
            ],
            [
                'name' => 'Tinju',
                'achievement' => 'Menjadi salah satu cabor andalan dengan atlet yang berkompetisi di tingkat SEA Games dan Asian Games.'
            ],
            [
                'name' => 'Sepak Bola',
                'achievement' => 'Tim sepak bola Kalsel memiliki prestasi gemilang di kompetisi daerah dan nasional, dengan pembinaan usia muda yang solid.'
            ],
            [
                'name' => 'Bulu Tangkis',
                'achievement' => 'Menghasilkan pemain-pemain muda berbakat yang aktif di kompetisi tingkat nasional dan menjadi bagian dari tim nasional junior.'
            ]
        ];

        return view('web.about.index', compact(
            'hero',
            'stats',
            'vision',
            'missions',
            'values',
            'histories',
            'programs',
            'caborUnggulan'
        ));
    }
}