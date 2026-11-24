<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticleController extends Controller
{
    private function getArticlesData(): array
    {
        return [
            [
                'slug' => '5-tips-merawat-kucing-di-rumah',
                'title' => '5 Tips Merawat Kucing di Rumah',
                'category' => 'Perawatan',
                'date' => '12 Okt 2026',
                'read_time' => '5 mnt baca',
                'image' => 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?q=80&w=800&auto=format&fit=crop',
                'excerpt' => 'Panduan dasar menjaga kebersihan litter box, jadwal makan, grooming rutin, dan stimulasi bermain agar kucing tetap ceria.',
                'content' => [
                    '1. Jaga kebersihan litter box setiap hari agar kucing nyaman buang air dan terhindar dari stres atau masalah saluran kemih.',
                    '2. Berikan pakan berkualitas sesuai usia kucing dan sediakan air minum segar setiap saat.',
                    '3. Sikat bulu secara rutin (terutama untuk bulu panjang) untuk mengurangi risiko hairball sekaligus mempererat bonding.',
                    '4. Sediakan waktu bermain 15-20 menit per hari menggunakan mainan interaktif agar kucing tidak bosan.',
                    '5. Rutin cek kesehatan dan jadwal vaksinasi ke dokter hewan terdekat di Balikpapan.'
                ]
            ],
            [
                'slug' => 'tanda-tanda-anjing-sedang-sakit',
                'title' => 'Tanda-Tanda Anjing Sedang Sakit',
                'category' => 'Kesehatan',
                'date' => '10 Okt 2026',
                'read_time' => '5 mnt baca',
                'image' => 'https://images.unsplash.com/photo-1552053831-71594a27632d?q=80&w=800&auto=format&fit=crop',
                'excerpt' => 'Kenali sinyal awal seperti lesu, hilang nafsu makan, muntah berulang, atau hidung kering agar segera mendapat penanganan tepat.',
                'content' => [
                    'Anjing sering menyembunyikan rasa tidak nyaman pada tahap awal. Perhatikan perubahan perilaku mendadak seperti menjadi terlalu pendiam atau mudah gelisah.',
                    'Gejala fisik yang perlu diwaspadai meliputi penurunan nafsu makan lebih dari 24 jam, muntah atau diare berulang, gusi pucat, serta napas berat.',
                    'Jika gejala muncul atau memburuk, segera hubungi klinik hewan di Balikpapan dan hindari memberikan obat manusia tanpa anjuran dokter hewan.'
                ]
            ],
            [
                'slug' => 'cara-merawat-hamster-dengan-baik',
                'title' => 'Cara Merawat Hamster dengan Baik',
                'category' => 'Perawatan',
                'date' => '5 Okt 2026',
                'read_time' => '4 mnt baca',
                'image' => 'https://images.unsplash.com/photo-1425082661705-1834bfd09dca?q=80&w=800&auto=format&fit=crop',
                'excerpt' => 'Atur kandang berventilasi baik, alas tidur aman tanpa debu berlebih, serta porsi biji-bijian dan sayuran segar yang pas.',
                'content' => [
                    'Gunakan kandang yang cukup luas dan berventilasi baik, serta hindari meletakkannya di bawah paparan sinar matahari langsung atau angin kencang.',
                    'Pilih bedding/alas kandang yang aman dan tidak berdebu tajam, lalu bersihkan area kotoran secara berkala.',
                    'Berikan campuran pakan khusus hamster serta sayuran segar secukupnya, sambil memastikan botol minum selalu terisi air bersih.'
                ]
            ],
            [
                'slug' => 'panduan-merawat-kelinci-agar-sehat',
                'title' => 'Panduan Merawat Kelinci agar Sehat',
                'category' => 'Makanan',
                'date' => '2 Okt 2026',
                'read_time' => '5 mnt baca',
                'image' => 'https://images.unsplash.com/photo-1585110396000-c9ffd4e4b308?q=80&w=800&auto=format&fit=crop',
                'excerpt' => 'Kunci kesehatan kelinci terletak pada asupan hay serat tinggi, air bersih, dan pencernaan yang aktif sepanjang hari.',
                'content' => [
                    'Hay (rumput kering) berserat tinggi merupakan komponen utama pola makan kelinci untuk menjaga kesehatan pencernaan dan mengikis gigi yang terus tumbuh.',
                    'Lengkapi dengan sayuran hijau segar yang dicuci bersih serta pelet khusus kelinci dalam porsi terukur.',
                    'Pastikan kelinci memiliki ruang gerak yang aman dan bebas dari kabel listrik maupun tanaman beracun.'
                ]
            ],
            [
                'slug' => 'tips-merawat-lovebird-di-rumah',
                'title' => 'Tips Merawat Lovebird di Rumah',
                'category' => 'Kesehatan',
                'date' => '28 Sep 2026',
                'read_time' => '4 mnt baca',
                'image' => 'https://images.unsplash.com/photo-1552728089-57bdde30beb3?q=80&w=800&auto=format&fit=crop',
                'excerpt' => 'Jaga kebersihan sangkar, penjemuran pagi hari, dan asupan nutrisi agar lovebird tetap aktif dan sehat.',
                'content' => [
                    'Bersihkan alas sangkar, tempat pakan, dan tempat minum secara rutin agar tidak memicu pertumbuhan jamur maupun bakteri.',
                    'Lakukan penjemuran di pagi hari secukupnya dan hindari membiarkan burung terpapar terik matahari terlalu lama.',
                    'Sediakan pakan biji-bijian berkualitas, jagung muda atau sayuran segar, serta sotong/kalsium sesuai kebutuhan.'
                ]
            ],
            [
                'slug' => 'memahami-bahasa-tubuh-dan-perilaku-anabul',
                'title' => 'Memahami Bahasa Tubuh & Perilaku Anabul',
                'category' => 'Perilaku',
                'date' => '24 Sep 2026',
                'read_time' => '6 mnt baca',
                'image' => 'https://images.unsplash.com/photo-1573865526739-10659fec78a5?q=80&w=800&auto=format&fit=crop',
                'excerpt' => 'Pelajari arti kibasan ekor, posisi telinga, dan suara anabul untuk mengenali rasa nyaman, takut, atau ingin bermain.',
                'content' => [
                    'Setiap hewan peliharaan memiliki cara komunikasi tersendiri lewat gerakan ekor, posisi telinga, postur tubuh, dan vokalisasi.',
                    'Kucing yang mengedip pelan atau menyundulkan kepala biasanya menunjukkan rasa percaya dan nyaman, sedangkan telinga pipih ke belakang bisa menandakan waspada atau stres.',
                    'Mengenali sinyal perilaku sejak dini membantu kamu menciptakan lingkungan yang aman dan ramah bagi anabul.'
                ]
            ],
        ];
    }

    public function index(Request $request)
    {
        $categories = ['Semua', 'Kesehatan', 'Perawatan', 'Makanan', 'Perilaku'];
        $selectedCategory = $request->query('category', 'Semua');
        $articles = collect($this->getArticlesData());

        if ($selectedCategory !== 'Semua' && in_array($selectedCategory, $categories)) {
            $articles = $articles->where('category', $selectedCategory)->values();
        }

        return view('articles.index', compact('articles', 'categories', 'selectedCategory'));
    }

    public function show(string $slug)
    {
        $article = collect($this->getArticlesData())->firstWhere('slug', $slug);

        if (!$article) {
            abort(404);
        }

        return view('articles.show', compact('article'));
    }
}