<?php

namespace Database\Seeders;

use App\Models\Berita;
use Illuminate\Database\Seeder;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        Berita::query()->delete();

        $berita = [
            [
                'category' => 'Berita',
                'title' => 'Ekspedisi Peradaban Kemenyan Sumatera: Mengungkap Jejak Riset, Resin, dan Ritual',
                'image_path' => '1776764138_ekspedisi-peradaban-kemenyan-sumatera--riset--resin--ritual.jpg',
                'status' => 'published',
                'date' => '2025-09-07',
                'created_at' => '2026-04-21 09:35:38',
                'description' => $this->cleanHtml(
                    '<p>Taman Sains Teknologi Herbal dan Hortikultura (TSTH2) melaksanakan <strong>Ekspedisi Peradaban Kemenyan Sumatera</strong> pada Juli–Agustus 2025. Program riset ini dikembangkan untuk menelusuri hubungan antara kemenyan (<i>Styrax</i> spp.), masyarakat, ekosistem hutan, sejarah perdagangan, serta peluang pengembangannya dalam bioekonomi Indonesia.</p>'
                    . '<p>Kemenyan tidak hanya dikenal sebagai hasil hutan bernilai ekonomi. Bagi masyarakat di sejumlah wilayah Sumatera Utara, khususnya Tapanuli dan Humbang Hasundutan, kemenyan merupakan bagian dari kehidupan sosial, budaya, dan pengetahuan yang diwariskan antargenerasi.</p>'
                    . '<p>Melalui ekspedisi ini, TSTH2 berupaya mengungkap bagaimana resin aromatik dari hutan Sumatera membentuk sistem pengelolaan lahan, mata pencaharian masyarakat, tradisi lokal, dan jaringan perdagangan yang berkembang hingga ke pasar internasional.</p>'
                    . '<h2>Menelusuri Jejak Peradaban Kemenyan</h2>'
                    . '<p>Sejak masa perdagangan kuno, kemenyan telah dikenal sebagai salah satu resin aromatik penting. Komoditas ini digunakan dalam berbagai kegiatan budaya, spiritual, pengobatan tradisional, serta perdagangan lintas wilayah.</p>'
                    . '<p>Masyarakat penghasil kemenyan memiliki pengetahuan khusus mengenai pemilihan pohon, penyadapan, pemanenan resin, pembagian lahan, dan pemeliharaan kawasan hutan. Praktik tersebut menunjukkan bahwa kemenyan tidak dapat dipisahkan dari sistem sosial dan ekologis masyarakat setempat.</p>'
                    . '<p>Ekspedisi ini mendokumentasikan pengetahuan tersebut melalui pendekatan etnobotani dan sejarah ekologi. Dokumentasi dilakukan untuk memahami hubungan antara manusia dan hutan sekaligus menjaga pengetahuan lokal agar tetap relevan bagi generasi mendatang.</p>'
                    . '<h2>Menghubungkan Sains dan Pengetahuan Lokal</h2>'
                    . '<p>Ekspedisi Peradaban Kemenyan Sumatera melibatkan berbagai pendekatan keilmuan, mulai dari kimia bahan alam, biologi, ekologi, antropologi, hingga ekonomi.</p>'
                    . '<p>Dari sisi ilmiah, riset diarahkan pada karakterisasi resin dan senyawa volatil yang terkandung di dalamnya. Kajian ini penting untuk memahami kualitas, karakter aroma, dan potensi pemanfaatan kemenyan sebagai bahan baku produk bernilai tambah.</p>'
                    . '<p>Pada aspek ekologi, pengamatan dilakukan terhadap kondisi pohon, habitat, karakteristik tanah, ketinggian wilayah, regenerasi tanaman, serta praktik pengelolaan yang diterapkan masyarakat. Informasi tersebut diperlukan untuk mendukung pengelolaan hutan kemenyan yang produktif dan berkelanjutan.</p>'
                    . '<p>Pendekatan antropologi dan etnobotani juga digunakan untuk menggali pengetahuan masyarakat mengenai kemenyan. Pengetahuan lokal tersebut menjadi bagian penting dalam menjaga keseimbangan antara pemanfaatan ekonomi dan keberlanjutan ekosistem.</p>'
                    . '<h2>Dari Resin Menuju Produk Bernilai Tambah</h2>'
                    . '<p>Kemenyan Sumatera memiliki peluang besar untuk dikembangkan dalam industri parfum, kosmetik alami, aromaterapi, produk perawatan tubuh, kesehatan, dan industri berbasis bahan alam lainnya.</p>'
                    . '<p>Melalui program ini, TSTH2 mulai mengeksplorasi pengembangan ekstrak aromatik, bahan dasar parfum alami, serta formulasi berbasis senyawa bioaktif. Pengembangan tersebut memerlukan proses riset yang mencakup karakterisasi bahan, standardisasi mutu, pengujian keamanan, dan pengembangan teknologi pengolahan.</p>'
                    . '<p>Upaya hilirisasi diharapkan dapat meningkatkan posisi kemenyan dari sekadar bahan mentah menjadi produk yang memiliki nilai ekonomi dan daya saing lebih tinggi.</p>'
                    . '<h2>Masyarakat sebagai Mitra Utama</h2>'
                    . '<p>Ekspedisi ini menempatkan masyarakat lokal sebagai mitra utama dalam pengembangan kemenyan. Di berbagai desa, resin kemenyan masih menjadi salah satu sumber penghidupan penting bagi keluarga petani.</p>'
                    . '<p>Namun, keterbatasan pengolahan dan panjangnya rantai perdagangan menyebabkan nilai ekonomi yang diterima masyarakat belum optimal. Karena itu, TSTH2 mendorong pengembangan model peningkatan nilai tambah yang melibatkan petani dan komunitas lokal.</p>'
                    . '<p>Model tersebut dapat dikembangkan melalui penguatan kelembagaan petani, peningkatan mutu resin, diversifikasi produk, pengembangan koperasi berbasis riset, serta penerapan sistem agroforestri yang berkelanjutan.</p>'
                    . '<p>Pendekatan ini diharapkan dapat meningkatkan kesejahteraan masyarakat sekaligus menjaga keberadaan hutan kemenyan sebagai bagian dari lanskap ekologis dan budaya Sumatera.</p>'
                    . '<h2>Menjaga Warisan, Membangun Masa Depan</h2>'
                    . '<p>Bagi TSTH2, kemenyan merupakan <strong>warisan hidup</strong> yang menghubungkan alam, ilmu pengetahuan, budaya, dan ekonomi masyarakat.</p>'
                    . '<p>Ekspedisi Peradaban Kemenyan Sumatera menjadi langkah awal untuk membangun basis pengetahuan yang lebih kuat mengenai biodiversitas, praktik tradisional, potensi industri, dan masa depan pengelolaan kemenyan.</p>'
                    . '<p>Melalui integrasi antara kearifan lokal dan sains modern, Sumatera diharapkan tidak hanya dikenal sebagai wilayah penghasil resin, tetapi juga sebagai pusat pengetahuan, inovasi, dan pengembangan produk berbasis kemenyan.</p>'
                    . '<p>Program ini menegaskan komitmen TSTH2 untuk menghasilkan riset yang tidak berhenti pada publikasi ilmiah, tetapi juga memberikan manfaat nyata bagi masyarakat, kelestarian lingkungan, penguatan ekonomi daerah, dan pengembangan bioekonomi Indonesia.</p>'
                ),
            ],
            [
                'category' => 'Berita',
                'title' => 'Kutipan Kesan terhadap TSTH2',
                'image_path' => '1776766424_kutipan-kesan-terhadap-tsth2.png',
                'status' => 'published',
                'date' => '2026-04-21',
                'created_at' => '2026-04-21 10:13:44',
                'description' => $this->cleanHtml(
                    '<p>Rabu, 1 April 2026 — oleh Ossy Dermawan</p>'
                    . '<p><br>“Kementerian ATR/BPN mendukung penuh ikhtiar dan niat baik dalam menunjukkan kemandirian pangan bagi masyarakat kita. Tentunya kepastian tata ruang dan kepastian atas tanah menjadi aspek utama yang akan diberikan oleh Kementerian ATR/BPN.”<br>“Tentunya kami sangat mengapresiasi apa yang telah dilakukan di Institut Teknologi Del maupun TSTH2. Jika kita ingin mengambil keputusan, menetapkan kebijakan, ataupun menganalisis suatu permasalahan, hal tersebut harus didasarkan pada data, bukan semata pada asumsi atau prediksi.”<br>________________________________________<br>Rabu, 1 April 2026 — oleh Luhut Binsar Pandjaitan<br>“Menurut saya, apa pun yang mau kita kerjakan, itu dalam konteks ketahanan harus ada studi atau riset. Jadi dengan studi riset ini kita punya data. Data itulah yang nanti kita bisa menjalankan. Jadi tidak bisa asal mau kita saja.”<br>“Harus kita padukan dalam satu program teamwork yang bagus. Jadi harus berperan semua. Tadi saya kira kita sudah lihat dari semua bidang menyampaikan pikirannya, semua studi tinggal sekarang bagaimana kita melaksanakan.”</p>'
                    . '<p>1 April 2026 — Victor Tinambunan (Ephorus HKBP)<br><br>"Pengelolaannya TSTH2 ini harus senantiasa memperhatikan kelestarian lingkungan hidup dan menghormati hak-hak masyarakat adat. Tanggung jawab kita kepada generasi mendatang adalah mewariskan mata air, bukan air mata,"<br>Sabtu, 24 Januari 2026 — oleh Surya - Wakil Gubernur Sumut<br><br>“TSTH2 bukan sekadar proyek daerah atau laboratorium penelitian. Kawasan ini adalah ladang masa depan, tempat ilmu pengetahuan tumbuh dari desa dan dataran tinggi Humbang Hasundutan untuk berkontribusi nyata bagi ekonomi nasional.”<br>“Kondisi ini menjadi tantangan sekaligus peluang besar. Melalui TSTH2, kami ingin menjadikan Sumatera Utara sebagai sentra riset dan produksi benih unggul adaptif lokal, sekaligus mendukung kemandirian benih hortikultura di Sumatera dan sekitarnya.”<br>“Target akhirnya adalah peningkatan pendapatan petani, penciptaan lapangan kerja baru, regenerasi petani muda, dan penguatan ekonomi desa.”<br>“TSTH2 adalah perwujudan konkret dari semangat membangun dari kekuatan lokal, memajukan dengan ilmu pengetahuan, dan membuka jalan bagi Indonesia tampil sebagai kekuatan bioekonomi global.”<br>“Kami memastikan TSTH2 tidak berhenti di riset, tetapi bergerak sampai ke hilirisasi dan pasar.”<br>“Pemerintah Provinsi Sumatera Utara siap berjalan bersama pemerintah pusat dan seluruh pemangku kepentingan untuk menjaga keberlanjutan TSTH2 sebagai warisan inovasi Indonesia bagi generasi mendatang.”<br>24 Januari 2026 - Vickner Sinaga (Bupati Dairi)<br><br>“Kami berharap keberadaan TSTH2 tidak hanya memberikan manfaat bagi Kabupaten Humbang Hasundutan, tetapi juga bagi Kabupaten Dairi dan wilayah sekitarnya, khususnya dalam pengembangan sektor pertanian, herbal, dan hortikultura yang berkelanjutan"</p>'
                    . '<p>19 September 2025 - Raja Juli Antoni (Menteri Kehutanan)<br><br>"Taman Sains Teknologi Herbal dan Hortikultura ini merupakan KHDTK Kawasan Hutan Dengan Tujuan Khusus, ada 35 KHDTK di Indonesia dan ini merupakan salah satu yang paling baru. Dengan segala otoritas yang kami miliki di Kehutanan kami akan mendukung sepenuhnya pengembangan KHDTK TSTH2 ini,"&nbsp;<br>"TSTH2 ini sangat sejalan dengan program prioritas Pak Presiden Prabowo Subianto terkait food estate dan ketahanan pangan, dimana membutuhkan bibit dan tanaman yang berkualitas,"</p>'
                    . '<p>19 Sept 2025 - Airlangga Hartarto (Menko Perekonomian)<br><br>“Saya berharap bahwa TSTH ini betul-betul bisa mengembangkan genome sequencing dan juga untuk produk yang bisa nanti langsung link and match dengan industrinya. Kami akan terus dorong industri yang membutuhkan bahan baku agro untuk terus mengembangkan bibitnya,”&nbsp;<br>“Untuk itu, kami mengapresiasi dibangunnya TSTH2 di Humbang Hasundutan supaya dapat mendorong kemandirian pangan nasional dan hilirisasi SDA unggulan. Harapannya, kawasan ini dapat mendukung riset dan hilirisasi produk pertanian, khususnya herbal dan hortikultura, sebagai bahan baku industri farmasi dan juga industri mamin,”&nbsp;<br>19 September 2025 — oleh Zulkifli Hasan - Menteri Koordinator (Menko) Bidang Pangan<br>"Kemandirian pangan akan semakin kuat dengan dukungan riset, teknologi, dan pemanfaatan sumber daya lokal seperti tanaman herbal. TSTH2 bisa jadi lokomotifnya,"</p>'
                    . '<p>19 September 2025 — oleh Luhut Binsar Pandjaitan<br>"Inovasi yang lahir di sini tentu tidak boleh berhenti di laboratorium. Harus masuk industri, mengisi pasar, dan memberi nilai tambah ekonomi. Ini bagian dari strategi besar kita dalam membangun kemandirian bahan baku nasional,"</p>'
                    . '<p>19 Sept 2025 - Bobby Nasution (Gubernur Sumatera Utara)<br>“Melalui langkah kolaborasi ini, kita semua yakin pengembangan TSTH2 ini akan memberikan inovasi dan solusi atas tantangan dan permasalahan pertanian kita, sehingga membawa dampak nyata bagi ketahanan pangan nasional khususnya di Provinsi Sumatera Utara,”&nbsp;<br>11 Juli 2025 — Ni Luh Puspa (Wakil Menteri Pariwisata RI)<br><br>“TSTH2 adalah pusat penelitian bibit unggul dan tanaman herbal berskala internasional. Ini sejalan dengan program Pariwisata Naik Kelas Kemenparekraf, yang mendorong destinasi berkualitas dan berbasis minat khusus seperti agrowisata, wisata edukasi, dan gastronomi,”<br>“Kami berharap inovasi seperti ini bisa dikembangkan untuk mendukung sektor pariwisata,”</p>'
                    . '<p>18 Mei 2025 — oleh Gibran Rakabuming Raka - Wakil Presiden RI</p>'
                    . '<p><br>“Saya baru saja meninjau Taman Sains Teknologi Herbal dan Hortikultura (TSTH2) di Humbang Hasundutan, Sumatera Utara, yang telah melakukan riset dan hilirisasi produk herbal dan hortikultura untuk mendukung visi Presiden Prabowo Subianto dalam mewujudkan kemandirian pangan nasional.”<br>“Saya sangat terkesan dengan pengembangan hilirisasi kemenyan yang dilakukan di TSTH2. Ini adalah contoh nyata bagaimana kita dapat meningkatkan nilai tambah produk lokal dan memanfaatkan potensi sumber daya alam kita. Saya berharap hilirisasi kemenyan dapat menjadi contoh bagi pengembangan produk lokal lainnya.”<br>“TSTH2 dapat menjadi pusat penyedia bibit unggul dalam negeri dan mempercepat swasembada pangan nasional. Generasi muda harus dilibatkan aktif dalam pertanian dengan memanfaatkan teknologi dan inovasi yang dikembangkan di TSTH2. Dengan demikian, Indonesia dapat meningkatkan kemandirian pangannya dan menjadi lebih maju di masa depan.”</p>'
                    . '<p><br>15 April 2025 — Sherly Tjoanda Laos (Gubernur Maluku Utara)<br><br><br>“Kami sangat mengapresiasi kesempatan ini. Dari Taman STH2, saya melihat harapan baru bagi masa depan ketahanan pangan Indonesia Timur. Kami berharap riset-riset yang dilakukan di sini dapat menghasilkan bibit unggul beras, rica, dan tomat yang tahan terhadap hama dan cuaca ekstrem—disesuaikan dengan kondisi geografis Maluku Utara, Maluku, dan Papua,”<br>“Indonesia memiliki banyak peneliti muda dan cerdas. Dengan dukungan yang tepat, mereka mampu menciptakan inovasi yang menjawab tantangan pangan kita. Dari Humbang, Sumatera Utara, kami membawa pulang semangat dan ilmu untuk memperkuat pertanian dan kedaulatan pangan di timur Indonesia,”</p>'
                    . '<p><br>15 April 2025 - Dr. Oloan P Nababan (Bupati Humbang Hasundutan)<br><br>“Kami sangat mengharapkan agar program Food Estate dan TSTH2 berkelanjutan. Kami juga minta dukungan kepada bapak Ketua DEN Luhut Binsar Pandjaitan, agar program Sekolah Rakyat di Kabupaten Humbahas, sebagai salah satu misi Presiden RI agar terwujud”</p>'
                    . '<p>3 Mar 2025 - Diana Kusumastuti (Wakil Menteri Pekerjaan Umum (PU)<br><br>"Tidak hanya berfokus pada produksi, TSTH2 juga dirancang untuk menjadi pusat penelitian berstandar internasional yang akan mengembangkan obat-obatan herbal berbasis riset ilmiah serta menjadi sumber bibit unggul untuk sektor pertanian, khususnya hortikultura, di wilayah Kab. Humbang Hasundutan"&nbsp;<br>11 Des 2024 - Satryo Soemantri Brodjonegoro (Menteri Pendidikan Tinggi, Sains, dan Teknologi (Mendikti Saintek)<br><br>“TSTH2 ini sangat layak dijadikan kawasan sains dan teknologi. Dengan status yang baru akan lebih banyak peluang dan insentif dan kemungkinan menjadi lebih besar karena hal ini sangat dibutuhkan oleh Indonesia,”&nbsp;<br>“Selain teknologi genomik, akan diterapkan pula teknologi lain di bidang pertanian, seperti teknologi untuk irigasi hingga penggunaan kecerdasan buatan (AI) untuk membantu program pertanian,” &nbsp;</p>'
                    . '<p>16 Oktober 2024 - Joko Widodo (Presiden Indonesia)<br><br>"Hujan dan panas yang sulit diprediksi menyebabkan produksi pangan hampir di semua negara menurun, sehingga dunia kini menghadapi ketakutan akan krisis pangan,"</p>'
                    . '<p>“ Di negara kita sendiri saya lihat riset-riset pangan dan hortikultura masih jauh ketinggalan dari negara lain, misalnya urusan kopi saja, produksi per hektar kita cuma 2-2,3 ton per hektar, negara lain bisa 8-9 ton per hektar. Artinya bibit, benih unggul yang kita miliki kalah dari mereka. Padi juga sama, per hektar kita baru 5,2 ton negara lain bisa sampai 7 ton, artinya riset di sini kita masih kalah dengan negara lain,"</p>'
                    . '<p>“Saya berharap dengan adanya Pusat Riset ini, hasil pertanian seperti kemenyan, kopi, padi, kentang, bawang merah, dan bawang putih dapat ditingkatkan produktivitasnya. Serta pentingnya kerjasama dengan berbagai negara untuk mendapatkan bibit unggul yang dapat meningkatkan hasil pertanian Indonesia,”</p>'
                    . '<p><br>25 Agt 2024 - Sahat Manaor Pangabean (Kepala Badan Karantina Indonesia)<br><br>“Ini adalah Proyek Strategis Nasional dan ini bagus karena ini kerja sama antara Indonesia dan China. Keanekaragaman hayati kita ini perlu kita identifikasi, perlu kita kawal dengan baik, kita jaga dengan baik. Nah itu menunjukkan kita sebenarnya negara yang punya keanekaragaman hayati,”&nbsp;<br>“Bahwa ini juga sudah diperiksa hasilnya, tidak mengandung nama penyakit dan juga kalau kita perhatikan tadi ada barcode-nya, ada traceability di situ. Jadi semua data terkait dengan tanaman ini ada semua dan bisa kita melakukan traceability. Nah ini data yang masuk dari karantina itu ada sekitar 1.325 jenis yang terkoleksi di data di karantina,”</p>'
                    . '<p>23 Feb 2023 - Edy Rahmayadi (Gubernur Sumatera Utara)<br><br>"Ini akan sangat membantu perkembangan pertanian kita terutama dalam hal riset dan sistem pertanian, kita tentu akan berikan dukungan penuh,"&nbsp;<br>"Teknologi akan sangat membantu pertanian melalui rekayasa genetika tanaman, bio teknologi dan lainnya,"</p>'
                ),
            ],
            [
                'category' => 'Berita',
                'title' => 'Delegasi Belanda–Indonesia Kunjungi TSTH2 untuk Mendorong Pertanian dan Sistem Pangan Berkelanjutan',
                'image_path' => '1785407059_delegasi-belanda-indonesia-kunjungi-tsth2-untuk-mendorong-pertanian-dan-sistem-pangan-berkelanjutan.jpg',
                'status' => 'published',
                'date' => '2025-06-18',
                'created_at' => '2026-07-30 10:24:19',
                'description' => $this->cleanHtml(
                    '<p><strong>18 Juni 2025</strong> — Taman Sains Teknologi Herbal dan Hortikultura (TSTH2) menerima kunjungan strategis delegasi Pemerintah Indonesia dan Belanda untuk menjajaki peluang kolaborasi dalam pengembangan pertanian dan sistem pangan berkelanjutan.</p>'
                    . '<p>Kunjungan ini menjadi momentum penting dalam memperkuat hubungan Indonesia–Belanda melalui pengembangan riset, investasi, teknologi pertanian, penguatan sektor perbenihan, serta peningkatan kapasitas petani lokal.</p>'
                    . '<p>Delegasi Belanda dipimpin oleh <strong>Guido Landheer</strong>, Wakil Menteri Pertanian, Perikanan, Kualitas Pangan, dan Alam, bersama <strong>Michel Sweers</strong>, Wakil Menteri Hubungan Ekonomi Luar Negeri. Kehadiran kedua delegasi tersebut menegaskan komitmen bersama dalam mendorong sistem pertanian yang lebih produktif, inovatif, dan berkelanjutan.</p>'
                    . '<h2>Mengangkat Potensi Komoditas Sumatera Utara</h2>'
                    . '<p>Dalam kunjungan tersebut, delegasi mendiskusikan potensi berbagai komoditas unggulan Sumatera Utara, antara lain kemenyan, kunyit, bunga telang, ubi jalar, dan bawang putih.</p>'
                    . '<p>Komoditas-komoditas tersebut memiliki nilai strategis, baik sebagai sumber pangan maupun bahan baku untuk produk herbal, kosmetik, kesehatan, dan industri berbasis biodiversitas lainnya. Pengembangan komoditas lokal juga dinilai berpotensi memperkuat perekonomian masyarakat sekaligus membuka peluang pasar yang lebih luas.</p>'
                    . '<p>TSTH2 memperkenalkan pendekatan pengembangan pertanian yang mengintegrasikan kegiatan riset, budidaya, produksi bahan baku, penerapan teknologi, dan hilirisasi produk. Melalui pendekatan tersebut, hasil penelitian diharapkan dapat memberikan manfaat nyata bagi petani, pelaku industri, dan masyarakat.</p>'
                    . '<h2>Dari Benih hingga Smart Farming</h2>'
                    . '<p>Salah satu fokus utama dalam pertemuan ini adalah penguatan sektor perbenihan. Organisasi Belanda, termasuk <strong>SeedNL</strong>, berbagi berbagai inisiatif yang berkaitan dengan peningkatan kualitas benih, pelatihan petani, pengembangan kapasitas sumber daya manusia, serta penerapan teknologi pertanian cerdas atau <i>smart farming</i>.</p>'
                    . '<p>Benih berkualitas merupakan fondasi penting dalam membangun sistem pertanian yang tangguh. Ketersediaan benih unggul dapat mendukung peningkatan produktivitas, mutu hasil pertanian, serta kemampuan tanaman menghadapi perubahan lingkungan.</p>'
                    . '<p>Selain itu, pemanfaatan teknologi berbasis data, sistem pemantauan tanaman, dan praktik budidaya yang efisien juga menjadi bagian penting dalam pengembangan pertanian masa depan. Teknologi tersebut dapat membantu petani mengambil keputusan yang lebih tepat sekaligus meningkatkan efisiensi penggunaan sumber daya.</p>'
                    . '<h2>Membuka Peluang Riset dan Investasi Bersama</h2>'
                    . '<p>Pertemuan di TSTH2 membuka peluang kolaborasi yang lebih luas antara pemerintah, institusi riset, organisasi internasional, pelaku industri, dan komunitas pertanian.</p>'
                    . '<p>Peluang tersebut mencakup penelitian bersama, pertukaran pengetahuan, pengembangan teknologi pertanian, peningkatan kapasitas petani, investasi, serta pengembangan produk berbasis komoditas unggulan daerah.</p>'
                    . '<p>Kolaborasi lintas negara diharapkan tidak hanya menghasilkan kemajuan teknologi, tetapi juga membangun rantai nilai pertanian yang lebih inklusif. Dengan demikian, manfaat inovasi dapat dirasakan secara langsung oleh masyarakat dan petani sebagai pelaku utama sektor pertanian.</p>'
                    . '<h2>TSTH2 sebagai Titik Temu Inovasi Global</h2>'
                    . '<p>Melalui kunjungan ini, TSTH2 menegaskan perannya sebagai ruang kolaborasi yang mempertemukan kekayaan biodiversitas Indonesia dengan pengetahuan, teknologi, dan jejaring global.</p>'
                    . '<p>Sinergi Indonesia–Belanda diharapkan dapat mempercepat pengembangan pertanian berkelanjutan, memperkuat ketahanan pangan, meningkatkan daya saing komoditas lokal, serta membuka peluang baru bagi Sumatera Utara dalam ekosistem pertanian dan bioekonomi global.</p>'
                    . '<p>Kunjungan tersebut menjadi langkah awal dalam membangun kolaborasi jangka panjang yang menghubungkan riset, inovasi, investasi, dan pemberdayaan petani untuk menciptakan sistem pangan yang lebih tangguh bagi masa depan.</p>'
                ),
            ],
            [
                'category' => 'Berita',
                'title' => 'Dari TSTH2, Riset Benih Bawang Putih Menguatkan Jalan Menuju Swasembada',
                'image_path' => '1785488094_dari-tsth2-riset-benih-bawang-putih-menguatkan-jalan-menuju-swasembada.jpg',
                'status' => 'published',
                'date' => '2025-06-03',
                'created_at' => '2026-07-31 08:54:54',
                'description' => $this->cleanHtml(
                    '<p><strong>03 Juni 2025</strong> — Program riset budidaya dan pengembangan benih bawang putih yang dijalankan Taman Sains Teknologi Herbal dan Hortikultura (TSTH2) bersama Kementerian Pertanian Republik Indonesia resmi ditandai melalui penandatanganan Nota Kesepahaman atau <i>Memorandum of Understanding</i> (MoU) antara Institut Teknologi Del dan Kementerian Pertanian.</p>'
                    . '<p>Kerja sama ini menjadi langkah strategis untuk memperkuat sistem perbenihan bawang putih nasional melalui kegiatan riset, pengembangan teknologi budidaya, serta produksi benih berkualitas. Program tersebut diharapkan dapat memberikan kontribusi terhadap peningkatan produksi dalam negeri dan mendukung upaya menuju swasembada bawang putih Indonesia.</p>'
                    . '<p>Dalam pelaksanaannya, TSTH2 akan menjadi pusat penelitian dan pengembangan benih bawang putih. Salah satu varietas yang akan dikembangkan melalui program ini adalah <strong>Sangga Sembalun</strong>, varietas bawang putih lokal yang memiliki potensi untuk diperbanyak dan dikembangkan sebagai bagian dari penguatan produksi nasional.</p>'
                    . '<h2>Membangun Fondasi Perbenihan Bawang Putih</h2>'
                    . '<p>Ketersediaan benih berkualitas menjadi salah satu faktor penting dalam meningkatkan produktivitas bawang putih. Benih yang sehat, bermutu, dan memiliki karakter varietas yang terjaga akan mendukung pertumbuhan tanaman serta menghasilkan produksi yang lebih optimal.</p>'
                    . '<p>Melalui kerja sama ini, kegiatan pengembangan bawang putih akan dilakukan dengan pendekatan berbasis riset. Program tidak hanya diarahkan pada produksi benih, tetapi juga pada pengamatan pertumbuhan, evaluasi produktivitas, pengujian adaptasi varietas, pemeliharaan kesehatan tanaman, serta penyempurnaan teknik budidaya.</p>'
                    . '<p>Hasil penelitian diharapkan dapat menghasilkan rekomendasi budidaya yang sesuai dengan kondisi lingkungan dan mendukung pengembangan benih bawang putih secara berkelanjutan.</p>'
                    . '<h2>TSTH2 sebagai Pusat Riset dan Pengembangan</h2>'
                    . '<p>TSTH2 memiliki ekosistem yang mengintegrasikan kegiatan penelitian, fasilitas laboratorium, rumah kaca, lahan budidaya, serta pengembangan teknologi pertanian. Dukungan tersebut memungkinkan proses penelitian dan produksi benih dilakukan secara terintegrasi, mulai dari tahap awal pengembangan hingga penerapannya di lapangan.</p>'
                    . '<p>Sebagai pusat penelitian dan pengembangan, TSTH2 diharapkan menjadi ruang kolaborasi antara pemerintah, perguruan tinggi, peneliti, petani, dan berbagai pemangku kepentingan di sektor pertanian.</p>'
                    . '<p>Kolaborasi tersebut diperlukan agar inovasi yang dihasilkan tidak berhenti pada tahap penelitian, tetapi dapat diterapkan untuk menjawab kebutuhan produksi bawang putih dalam negeri.</p>'
                    . '<p>Program ini juga membuka peluang bagi peningkatan kapasitas petani dan tenaga teknis melalui kegiatan pelatihan, pendampingan, serta transfer pengetahuan mengenai produksi benih dan teknologi budidaya bawang putih.</p>'
                    . '<h2>Sangga Sembalun sebagai Salah Satu Varietas yang Dikembangkan</h2>'
                    . '<p>Sangga Sembalun menjadi salah satu varietas yang akan dikembangkan dalam program riset ini. Pengembangan varietas tersebut akan diarahkan untuk mendukung ketersediaan benih, menjaga mutu varietas, serta meningkatkan potensi produksinya.</p>'
                    . '<p>Meskipun Sangga Sembalun menjadi salah satu fokus pengembangan, program riset ini tidak terbatas pada satu varietas. Ke depan, penelitian dapat diperluas terhadap berbagai varietas bawang putih lain yang memiliki potensi untuk dikembangkan sesuai dengan karakteristik wilayah budidaya.</p>'
                    . '<p>Pendekatan tersebut diharapkan dapat menghasilkan pilihan varietas yang lebih beragam serta memperkuat ketahanan sistem produksi bawang putih nasional.</p>'
                    . '<h2>Mendukung Kemandirian Bawang Putih Nasional</h2>'
                    . '<p>Penandatanganan MoU antara Institut Teknologi Del dan Kementerian Pertanian menjadi awal dari kolaborasi riset yang menghubungkan ilmu pengetahuan, teknologi, dan kebutuhan pembangunan pertanian nasional.</p>'
                    . '<p>Melalui pengembangan benih berbasis penelitian, kerja sama ini diharapkan dapat memperkuat ketersediaan benih bermutu, meningkatkan kapasitas produksi, serta mendukung pengembangan kawasan budidaya bawang putih secara berkelanjutan.</p>'
                    . '<p>Program ini sekaligus menegaskan peran TSTH2 sebagai pusat riset dan inovasi pertanian yang berorientasi pada penyelesaian persoalan nyata di lapangan.</p>'
                    . '<p>Dengan sinergi antara pemerintah, institusi pendidikan, peneliti, dan petani, pengembangan benih bawang putih di TSTH2 diharapkan menjadi salah satu langkah penting dalam membangun kemandirian serta memperkuat jalan Indonesia menuju swasembada bawang putih.</p>'
                ),
            ],
            [
                'category' => 'Berita',
                'title' => 'Belajar dari Lahan: Kabupaten Solok Menggali Inovasi Hortikultura di TSTH2',
                'image_path' => '1785488833_dari-solok-ke-tsth2-bertukar-pengetahuan-menumbuhkan-inovasi-hortikultura.jpg',
                'status' => 'published',
                'date' => '2025-05-21',
                'created_at' => '2026-07-31 09:07:13',
                'description' => $this->cleanHtml(
                    '<p><strong>21 Mei 2025</strong> — Taman Sains Teknologi Herbal dan Hortikultura (TSTH2) menerima kunjungan Dinas Pertanian Kabupaten Solok bersama perwakilan kelompok tani dalam rangka studi banding pertanian. Kunjungan ini menjadi ruang berbagi pengetahuan mengenai pengolahan lahan dan berbagai inovasi yang dapat mendukung pengembangan komoditas hortikultura.</p>'
                    . '<p>Pertemuan tersebut tidak hanya menjadi agenda kunjungan kelembagaan, tetapi juga kesempatan untuk mempertemukan pengalaman petani di lapangan dengan pendekatan riset dan teknologi yang dikembangkan di TSTH2.</p>'
                    . '<p>Melalui kunjungan ini, para peserta dapat melihat secara langsung bagaimana kegiatan penelitian, pengelolaan lahan, budidaya tanaman, dan pengembangan teknologi pertanian dapat diintegrasikan dalam satu ekosistem.</p>'
                    . '<h2>Belajar dari Lahan, Bertukar Pengalaman</h2>'
                    . '<p>Pengolahan lahan menjadi salah satu fokus utama dalam studi banding ini. Tahap tersebut memiliki peran penting karena kondisi dan pengelolaan lahan akan memengaruhi pertumbuhan tanaman, efisiensi penggunaan input pertanian, serta hasil produksi.</p>'
                    . '<p>Dalam kegiatan ini, peserta berdiskusi mengenai pentingnya memahami karakteristik lahan sebelum menentukan teknik budidaya. Pengolahan yang tepat perlu mempertimbangkan kondisi tanah, kebutuhan tanaman, ketersediaan air, serta keberlanjutan lahan untuk musim tanam berikutnya.</p>'
                    . '<p>Pengalaman kelompok tani dari Kabupaten Solok juga menjadi bagian penting dalam diskusi. Berbagai praktik yang telah diterapkan di tingkat petani dapat menjadi bahan pembelajaran bersama, sekaligus membuka ruang untuk mengembangkan pendekatan yang lebih sesuai dengan kebutuhan di lapangan.</p>'
                    . '<h2>Mendorong Inovasi Hortikultura</h2>'
                    . '<p>Selain pengolahan lahan, kunjungan ini membahas peluang penerapan inovasi dalam pengembangan tanaman hortikultura. Inovasi tidak selalu berarti penggunaan teknologi yang kompleks, tetapi dapat dimulai dari perbaikan cara budidaya, pemilihan bahan tanam, pengelolaan air, pemeliharaan tanaman, hingga pengolahan hasil pertanian.</p>'
                    . '<p>TSTH2 memperkenalkan pendekatan pengembangan pertanian yang menghubungkan riset dengan praktik budidaya. Melalui pendekatan tersebut, setiap inovasi diharapkan dapat menjawab kebutuhan nyata petani, meningkatkan efisiensi produksi, serta mendukung kualitas dan keberlanjutan hasil pertanian.</p>'
                    . '<p>Pertukaran pengetahuan ini juga menunjukkan pentingnya kolaborasi antara pemerintah daerah, institusi penelitian, dan kelompok tani. Ketiga pihak memiliki peran yang saling melengkapi dalam memastikan teknologi dan hasil penelitian dapat diterapkan secara efektif.</p>'
                    . '<h2>Petani sebagai Mitra Utama Inovasi</h2>'
                    . '<p>Kehadiran kelompok tani dalam studi banding ini menegaskan bahwa petani bukan hanya penerima teknologi, tetapi juga mitra utama dalam pengembangan inovasi pertanian.</p>'
                    . '<p>Pengetahuan dan pengalaman petani dalam menghadapi kondisi lahan, cuaca, serangan organisme pengganggu, serta dinamika produksi merupakan informasi penting bagi pengembangan riset yang relevan.</p>'
                    . '<p>Karena itu, proses berbagi pengetahuan perlu berlangsung dua arah. Institusi penelitian dapat memperkenalkan pendekatan ilmiah dan teknologi, sementara petani menyampaikan kebutuhan, tantangan, dan pengalaman praktis dari lapangan.</p>'
                    . '<p>Kolaborasi tersebut dapat menghasilkan solusi yang lebih mudah diterapkan, tepat guna, dan sesuai dengan karakteristik wilayah pertanian.</p>'
                    . '<h2>Menumbuhkan Kolaborasi dari Pertukaran Pengetahuan</h2>'
                    . '<p>Kunjungan Dinas Pertanian Kabupaten Solok dan kelompok tani ke TSTH2 diharapkan menjadi awal dari komunikasi dan pertukaran pengetahuan yang berkelanjutan.</p>'
                    . '<p>Melalui studi banding ini, peserta memperoleh perspektif baru mengenai pengelolaan lahan dan inovasi hortikultura, sementara TSTH2 mendapat kesempatan untuk memahami lebih jauh kebutuhan dan pengalaman petani dari daerah lain.</p>'
                    . '<p>TSTH2 terus mendorong terciptanya ruang kolaborasi yang mempertemukan pemerintah, peneliti, tenaga teknis, dan masyarakat pertanian. Dengan berbagi pengetahuan dan pengalaman, berbagai tantangan di sektor pertanian dapat dihadapi melalui pendekatan yang lebih adaptif, inovatif, dan berkelanjutan.</p>'
                    . '<p>Dari kunjungan ini, satu hal menjadi semakin jelas: kemajuan pertanian tidak hanya tumbuh dari teknologi, tetapi juga dari keterbukaan untuk saling belajar.</p>'
                ),
            ],
            [
                'category' => 'Berita',
                'title' => 'Menkes Melihat Masa Depan Herbal Indonesia di TSTH2',
                'image_path' => '1785492282_menkes-melihat-masa-depan-herbal-indonesia-di-tsth2.jpg',
                'status' => 'published',
                'date' => '2025-07-11',
                'created_at' => '2026-07-31 10:04:42',
                'description' => $this->cleanHtml(
                    '<p><strong>11 Juli 2025</strong> — Menteri Kesehatan Republik Indonesia, <strong>Budi Gunadi Sadikin</strong>, mengunjungi Taman Sains Teknologi Herbal dan Hortikultura (TSTH2) untuk melihat secara langsung potensi kawasan tersebut dalam mendukung pengembangan sektor herbal nasional. Kunjungan ini membuka peluang penguatan riset, standardisasi bahan alam, dan hilirisasi produk herbal berbasis biodiversitas Indonesia.</p>'
                    . '<p>Kunjungan tersebut menjadi momentum penting untuk memperkenalkan ekosistem TSTH2 yang mengintegrasikan kekayaan biodiversitas, kegiatan penelitian, pengembangan bahan baku, teknologi pengolahan, hingga hilirisasi produk herbal.</p>'
                    . '<p>Indonesia memiliki keragaman tanaman berkhasiat yang sangat besar. Namun, potensi tersebut membutuhkan dukungan riset, standardisasi, teknologi, dan kolaborasi lintas sektor agar dapat dikembangkan menjadi produk kesehatan yang aman, bermutu, dan berdaya saing.</p>'
                    . '<h2>Menghubungkan Biodiversitas dengan Riset Kesehatan</h2>'
                    . '<p>Dalam kunjungan tersebut, TSTH2 memperkenalkan potensi pengembangan berbagai tanaman herbal yang berasal dari Sumatera Utara dan wilayah lain di Indonesia.</p>'
                    . '<p>Beragam tanaman tersebut tidak hanya menjadi bagian dari pengetahuan tradisional masyarakat, tetapi juga menyimpan potensi untuk dikembangkan melalui pendekatan ilmiah. Proses pengembangannya meliputi identifikasi tanaman, budidaya, produksi bahan baku, ekstraksi, karakterisasi senyawa, pengujian aktivitas biologis, hingga pengembangan prototipe produk.</p>'
                    . '<p>Pendekatan ini diperlukan untuk memastikan bahwa pemanfaatan tanaman herbal didukung oleh data ilmiah dan standar mutu yang dapat dipertanggungjawabkan.</p>'
                    . '<p>Melalui integrasi riset pertanian dan kesehatan, tanaman herbal diharapkan tidak hanya dimanfaatkan sebagai bahan mentah, tetapi juga dikembangkan menjadi produk bernilai tambah yang memberikan manfaat lebih luas bagi masyarakat.</p>'
                    . '<h2>Dari Tanaman hingga Produk Herbal</h2>'
                    . '<p>TSTH2 dikembangkan sebagai ekosistem riset yang menghubungkan seluruh proses pengembangan herbal dari hulu hingga hilir. Proses tersebut dimulai dari pengumpulan dan konservasi sumber daya genetik, budidaya tanaman, pengelolaan bahan baku, penelitian laboratorium, hingga pengembangan produk.</p>'
                    . '<p>Model ini memungkinkan setiap tahapan dilakukan secara lebih terukur dan terdokumentasi. Kualitas bahan tanaman dapat ditelusuri sejak proses budidaya, sedangkan kandungan kimia dan potensi biologisnya dapat dipelajari melalui penelitian laboratorium.</p>'
                    . '<p>TSTH2 juga mengembangkan riset terhadap berbagai tanaman potensial, seperti temulawak, meniran, kemenyan, bangun-bangun, temu putih, dan komoditas herbal lainnya. Tanaman-tanaman tersebut memiliki peluang untuk dikembangkan menjadi bahan baku terstandar maupun prototipe produk kesehatan dan perawatan tubuh.</p>'
                    . '<p>Dengan dukungan fasilitas penelitian yang terus diperkuat, TSTH2 diharapkan dapat mempercepat transformasi kekayaan hayati Indonesia menjadi inovasi yang sesuai dengan kebutuhan masyarakat dan industri.</p>'
                    . '<h2>Memperkuat Hilirisasi Herbal Nasional</h2>'
                    . '<p>Salah satu tantangan dalam pengembangan herbal Indonesia adalah masih terbatasnya pengolahan bahan baku menjadi produk bernilai tambah. Berbagai komoditas hayati masih dipasarkan dalam bentuk bahan mentah tanpa melalui proses standardisasi dan pengembangan produk yang optimal.</p>'
                    . '<p>Karena itu, penguatan riset dan hilirisasi menjadi bagian penting dari pengembangan TSTH2. Riset tidak hanya diarahkan untuk menghasilkan publikasi ilmiah, tetapi juga membangun basis data tanaman, menghasilkan bahan baku terstandar, mengembangkan teknologi pengolahan, serta menciptakan prototipe produk yang dapat dilanjutkan menuju skala industri.</p>'
                    . '<p>Kolaborasi dengan pemerintah, perguruan tinggi, lembaga penelitian, industri, tenaga kesehatan, dan masyarakat menjadi kunci agar hasil penelitian dapat diterapkan dan memberikan dampak nyata.</p>'
                    . '<h2>Menuju Pusat Inovasi Herbal Indonesia</h2>'
                    . '<p>Kunjungan Menteri Kesehatan menunjukkan pentingnya membangun ekosistem yang mampu menghubungkan biodiversitas Indonesia dengan kebutuhan pembangunan kesehatan nasional.</p>'
                    . '<p>TSTH2 memiliki peluang untuk berperan sebagai pusat penelitian dan pengembangan herbal yang mempertemukan bidang pertanian, kimia bahan alam, bioteknologi, farmasi, kesehatan, dan pengembangan industri dalam satu ekosistem terpadu.</p>'
                    . '<p>Dengan kekayaan tanaman tropis dan pengetahuan lokal yang dimiliki Indonesia, pengembangan herbal berbasis sains dapat menjadi salah satu kekuatan strategis nasional. Selain mendukung kesehatan masyarakat, sektor ini berpotensi membuka peluang ekonomi baru, memperkuat industri berbasis bahan alam, serta meningkatkan nilai sumber daya hayati di tingkat lokal.</p>'
                    . '<p>Melalui kunjungan ini, TSTH2 menegaskan komitmennya untuk terus mengembangkan riset dan inovasi yang menjembatani kekayaan alam Indonesia dengan masa depan kesehatan.</p>'
                    . '<p>Dari tanaman yang tumbuh di tanah Sumatera, TSTH2 membangun jalan menuju ekosistem herbal Indonesia yang semakin ilmiah, terstandar, dan berdaya saing global.</p>'
                ),
            ],
            [
                'category' => 'Berita',
                'title' => 'Di Hadapan Wakil Presiden RI, TSTH2 Paparkan Visi Besar Riset Herbal dan Hortikultura Indonesia',
                'image_path' => '1785729514_di-hadapan-wakil-presiden-ri-tsth2-paparkan-visi-besar-riset-herbal-dan-hortikultura-indonesia.jpeg',
                'status' => 'published',
                'date' => '2025-05-16',
                'created_at' => '2026-08-03 03:58:34',
                'description' => $this->cleanHtml(
                    '<p><strong>16 Mei 2025</strong> — Direktur Taman Sains Teknologi Herbal dan Hortikultura (TSTH2), <strong>Sri Fatmawati</strong>, <strong>Ph.D.</strong> memaparkan perkembangan serta visi jangka panjang TSTH2 di hadapan Wakil Presiden Republik Indonesia, <strong>Gibran Rakabuming Raka</strong>, dan para tamu undangan.</p>'
                    . '<p>Kegiatan yang berlangsung di Auditorium TSTH2, Desa Pollung, Kabupaten Humbang Hasundutan, tersebut menjadi momentum penting untuk memperkenalkan perkembangan kawasan sekaligus arah strategis TSTH2 sebagai pusat riset herbal dan hortikultura nasional.</p>'
                    . '<p>Dalam pemaparannya, Prof. Fatmawati menjelaskan bahwa pembangunan TSTH2 merupakan hasil kolaborasi antara pemerintah, institusi pendidikan, dan sektor swasta. Inisiatif tersebut dikembangkan untuk memperkuat riset, inovasi, dan pemanfaatan biodiversitas Indonesia, khususnya dalam bidang tanaman herbal dan hortikultura.</p>'
                    . '<p>“TSTH ini merupakan inisiatif pemerintah di bawah Kemendikbudristek, dan kami terus berkolaborasi dengan pihak swasta. Kami juga terus memperbaiki dan menyempurnakan pembangunan yang telah dimulai,” ujar Prof. Fatmawati.</p>'
                    . '<h2>Mengembangkan Potensi Kawasan Seluas 500 Hektare</h2>'
                    . '<p>TSTH2 berada di kawasan dengan luas keseluruhan mencapai sekitar <strong>500 hektare</strong>. Hingga saat ini, kurang lebih 15 hektare telah dimanfaatkan untuk pelaksanaan pengembangan riset tahap pertama dan kedua.</p>'
                    . '<p>Kawasan tersebut dilengkapi dengan sejumlah fasilitas pendukung, antara lain lahan penelitian pertanian dan tanaman herbal, fasilitas laboratorium, rumah kaca, area budidaya, gedung pendukung, serta tempat tinggal bagi para peneliti atau <i>resident scientist</i>.</p>'
                    . '<p>Keberadaan fasilitas tersebut dirancang untuk mendukung proses penelitian secara terintegrasi, mulai dari pengumpulan dan pengembangan sumber daya genetik, budidaya tanaman, pengujian laboratorium, hingga pengembangan inovasi dan produk bernilai tambah.</p>'
                    . '<p>Pengembangan kawasan akan terus dilakukan secara bertahap untuk mengoptimalkan potensi lahan serta memperkuat kapasitas TSTH2 dalam menjalankan berbagai program penelitian berskala nasional maupun internasional.</p>'
                    . '<h2>Menghubungkan Riset dengan Kebutuhan Masyarakat</h2>'
                    . '<p>Salah satu visi utama TSTH2 adalah menjadi pusat penelitian herbal dan hortikultura nasional yang mampu menghasilkan inovasi serta teknologi berdaya saing.</p>'
                    . '<p>Riset yang dilakukan tidak hanya diarahkan untuk menghasilkan publikasi ilmiah, tetapi juga untuk menjawab berbagai kebutuhan nyata di sektor pertanian, kesehatan, dan industri berbasis bahan alam.</p>'
                    . '<p>Melalui pengembangan varietas unggul, produksi bahan tanam berkualitas, standardisasi bahan baku herbal, pemanfaatan teknologi pertanian, dan hilirisasi hasil penelitian, TSTH2 berupaya membangun hubungan yang lebih kuat antara ilmu pengetahuan dan penerapannya di lapangan.</p>'
                    . '<p>Pendekatan tersebut diharapkan dapat meningkatkan produktivitas pertanian, membuka peluang pengembangan produk berbasis biodiversitas, serta memberikan manfaat ekonomi dan sosial bagi masyarakat di sekitar kawasan.</p>'
                    . '<h2>Membangun Ekosistem Riset dari Hulu hingga Hilir</h2>'
                    . '<p>TSTH2 dikembangkan sebagai ekosistem riset yang mengintegrasikan berbagai tahapan pengembangan tanaman herbal dan hortikultura, mulai dari konservasi sumber daya genetik, budidaya, penelitian laboratorium, hingga inovasi produk.</p>'
                    . '<p>Model pengembangan tersebut memungkinkan proses riset dilakukan secara lebih terarah dan berkelanjutan. Tanaman tidak hanya dibudidayakan sebagai komoditas, tetapi juga dipelajari karakter genetik, kandungan kimia, manfaat biologis, serta potensinya untuk dikembangkan menjadi produk bernilai tambah.</p>'
                    . '<p>Kolaborasi dengan kementerian, perguruan tinggi, lembaga penelitian, pemerintah daerah, industri, dan masyarakat menjadi bagian penting dalam membangun ekosistem tersebut.</p>'
                    . '<p>Melalui kolaborasi lintas sektor, hasil penelitian diharapkan dapat dikembangkan menjadi teknologi, bahan baku, varietas unggul, serta produk yang mampu menjawab kebutuhan nasional dan memiliki daya saing global.</p>'
                    . '<h2>Menuju Pusat Riset Herbal dan Hortikultura Nasional</h2>'
                    . '<p>Di hadapan Wakil Presiden RI dan para tamu undangan, Prof. Fatmawati menegaskan komitmen TSTH2 untuk terus menyempurnakan pembangunan kawasan serta memperkuat pelaksanaan program riset dan inovasi.</p>'
                    . '<p>TSTH2 diharapkan tidak hanya menjadi pusat penelitian, tetapi juga menjadi ruang kolaborasi yang mempertemukan peneliti, pemerintah, pelaku industri, petani, dan masyarakat.</p>'
                    . '<p>Dengan dukungan infrastruktur, sumber daya manusia, kekayaan biodiversitas, serta jejaring kolaborasi yang terus berkembang, TSTH2 berupaya mengambil peran strategis dalam pembangunan pertanian, industri herbal, dan bioekonomi Indonesia.</p>'
                    . '<p>Kunjungan Wakil Presiden Republik Indonesia menjadi dorongan penting bagi TSTH2 untuk terus berkembang sebagai pusat ilmu pengetahuan dan inovasi yang memberikan dampak nyata bagi masyarakat, daerah, dan masa depan Indonesia.</p>'
                ),
            ],
            [
                'category' => 'Berita',
                'title' => 'TSTH2 Hadir untuk Sumatra: Membawa Bantuan dan Edukasi Kesehatan bagi Korban Bencana',
                'image_path' => '1785732949_tsth2-hadir-untuk-sumatra-membawa-bantuan-dan-edukasi-kesehatan-bagi-korban-bencana.jpg',
                'status' => 'published',
                'date' => '2025-12-17',
                'created_at' => '2026-08-03 04:55:49',
                'description' => $this->cleanHtml(
                    '<p><strong>17 Desember 2025</strong> — Direktur Taman Sains Teknologi Herbal dan Hortikultura (TSTH2), <strong>Sri Fatmawati, Ph.D.</strong>, bersama Wakil Direktur TSTH2, <strong>Prof. Agung Karuniawan</strong>, mengunjungi masyarakat terdampak bencana alam di Sumatra sebagai bentuk kepedulian dan solidaritas terhadap para korban.</p>'
                    . '<p>Dalam kunjungan tersebut, jajaran pimpinan TSTH2 menyerahkan bantuan untuk mendukung kebutuhan masyarakat selama masa pemulihan. Selain bantuan kebutuhan dasar, TSTH2 turut membagikan <strong>Jamu Menitemu</strong> sebagai bagian dari upaya membantu masyarakat menjaga kondisi dan daya tahan tubuh di tengah situasi pascabencana.</p>'
                    . '<p>Bencana alam tidak hanya menimbulkan kerusakan lingkungan dan kehilangan materi, tetapi juga dapat memengaruhi kondisi kesehatan masyarakat. Keterbatasan akses terhadap makanan bergizi, air bersih, tempat tinggal yang layak, serta perubahan kondisi lingkungan dapat meningkatkan risiko menurunnya kebugaran tubuh.</p>'
                    . '<p>Karena itu, Sri Fatmawati turut memberikan edukasi mengenai pentingnya menjaga sistem imun selama masa tanggap darurat dan pemulihan. Masyarakat diimbau untuk tetap memperhatikan asupan makanan, mencukupi kebutuhan cairan, menjaga kebersihan diri dan lingkungan, serta beristirahat dengan cukup apabila kondisi memungkinkan.</p>'
                    . '<h2>Jamu Menitemu sebagai Dukungan Pemeliharaan Kesehatan</h2>'
                    . '<p>Pembagian Jamu Menitemu menjadi salah satu bentuk kontribusi TSTH2 dalam memperkenalkan pemanfaatan bahan herbal untuk mendukung pemeliharaan kesehatan masyarakat.</p>'
                    . '<p>Jamu tersebut diberikan sebagai pendamping, bukan sebagai pengganti makanan bergizi maupun pelayanan medis. Masyarakat tetap diimbau untuk mengikuti arahan tenaga kesehatan dan segera memperoleh pemeriksaan apabila mengalami gangguan kesehatan.</p>'
                    . '<p>Melalui kegiatan ini, TSTH2 ingin menunjukkan bahwa pengetahuan dan inovasi herbal dapat hadir lebih dekat dengan masyarakat, khususnya dalam situasi yang membutuhkan dukungan kesehatan dan kemanusiaan.</p>'
                    . '<h2>Menghubungkan Riset dengan Kebutuhan Masyarakat</h2>'
                    . '<p>Sebagai pusat penelitian herbal dan hortikultura, TSTH2 tidak hanya berfokus pada kegiatan penelitian di laboratorium dan lahan. Hasil pengembangan ilmu pengetahuan juga diarahkan agar dapat memberikan manfaat nyata dan menjawab kebutuhan masyarakat.</p>'
                    . '<p>Kunjungan ini menjadi bagian dari komitmen TSTH2 untuk menghubungkan riset, edukasi kesehatan, dan kepedulian sosial. Pemanfaatan tanaman herbal tidak hanya dipandang sebagai bagian dari warisan tradisional, tetapi juga sebagai sumber pengetahuan yang perlu dikembangkan secara ilmiah, aman, dan bertanggung jawab.</p>'
                    . '<p>Kehadiran langsung pimpinan TSTH2 di tengah masyarakat terdampak bencana juga menjadi bentuk dukungan moral kepada para korban. Di tengah proses pemulihan yang tidak mudah, perhatian, pendampingan, dan solidaritas menjadi bagian penting dalam membantu masyarakat kembali bangkit.</p>'
                    . '<h2>Solidaritas untuk Pemulihan Sumatra</h2>'
                    . '<p>Melalui penyerahan bantuan dan edukasi mengenai pentingnya menjaga daya tahan tubuh, TSTH2 berharap dapat memberikan dukungan yang bermanfaat bagi masyarakat terdampak bencana.</p>'
                    . '<p>Kegiatan ini menegaskan bahwa peran institusi riset tidak berhenti pada pengembangan teknologi dan publikasi ilmiah. Ilmu pengetahuan juga harus hadir dalam bentuk kepedulian, solusi, dan tindakan nyata ketika masyarakat menghadapi situasi sulit.</p>'
                    . '<p>TSTH2 menyampaikan empati kepada seluruh masyarakat yang terdampak serta berharap proses pemulihan dapat berlangsung dengan baik. Semangat kebersamaan dan gotong royong diharapkan menjadi kekuatan bagi masyarakat Sumatra untuk pulih dan membangun kembali kehidupan setelah bencana.</p>'
                ),
            ],
            [
                'category' => 'Berita',
                'title' => 'TSTH2 Perkuat Sinergi Riset untuk Mempercepat Hilirisasi Produk',
                'image_path' => '1785740311_tsth2-perkuat-sinergi-riset-untuk-mempercepat-hilirisasi-produk.jpg',
                'status' => 'published',
                'date' => '2026-01-24',
                'created_at' => '2026-08-03 06:58:31',
                'description' => $this->cleanHtml(
                    '<p><strong>24 Januari 2026</strong> — Taman Sains Teknologi Herbal dan Hortikultura (TSTH2) terus memperkuat kolaborasi lintas sektor untuk mempercepat transformasi hasil penelitian menjadi produk bernilai tambah yang memberikan dampak nyata bagi masyarakat.</p>'
                    . '<p>Sebagai pusat riset herbal dan hortikultura, TSTH2 mendorong kemitraan strategis bersama Pemerintah Provinsi Sumatera Utara, Badan Riset dan Inovasi Nasional (BRIN), IPB University, Universitas Gadjah Mada, PT Mayora Indah Tbk, Balai Besar Pengawas Obat dan Makanan (BBPOM) di Medan, serta Pemerintah Kabupaten Humbang Hasundutan.</p>'
                    . '<p>Kolaborasi yang melibatkan pemerintah, perguruan tinggi, lembaga penelitian, regulator, dan industri ini diarahkan untuk membangun ekosistem inovasi yang terintegrasi. Melalui sinergi tersebut, hasil penelitian diharapkan tidak berhenti pada publikasi ilmiah, tetapi dapat dikembangkan menjadi prototipe, teknologi, dan produk yang siap dimanfaatkan oleh masyarakat maupun industri.</p>'
                    . '<h2>Dari Riset Menuju Produk Unggulan</h2>'
                    . '<p>Melalui kolaborasi multipihak, TSTH2 menargetkan pengembangan berbagai prototipe produk unggulan berbasis tanaman herbal dan hortikultura. Program ini juga diarahkan untuk meningkatkan kapasitas penelitian, memperluas jejaring industri berkelanjutan, serta memperkuat dukungan terhadap proses komersialisasi hasil riset.</p>'
                    . '<p>Kolaborasi akan dikembangkan melalui penelitian bersama, penyusunan proyek percontohan, pengembangan prototipe, pengujian produk, hingga pendampingan menuju kesiapan industri.</p>'
                    . '<p>Setiap mitra memiliki peran yang saling melengkapi. Perguruan tinggi dan lembaga penelitian berkontribusi melalui kepakaran serta pengembangan teknologi, pemerintah mendukung kebijakan dan penguatan ekosistem, regulator memastikan aspek keamanan dan mutu, sedangkan industri menjadi mitra penting dalam pengembangan skala produksi dan akses pasar.</p>'
                    . '<p>Pendekatan tersebut diharapkan dapat mempercepat perjalanan hasil penelitian dari laboratorium menuju produk yang aman, berkualitas, dan memiliki daya saing.</p>'
                    . '<h2>Membangun Ekosistem Inovasi Terintegrasi</h2>'
                    . '<p>Inisiatif ini menjadi bagian dari pengembangan ekosistem inovasi TSTH2 yang mencakup seluruh tahapan dari hulu hingga hilir.</p>'
                    . '<p>Proses tersebut dimulai dari pengelolaan lahan dan sumber daya air untuk menjamin keberlanjutan budidaya tanaman. Tahapan berikutnya mencakup pengendalian kualitas bahan baku, pengembangan teknologi ekstraksi dan formulasi, pengujian keamanan serta mutu produk, hingga persiapan teknologi dan proses produksi menuju skala industri.</p>'
                    . '<p>Integrasi setiap tahapan menjadi penting karena kualitas produk herbal dan hortikultura sangat dipengaruhi oleh mutu bahan baku sejak proses budidaya. Kondisi lahan, kualitas air, bahan tanam, metode panen, serta penanganan pascapanen dapat memengaruhi kandungan dan konsistensi bahan yang digunakan.</p>'
                    . '<p>Dengan pendekatan terintegrasi, setiap hasil penelitian dapat dikembangkan secara lebih terukur dan ditelusuri. Proses tersebut juga membantu memastikan bahwa inovasi yang dihasilkan memiliki dasar ilmiah, memenuhi persyaratan mutu, serta relevan dengan kebutuhan pasar.</p>'
                    . '<h2>Memperkuat Riset Pemuliaan Tanaman</h2>'
                    . '<p>Selain pengembangan produk, TSTH2 turut memperkuat program pemuliaan tanaman untuk mengidentifikasi, mengembangkan, dan menghasilkan varietas unggul.</p>'
                    . '<p>Program ini diarahkan untuk memperoleh varietas dengan produktivitas tinggi, kemampuan adaptasi yang baik, kualitas hasil yang konsisten, serta karakter yang sesuai dengan kebutuhan petani dan industri.</p>'
                    . '<p>Pengembangan varietas unggul menjadi salah satu fondasi penting dalam membangun sistem pertanian yang berkelanjutan. Varietas yang produktif dan adaptif dapat membantu petani menghadapi perubahan kondisi lingkungan, serangan organisme pengganggu tanaman, serta berbagai tantangan dalam proses budidaya.</p>'
                    . '<p>Selain meningkatkan kinerja tanaman, program pemuliaan juga diharapkan mampu menjamin ketersediaan bahan baku yang berkelanjutan bagi kegiatan penelitian dan pengembangan industri.</p>'
                    . '<p>Ketersediaan bahan baku dengan mutu yang terjaga akan memperkuat proses standardisasi produk, meningkatkan konsistensi produksi, serta mendukung pengembangan rantai nilai herbal dan hortikultura nasional.</p>'
                    . '<h2>Mendukung Kemandirian Pangan dan Industri Berbasis Hayati</h2>'
                    . '<p>Kolaborasi yang dikembangkan TSTH2 tidak hanya berorientasi pada penciptaan produk komersial. Program tersebut juga diarahkan untuk memperkuat kemandirian pangan, meningkatkan kapasitas pertanian nasional, dan mendukung pertumbuhan industri berbasis sumber daya hayati Indonesia.</p>'
                    . '<p>Di tengah perubahan iklim, dinamika pasar, dan meningkatnya kebutuhan terhadap produk yang aman serta berkelanjutan, pengembangan varietas unggul dan produk berbasis penelitian menjadi semakin penting.</p>'
                    . '<p>Indonesia memiliki biodiversitas yang besar dan sumber daya genetik tanaman yang beragam. Namun, potensi tersebut memerlukan dukungan riset, teknologi, standardisasi, serta kemitraan industri agar dapat memberikan nilai tambah yang lebih tinggi.</p>'
                    . '<p>Melalui integrasi antara riset, budidaya, pengujian, pengembangan teknologi, dan hilirisasi, TSTH2 berupaya mengubah potensi biodiversitas menjadi inovasi yang mampu menjawab kebutuhan masyarakat dan industri.</p>'
                    . '<h2>Kolaborasi untuk Dampak yang Lebih Besar</h2>'
                    . '<p>Penguatan sinergi lintas sektor menjadi langkah penting dalam mempercepat proses hilirisasi hasil penelitian. Tidak ada satu institusi yang dapat menjalankan seluruh proses pengembangan produk secara mandiri, mulai dari penelitian dasar hingga komersialisasi.</p>'
                    . '<p>Karena itu, keterlibatan pemerintah, akademisi, peneliti, regulator, industri, dan pemerintah daerah menjadi kekuatan utama dalam membangun ekosistem inovasi yang berkelanjutan.</p>'
                    . '<p>Melalui kolaborasi ini, TSTH2 menegaskan komitmennya untuk menghadirkan riset yang tidak hanya unggul secara ilmiah, tetapi juga menghasilkan solusi yang dapat diterapkan.</p>'
                    . '<p>Dengan menghubungkan kekuatan ilmu pengetahuan, teknologi, kebijakan, dan industri, TSTH2 terus mendorong lahirnya produk herbal dan hortikultura yang berkualitas, berdaya saing, serta memberikan manfaat nyata bagi petani, masyarakat, dan perekonomian nasional.</p>'
                ),
            ],
            [
                'category' => 'Berita',
                'title' => 'TSTH2 Membangun Laboratorium Berkelas Dunia melalui Penerapan Standar ISO',
                'image_path' => '1785741067_tsth2-membangun-laboratorium-berkelas-dunia-melalui-penerapan-standar-iso.jpg',
                'status' => 'published',
                'date' => '2026-02-07',
                'created_at' => '2026-08-03 07:11:07',
                'description' => $this->cleanHtml(
                    '<p><strong>6–7 Februari 2026</strong> — Taman Sains Teknologi Herbal dan Hortikultura (TSTH2) menyelenggarakan pelatihan penerapan standar ISO sebagai langkah strategis dalam membangun laboratorium yang kompeten, profesional, dan tepercaya. Kegiatan tersebut berlangsung di Ruang Rapat Lantai 1, Gedung Manajemen TSTH2.</p>'
                    . '<p>Pelatihan ini merupakan bagian dari upaya TSTH2 dalam mempersiapkan sistem pengelolaan laboratorium yang terstruktur sekaligus memperkuat kesiapan menuju proses akreditasi. Melalui pemahaman standar yang tepat, laboratorium diharapkan mampu menjaga konsistensi proses kerja, menjamin validitas hasil, dan meningkatkan kepercayaan terhadap layanan pengujian maupun penelitian yang dilakukan.</p>'
                    . '<p>“Penerapan standar ISO merupakan langkah awal yang strategis untuk menjadi laboratorium yang kompeten dan tepercaya. Melalui pemahaman standar yang tepat, laboratorium dapat membangun sistem mutu yang terstruktur, memastikan hasil yang valid, dan memperkuat kesiapan menuju akreditasi,” ujar Direktur TSTH2, <strong>Sri Fatmawati, Ph.D.</strong></p>'
                    . '<p>Menurut Sri Fatmawati, pelatihan tersebut menandai dimulainya transformasi laboratorium TSTH2 menuju institusi yang semakin kredibel, profesional, dan berdaya saing.</p>'
                    . '<h2>Membangun Sistem Mutu yang Terstruktur</h2>'
                    . '<p>Laboratorium yang kompeten tidak hanya ditentukan oleh ketersediaan instrumen dan fasilitas yang memadai. Keandalan laboratorium juga bergantung pada sistem kerja yang terdokumentasi, kompetensi personel, ketertelusuran proses, pengendalian mutu, serta konsistensi dalam menjalankan prosedur.</p>'
                    . '<p>Melalui pelatihan ini, staf laboratorium memperoleh pemahaman mengenai prinsip-prinsip sistem manajemen mutu yang perlu diterapkan dalam seluruh aktivitas laboratorium. Penerapan tersebut mencakup perencanaan kegiatan, pelaksanaan pengujian, pengelolaan dokumen dan data, pemeliharaan serta kalibrasi peralatan, evaluasi kompetensi personel, pengendalian risiko, hingga penanganan ketidaksesuaian.</p>'
                    . '<p>Sistem mutu yang terstruktur diperlukan untuk memastikan setiap tahapan pekerjaan dilaksanakan dengan metode yang jelas, konsisten, dan dapat ditelusuri. Dengan demikian, hasil pengujian dan penelitian yang dihasilkan dapat dipertanggungjawabkan secara ilmiah serta memiliki tingkat keandalan yang tinggi.</p>'
                    . '<p>Hal ini menjadi penting karena hasil laboratorium akan menjadi dasar bagi berbagai kegiatan TSTH2, mulai dari pengembangan bahan baku, penelitian tanaman herbal dan hortikultura, pengujian mutu dan keamanan, hingga hilirisasi produk berbasis biodiversitas.</p>'
                    . '<h2>ISO sebagai Budaya Kerja</h2>'
                    . '<p>Penerapan standar ISO bukan sekadar upaya untuk memenuhi persyaratan administratif atau memperoleh pengakuan formal. Lebih dari itu, ISO merupakan proses membangun budaya mutu, integritas, dan perbaikan berkelanjutan di kalangan staf laboratorium TSTH2.</p>'
                    . '<p>Budaya mutu mendorong setiap personel untuk melaksanakan pekerjaan sesuai prosedur, menjaga ketelitian, dan bertanggung jawab terhadap kualitas setiap proses. Integritas diperlukan untuk memastikan bahwa seluruh data dan hasil pengujian dicatat, dikelola, serta dilaporkan secara benar dan transparan.</p>'
                    . '<p>Sementara itu, prinsip perbaikan berkelanjutan mendorong laboratorium untuk terus mengevaluasi sistem kerja, mengidentifikasi kekurangan, dan melakukan penyempurnaan secara konsisten. Setiap hasil evaluasi tidak hanya dipandang sebagai temuan administratif, tetapi sebagai peluang untuk meningkatkan efektivitas dan kualitas layanan laboratorium.</p>'
                    . '<p>Penerapan prinsip-prinsip tersebut menjadi dasar dalam memperkuat komitmen TSTH2 terhadap keunggulan. Dengan budaya kerja yang berorientasi pada mutu, laboratorium diharapkan mampu menjaga kepercayaan mitra dan memastikan bahwa setiap hasil yang dikeluarkan memenuhi standar yang dapat dipertanggungjawabkan.</p>'
                    . '<h2>Komitmen sebagai Fondasi Utama</h2>'
                    . '<p>Selama pelatihan, komitmen menjadi salah satu pesan utama yang ditekankan kepada seluruh peserta. Kompetensi teknis dan kelengkapan dokumentasi merupakan unsur penting dalam penerapan standar ISO. Namun, keberhasilan implementasinya sangat bergantung pada komitmen kepemimpinan dan keterlibatan seluruh anggota tim.</p>'
                    . '<p>Penerapan standar tidak dapat dilakukan oleh satu individu atau satu bagian saja. Sistem mutu membutuhkan keterlibatan seluruh personel, mulai dari pimpinan, manajer laboratorium, analis, peneliti, teknisi, hingga staf administrasi.</p>'
                    . '<p>Komitmen pimpinan diperlukan untuk memastikan tersedianya kebijakan, sumber daya, fasilitas, serta dukungan bagi peningkatan kompetensi personel. Di sisi lain, setiap anggota tim memiliki tanggung jawab untuk menjalankan prosedur secara konsisten, menjaga integritas data, melaporkan ketidaksesuaian, dan terlibat dalam proses evaluasi serta perbaikan.</p>'
                    . '<p>Keterlibatan penuh seluruh tim menjadi fondasi agar sistem mutu tidak hanya tersusun dalam dokumen, tetapi benar-benar diterapkan dalam aktivitas laboratorium sehari-hari.</p>'
                    . '<h2>Memperkuat Kredibilitas Riset TSTH2</h2>'
                    . '<p>Penguatan laboratorium menjadi bagian penting dari pembangunan ekosistem riset TSTH2. Laboratorium dengan sistem mutu yang terstruktur akan mendukung pelaksanaan penelitian yang lebih andal, dapat ditelusuri, dan dapat dipertanggungjawabkan.</p>'
                    . '<p>Keandalan hasil laboratorium juga berperan penting dalam mendukung standardisasi bahan baku, karakterisasi senyawa, pengujian mutu dan keamanan, pengembangan teknologi ekstraksi dan formulasi, serta hilirisasi hasil penelitian menjadi produk bernilai tambah.</p>'
                    . '<p>Dengan penerapan standar yang konsisten, TSTH2 diharapkan dapat meningkatkan kepercayaan pemerintah, perguruan tinggi, lembaga penelitian, regulator, industri, dan berbagai mitra kolaborasi terhadap kapasitas laboratorium yang dimiliki.</p>'
                    . '<p>Penguatan sistem mutu juga membuka peluang kerja sama yang lebih luas dalam bidang penelitian, pengujian, pengembangan teknologi, pemanfaatan fasilitas bersama, serta pengembangan produk herbal dan hortikultura yang memenuhi persyaratan mutu.</p>'
                    . '<h2>Menuju Laboratorium Profesional dan Berdaya Saing</h2>'
                    . '<p>Pelatihan penerapan standar ISO menjadi awal dari proses penguatan mutu laboratorium TSTH2 secara berkelanjutan. Setelah membangun pemahaman dasar, tahapan berikutnya memerlukan penyusunan dan penerapan sistem, peningkatan kompetensi personel, evaluasi berkala, audit internal, serta tindak lanjut terhadap setiap temuan dan ketidaksesuaian.</p>'
                    . '<p>Melalui proses tersebut, TSTH2 menegaskan komitmennya untuk membangun laboratorium yang tidak hanya unggul dari sisi instrumen dan fasilitas, tetapi juga memiliki tata kelola, kompetensi, budaya kerja, dan sistem mutu yang kuat.</p>'
                    . '<p>Transformasi ini diharapkan dapat memperkuat posisi TSTH2 sebagai pusat riset herbal dan hortikultura yang kredibel serta mampu menghasilkan data, teknologi, dan inovasi yang diakui secara nasional maupun internasional.</p>'
                    . '<p>Bagi TSTH2, perjalanan menuju laboratorium berkelas dunia dimulai dari fondasi yang sama: komitmen untuk menjaga mutu, menjunjung integritas, dan terus melakukan perbaikan dalam setiap proses.</p>'
                ),
            ],
            [
                'category' => 'Berita',
                'title' => 'Perkuat Sinergi, Satukan Langkah untuk TSTH2 yang Lebih Tangguh',
                'image_path' => '1785742024_perkuat-sinergi-satukan-langkah-untuk-tsth2-yang-lebih-tangguh.jpg',
                'status' => 'published',
                'date' => '2026-02-12',
                'created_at' => '2026-08-03 07:27:04',
                'description' => $this->cleanHtml(
                    '<p><strong>9–11 Februari 2026</strong> — Taman Sains Teknologi Herbal dan Hortikultura (TSTH2) menyelenggarakan <strong>Annual Meeting dan Outbound</strong> di Berastagi sebagai forum strategis untuk merumuskan arah serta prioritas riset TSTH2 selama tiga tahun mendatang.</p>'
                    . '<p>Kegiatan ini juga menjadi momentum untuk memperkuat kebersamaan, komunikasi, dan kekompakan seluruh staf dalam membangun organisasi yang semakin harmonis, tangguh, dan berdaya saing.</p>'
                    . '<p>Pembahasan prioritas riset turut dihadiri oleh perwakilan Institut Teknologi Del dan Kawasan Hutan dengan Tujuan Khusus (KHDTK). Kehadiran berbagai unsur tersebut memperkuat komitmen bersama untuk menyelaraskan pengembangan TSTH2 dengan kebutuhan riset, inovasi, dan pembangunan berbasis potensi biodiversitas Indonesia.</p>'
                    . '<h2>Menetapkan Arah Riset Tiga Tahun Mendatang</h2>'
                    . '<p>Annual Meeting menjadi ruang penting bagi TSTH2 untuk mengevaluasi perkembangan program sekaligus menetapkan fokus kerja yang lebih terarah. Dalam pertemuan tersebut, peserta membahas berbagai peluang, tantangan, serta strategi pengembangan riset herbal dan hortikultura untuk tiga tahun ke depan.</p>'
                    . '<p>TSTH2 menegaskan komitmennya untuk memusatkan kegiatan penelitian pada komoditas herbal dan hortikultura prioritas yang memiliki potensi ilmiah, ekonomi, dan sosial. Penentuan komoditas unggulan diperlukan agar sumber daya, fasilitas, dan kepakaran yang tersedia dapat dimanfaatkan secara lebih efektif dan menghasilkan dampak yang terukur.</p>'
                    . '<p>Fokus riset tidak hanya diarahkan pada pengembangan ilmu pengetahuan, tetapi juga mencakup pemuliaan tanaman, peningkatan kualitas bahan baku, pengembangan teknologi budidaya, standardisasi, hingga hilirisasi produk bernilai tambah.</p>'
                    . '<p>Melalui arah riset yang lebih fokus, TSTH2 diharapkan mampu mempercepat lahirnya inovasi yang relevan dengan kebutuhan petani, masyarakat, industri, dan pembangunan nasional.</p>'
                    . '<h2>Komunikasi dan Kolaborasi sebagai Fondasi</h2>'
                    . '<p>Salah satu pesan utama dalam kegiatan ini adalah pentingnya komunikasi yang efektif dan kolaborasi yang kuat dalam membangun organisasi.</p>'
                    . '<p>Keberhasilan program tidak hanya ditentukan oleh kemampuan individu, tetapi juga oleh keselarasan antarunit, keterbukaan dalam berkomunikasi, serta kesediaan seluruh tim untuk saling mendukung.</p>'
                    . '<p>Melalui sesi diskusi dan kegiatan kebersamaan, para peserta didorong untuk memahami peran masing-masing sekaligus melihat bagaimana setiap fungsi di TSTH2 saling terhubung. Peneliti, tenaga laboratorium, tim lapangan, manajemen, dan staf pendukung memiliki kontribusi yang sama pentingnya dalam memastikan seluruh program berjalan dengan baik.</p>'
                    . '<p>Kolaborasi yang kuat akan membantu organisasi menghadapi tantangan secara lebih adaptif, mengambil keputusan dengan lebih efektif, dan menjaga kesinambungan program dalam jangka panjang.</p>'
                    . '<h2>Memperluas Dampak melalui Program Magang Mahasiswa</h2>'
                    . '<p>Sejalan dengan semangat kampus berdampak, TSTH2 juga akan mengembangkan program magang mahasiswa sebagai bagian dari penguatan ekosistem riset dan inovasi.</p>'
                    . '<p>Program tersebut dirancang untuk memberikan kesempatan kepada mahasiswa agar terlibat secara langsung dalam kegiatan penelitian, pengelolaan laboratorium, budidaya tanaman, pengumpulan dan analisis data, serta pengembangan inovasi herbal dan hortikultura.</p>'
                    . '<p>Keterlibatan mahasiswa diharapkan dapat memperluas kontribusi perguruan tinggi terhadap penyelesaian berbagai persoalan nyata. Pada saat yang sama, mahasiswa memperoleh pengalaman praktis, keterampilan riset, dan pemahaman yang lebih kuat mengenai hubungan antara ilmu pengetahuan dan penerapannya di lapangan.</p>'
                    . '<p>Program magang juga akan menjadi ruang pertukaran gagasan antara mahasiswa, dosen, peneliti, dan tenaga profesional. Melalui interaksi tersebut, TSTH2 dapat mendorong lahirnya generasi peneliti muda yang adaptif, kolaboratif, dan berorientasi pada dampak.</p>'
                    . '<h2>Membangun Tim yang Lebih Solid</h2>'
                    . '<p>Selain membahas agenda riset, kegiatan outbound dirancang untuk memperkuat hubungan antarpersonel. Berbagai aktivitas kelompok menjadi sarana untuk melatih komunikasi, kepercayaan, kepemimpinan, koordinasi, serta kemampuan menyelesaikan tantangan secara bersama-sama.</p>'
                    . '<p>Kebersamaan yang dibangun dalam kegiatan ini menjadi modal penting bagi TSTH2. Organisasi yang kuat membutuhkan tim yang tidak hanya kompeten, tetapi juga memiliki rasa saling percaya, kepedulian, dan tujuan yang sama.</p>'
                    . '<p>Melalui interaksi di luar lingkungan kerja sehari-hari, para peserta dapat mengenal karakter dan cara kerja satu sama lain secara lebih dekat. Hal tersebut diharapkan dapat menciptakan lingkungan kerja yang lebih terbuka, positif, dan produktif.</p>'
                    . '<h2>Bergerak Maju sebagai Satu Tim</h2>'
                    . '<p>Annual Meeting dan Outbound 2026 menegaskan kembali komitmen TSTH2 untuk tumbuh sebagai organisasi yang berorientasi pada mutu, kolaborasi, dan dampak.</p>'
                    . '<p>Dengan prioritas riset yang semakin terarah, komunikasi yang lebih kuat, serta kebersamaan yang terus diperkuat, TSTH2 siap melangkah menuju tiga tahun berikutnya dengan energi dan semangat baru.</p>'
                    . '<p>Kegiatan ini bukan sekadar pertemuan tahunan, tetapi titik penting untuk menyatukan visi dan memperkuat komitmen seluruh tim. Setiap langkah yang diambil akan diarahkan untuk membangun ekosistem riset herbal dan hortikultura yang semakin relevan, kompetitif, dan memberikan manfaat nyata.</p>'
                    . '<p>Setelah kegiatan ini, TSTH2 kembali dengan semangat yang diperbarui—lebih solid, lebih tangguh, dan siap bergerak maju sebagai satu tim untuk tumbuh bersama serta membentuk masa depan yang lebih kuat.</p>'
                ),
            ],
            [
                'category' => 'Berita',
                'title' => 'Revitalisasi Berbuah: Panen Perdana Tomat di Kawasan TSTH2',
                'image_path' => '1785744330_dari-lahan-bekas-eukaliptus-tsth2-petik-panen-perdana-tomat.jpg',
                'status' => 'published',
                'date' => '2026-01-13',
                'created_at' => '2026-08-03 08:05:30',
                'description' => $this->cleanHtml(
                    '<p><strong>13 Januari 2026</strong> — Taman Sains Teknologi Herbal dan Hortikultura (TSTH2) melaksanakan panen perdana tomat di lahan agroforestri seluas <strong>1,10 hektare</strong>. Panen ini menjadi salah satu hasil nyata dari revitalisasi kawasan yang sebelumnya merupakan lahan bekas tanaman eukaliptus dengan kondisi kurang produktif.</p>'
                    . '<p>Melalui proses pemulihan dan pengelolaan secara bertahap, lahan tersebut kini mulai berkembang menjadi kawasan pertanian yang produktif. Keberhasilan panen tomat menunjukkan bahwa lahan dengan kondisi awal yang kurang mendukung tetap dapat dioptimalkan melalui penataan, perbaikan kondisi tanah, penerapan teknik budidaya yang tepat, serta kolaborasi dengan masyarakat lokal.</p>'
                    . '<p>Pengelolaan lahan dilakukan bersama para petani lokal di bawah naungan <strong>CV Roberkat</strong>. Keterlibatan petani mencakup proses pengolahan lahan, penanaman, pemeliharaan tanaman, hingga pelaksanaan panen.</p>'
                    . '<h2>Mengubah Lahan Terdegradasi Menjadi Produktif</h2>'
                    . '<p>Sebelum direvitalisasi menjadi kawasan TSTH2, area tersebut merupakan lahan bekas penanaman eukaliptus yang memerlukan pemulihan dan penataan kembali. Kondisi tanah menjadi salah satu tantangan utama dalam pengembangan kawasan untuk kegiatan pertanian dan penelitian.</p>'
                    . '<p>Revitalisasi dilakukan untuk memperbaiki fungsi lahan sekaligus membuka peluang pemanfaatan kawasan secara lebih produktif dan berkelanjutan. Budidaya tomat menjadi salah satu langkah dalam melihat kemampuan lahan mendukung pertumbuhan tanaman hortikultura setelah melalui proses pemulihan.</p>'
                    . '<p>Panen perdana ini menjadi indikator awal bahwa proses revitalisasi mulai memberikan hasil. Keberhasilan tersebut juga menjadi bahan evaluasi untuk menyempurnakan pengelolaan tanah, teknik budidaya, pemupukan, pengairan, dan pemilihan komoditas yang sesuai dengan karakteristik kawasan.</p>'
                    . '<h2>Bertumbuh Bersama Petani Lokal</h2>'
                    . '<p>Keterlibatan petani lokal merupakan bagian penting dalam pengelolaan lahan agroforestri TSTH2. Para petani membawa pengalaman praktis mengenai kondisi lapangan, kebutuhan tanaman, serta berbagai tantangan yang muncul selama proses budidaya.</p>'
                    . '<p>Di bawah naungan CV Roberkat, para petani bekerja bersama TSTH2 untuk mengembangkan lahan tersebut menjadi kawasan yang produktif. Kolaborasi ini mempertemukan pengalaman petani dengan pendekatan pengelolaan dan inovasi pertanian yang dikembangkan di TSTH2.</p>'
                    . '<p>Proses tersebut juga menjadi ruang pertukaran pengetahuan. Pendekatan berbasis penelitian dapat diterapkan dan dievaluasi secara langsung di lahan, sementara pengalaman petani menjadi masukan penting untuk menghasilkan metode budidaya yang lebih sesuai dengan kondisi setempat.</p>'
                    . '<p>Kolaborasi ini diharapkan tidak hanya meningkatkan produktivitas lahan, tetapi juga memperluas manfaat pengembangan kawasan bagi masyarakat di sekitar TSTH2.</p>'
                    . '<h2>Panen Perdana, Langkah Awal Pengembangan</h2>'
                    . '<p>Panen tomat ini bukan sekadar hasil dari satu musim tanam, tetapi menjadi penanda dimulainya pemanfaatan lahan revitalisasi secara lebih produktif.</p>'
                    . '<p>Ke depan, kawasan agroforestri tersebut dapat dikembangkan melalui penanaman berbagai komoditas yang disesuaikan dengan kondisi lahan, tujuan penelitian, serta potensi ekonomi bagi masyarakat. Setiap tahapan pengelolaan akan terus diamati dan dievaluasi untuk menghasilkan sistem budidaya yang efektif dan berkelanjutan.</p>'
                    . '<p>Pengembangan kawasan juga diarahkan untuk mengintegrasikan kegiatan penelitian, praktik pertanian, pengelolaan lingkungan, dan pemberdayaan masyarakat. Dengan pendekatan tersebut, lahan tidak hanya dimanfaatkan sebagai area produksi, tetapi juga sebagai ruang pembelajaran dan pengembangan inovasi.</p>'
                    . '<h2>Revitalisasi yang Menghasilkan Dampak Nyata</h2>'
                    . '<p>Panen perdana tomat menunjukkan bahwa revitalisasi lahan dapat memberikan dampak nyata ketika dilakukan melalui perencanaan yang terarah, pengelolaan yang konsisten, dan kolaborasi yang kuat.</p>'
                    . '<p>Bagi TSTH2, keberhasilan ini sejalan dengan upaya membangun kawasan riset yang mampu menghubungkan ilmu pengetahuan dengan kebutuhan masyarakat dan lingkungan. Pengembangan lahan agroforestri diharapkan dapat menjadi bagian dari model pengelolaan kawasan yang produktif, inklusif, dan berkelanjutan.</p>'
                    . '<p>Dari lahan bekas eukaliptus yang sebelumnya kurang produktif, kini tumbuh tanaman hortikultura yang memberikan hasil. Panen perdana tomat menjadi awal dari perjalanan panjang TSTH2 dalam mengubah lahan yang telah direvitalisasi menjadi sumber pengetahuan, produktivitas, dan manfaat bagi masyarakat lokal.</p>'
                ),
            ],
            [
                'category' => 'Berita',
                'title' => 'Parsingguran II Panen Bawang Putih, TSTH2 dan CV Roberkat Perkuat Potensi Hortikultura',
                'image_path' => '1785748180_parsingguran-ii-panen-bawang-putih-tsth2-dan-cv-roberkat-perkuat-potensi-hortikultura.jpg',
                'status' => 'published',
                'date' => '2026-02-24',
                'created_at' => '2026-08-03 09:09:40',
                'description' => $this->cleanHtml(
                    '<p><strong>24 Februari 2026</strong> — Hamparan bawang putih di Desa Parsingguran II, Kecamatan Pollung, Kabupaten Humbang Hasundutan, akhirnya memasuki masa panen. Umbi yang tumbuh di lahan CV Roberkat tersebut merupakan hasil kerja sama budidaya bersama Taman Sains Teknologi Herbal dan Hortikultura (TSTH2).</p>'
                    . '<p>Panen ini merekam perjalanan selama satu musim tanam, mulai dari penyiapan lahan, penanaman, pemeliharaan, hingga pengangkatan umbi dari dalam tanah. Bagi TSTH2 dan CV Roberkat, hasil yang diperoleh bukan hanya bawang putih yang siap dipanen, tetapi juga sumber pembelajaran untuk memahami potensi budidayanya di dataran tinggi Humbang Hasundutan.</p>'
                    . '<p>Setiap hasil panen memberikan informasi mengenai pertumbuhan tanaman, pembentukan umbi, respons terhadap kondisi lahan, serta efektivitas teknik budidaya yang diterapkan. Informasi tersebut penting sebagai dasar untuk menentukan perbaikan pada musim tanam berikutnya.</p>'
                    . '<h2>Membaca Potensi dari Lahan</h2>'
                    . '<p>Budidaya bawang putih sangat dipengaruhi oleh kondisi lingkungan. Suhu, ketinggian, struktur tanah, kelembapan, kualitas bahan tanam, serta ketepatan dalam pemeliharaan akan menentukan pertumbuhan dan mutu umbi yang dihasilkan.</p>'
                    . '<p>Parsingguran II memiliki karakter dataran tinggi yang berpotensi mendukung pengembangan bawang putih. Namun, potensi suatu wilayah tidak cukup hanya dinilai berdasarkan kondisi geografis. Hasil budidaya di lapangan tetap menjadi ukuran penting untuk melihat kesesuaian tanaman terhadap lingkungan setempat.</p>'
                    . '<p>Selama masa tanam, berbagai aspek menjadi perhatian, termasuk pertumbuhan daun, kesehatan tanaman, pembentukan umbi, pengelolaan air, pemupukan, dan pengendalian organisme pengganggu tanaman.</p>'
                    . '<p>Panen yang dilaksanakan pada 24 Februari 2026 memberikan gambaran awal mengenai kemampuan bawang putih tumbuh pada kondisi lahan di Parsingguran II. Hasil tersebut akan menjadi bahan evaluasi untuk memahami bagian yang telah berjalan baik dan aspek yang masih perlu disempurnakan.</p>'
                    . '<h2>Ketika Riset Hadir di Lapangan</h2>'
                    . '<p>Kerja sama antara TSTH2 dan CV Roberkat mempertemukan pendekatan ilmiah dengan pengalaman pengelolaan pertanian secara langsung.</p>'
                    . '<p>TSTH2 berkontribusi melalui kegiatan pengamatan, evaluasi, dan pengembangan metode budidaya. Sementara itu, CV Roberkat memiliki pengalaman dalam mengelola lahan serta memahami kondisi pertanian di wilayah tersebut.</p>'
                    . '<p>Melalui kerja sama ini, setiap tantangan selama masa budidaya dapat menjadi bahan pembelajaran. Perbedaan ukuran umbi, keseragaman pertumbuhan, kondisi tanaman, efektivitas pemupukan, hingga ketepatan waktu panen dapat digunakan untuk menyusun strategi pengelolaan yang lebih baik.</p>'
                    . '<p>Lahan budidaya tidak hanya berfungsi sebagai tempat produksi, tetapi juga sebagai ruang untuk menguji berbagai pendekatan. Pengetahuan yang diperoleh dari lapangan diharapkan dapat membantu pengembangan metode budidaya yang lebih sesuai dengan karakter lingkungan Humbang Hasundutan.</p>'
                    . '<p>Kolaborasi seperti ini juga memperkuat hubungan antara penelitian dan kebutuhan nyata di sektor pertanian. Hasil riset dapat diuji secara langsung, sedangkan pengalaman di lapangan menjadi masukan penting bagi penyusunan program penelitian berikutnya.</p>'
                    . '<h2>Panen Menjadi Awal Evaluasi</h2>'
                    . '<p>Pengangkatan umbi dari dalam tanah bukan merupakan akhir dari proses budidaya. Setelah panen, hasil yang diperoleh masih perlu diamati dan dievaluasi dari berbagai sisi.</p>'
                    . '<p>Evaluasi dapat mencakup ukuran dan keseragaman umbi, kondisi fisik, kualitas hasil, produktivitas lahan, serta tingkat keberhasilan tanaman selama masa pertumbuhan. Tahapan ini diperlukan untuk mengetahui efektivitas metode budidaya yang telah diterapkan.</p>'
                    . '<p>Hasil evaluasi juga dapat digunakan untuk menentukan kebutuhan perbaikan, mulai dari pemilihan bahan tanam, pengolahan tanah, jarak tanam, pola pemupukan, pengelolaan air, hingga penanganan menjelang dan setelah panen.</p>'
                    . '<p>Satu musim tanam memang belum cukup untuk menjawab seluruh tantangan dalam pengembangan bawang putih. Namun, setiap hasil memberikan pengetahuan baru yang dapat menjadi pijakan untuk meningkatkan kualitas budidaya pada musim berikutnya.</p>'
                    . '<p>Dengan pengamatan yang konsisten, lahan di Parsingguran II dapat terus dikembangkan sebagai ruang pembelajaran sekaligus lokasi produksi bawang putih yang sesuai dengan kondisi daerah.</p>'
                    . '<h2>Menumbuhkan Potensi Hortikultura Daerah</h2>'
                    . '<p>Bawang putih merupakan salah satu komoditas hortikultura strategis yang masih membutuhkan penguatan dari sisi bahan tanam, produktivitas, kemampuan adaptasi, mutu hasil, dan kesinambungan produksi.</p>'
                    . '<p>Pengembangan bawang putih di suatu daerah tidak dapat sepenuhnya mengandalkan metode yang diterapkan di wilayah lain. Setiap kawasan memiliki kondisi tanah, iklim, ketinggian, serta tantangan budidaya yang berbeda.</p>'
                    . '<p>Karena itu, pengamatan langsung dan pembelajaran dari lahan lokal menjadi bagian penting dalam proses pengembangan. Pengetahuan tersebut dapat digunakan untuk memilih pendekatan yang paling sesuai dengan kondisi setempat.</p>'
                    . '<p>Panen bawang putih di Parsingguran II menunjukkan bahwa pengembangan komoditas daerah dapat dimulai melalui kerja yang konkret. Proses tersebut dilakukan dengan menanam, mengamati, mengevaluasi, dan memperbaiki setiap tahapan budidaya secara berkelanjutan.</p>'
                    . '<p>Bagi TSTH2 dan CV Roberkat, panen ini menjadi awal untuk melihat peluang pengembangan bawang putih yang lebih luas di Humbang Hasundutan.</p>'
                    . '<p>Dari tanah Parsingguran II, bawang putih tidak hanya dipanen sebagai hasil pertanian. Setiap umbi juga membawa data, pengalaman, dan pengetahuan baru bagi pengembangan hortikultura berbasis potensi daerah.</p>'
                ),
            ],
            [
                'category' => 'Berita',
                'title' => 'Membaca Gen, Menjaga Masa Depan: TSTH2 Dorong Integrasi Genomik untuk Benih Unggul',
                'image_path' => '1789110329_membaca-gen-menjaga-masa-depan-tsth2-dorong-integrasi-genomik-untuk-benih-unggul.jpg',
                'status' => 'published',
                'date' => '2026-04-01',
                'created_at' => '2026-09-11 07:05:29',
                'description' => $this->cleanHtml(
                    '<p><strong>01 April 2026 - </strong>Taman Sains Teknologi Herbal dan Hortikultura (TSTH2) membahas penguatan riset perbenihan melalui integrasi teknologi genomik. Kegiatan ini dihadiri oleh <strong>Ketua Dewan Ekonomi Nasional (DEN)</strong>, tim dari <strong>College of Pharmaceutical Sciences, Zhejiang University</strong>, <strong>Jinxing Agricultural</strong>, perwakilan pemerintah provinsi, pemerintah kabupaten, serta berbagai pemangku kepentingan terkait.</p>'
                    . '<p>Pertemuan tersebut membahas pemanfaatan genomik untuk mengidentifikasi karakter unggul tanaman, mempercepat pengembangan benih, serta memperkuat konservasi sumber daya genetik Indonesia.</p>'
                    . '<p>Salah satu teknologi yang menjadi perhatian adalah <strong>DNBSEQ-T7</strong>, platform sequencing berkapasitas tinggi yang memungkinkan analisis materi genetik tanaman dalam skala besar. Teknologi ini dapat digunakan untuk mempelajari keragaman genetik, mengidentifikasi variasi genom, serta menyediakan informasi yang mendukung program pemuliaan tanaman.</p>'
                    . '<h2>Mengintegrasikan Riset dari Genom hingga Lapangan</h2>'
                    . '<p>TSTH2 mengintegrasikan berbagai tahapan riset, mulai dari analisis genomik, bioinformatika, pemuliaan tanaman, pengamatan karakter agronomis, hingga pengujian di lapangan.</p>'
                    . '<p>Pendekatan ini memungkinkan data genetik tidak berhenti sebagai hasil sequencing, tetapi diterjemahkan menjadi informasi yang dapat digunakan dalam proses seleksi dan pengembangan benih unggul.</p>'
                    . '<p>Kolaborasi dengan berbagai mitra juga mempertemukan kompetensi dari pemerintah, akademisi, peneliti, mitra internasional, dan sektor pertanian dalam satu agenda pengembangan yang saling terhubung.</p>'
                    . '<h2>Dari Genom Menuju Benih Unggul</h2>'
                    . '<p>Produktivitas, kualitas hasil, kemampuan beradaptasi, serta ketahanan tanaman terhadap tekanan lingkungan memiliki keterkaitan dengan faktor genetik. Teknologi genomik memungkinkan karakter tersebut dipelajari hingga tingkat DNA.</p>'
                    . '<p>Informasi genomik kemudian dapat dipadukan dengan pengamatan karakter tanaman di lapangan untuk memperkuat proses seleksi dan pemuliaan. Dengan pendekatan tersebut, pengembangan varietas dapat dilakukan berdasarkan kombinasi data molekuler dan informasi agronomis.</p>'
                    . '<p>Bagi TSTH2, pemanfaatan genomik diarahkan untuk mempercepat lahirnya inovasi benih yang produktif, adaptif, dan relevan dengan kebutuhan pertanian.</p>'
                    . '<h2>Memperkuat Bank Benih Nasional</h2>'
                    . '<p>Teknologi genomik juga memiliki peran penting dalam mendukung <strong>Bank Benih Nasional</strong>. Koleksi benih tidak hanya perlu disimpan, tetapi juga perlu dipahami identitas, karakter, dan keragaman genetiknya.</p>'
                    . '<p>Data genomik dapat membantu membedakan aksesi, memahami hubungan kekerabatan, serta mengidentifikasi sumber daya genetik yang penting untuk dikonservasi maupun dikembangkan.</p>'
                    . '<p>Dengan pendekatan ini, Bank Benih Nasional dapat berkembang sebagai sumber informasi strategis bagi konservasi, penelitian, dan pemuliaan tanaman.</p>'
                    . '<h2>Menjaga Biodiversitas dan Kedaulatan Pangan</h2>'
                    . '<p>Kekayaan sumber daya genetik Indonesia menjadi modal penting dalam menghadapi perubahan iklim, tantangan lingkungan, dan meningkatnya kebutuhan pangan.</p>'
                    . '<p>Integrasi teknologi <strong>DNBSEQ-T7</strong>, riset pemuliaan, konservasi sumber daya genetik, dan pengembangan benih di TSTH2 diharapkan dapat memperkuat sistem perbenihan berbasis sains.</p>'
                    . '<p>Penguasaan teknologi genomik sekaligus kemampuan menjaga dan memanfaatkan sumber daya genetik menjadi bagian penting dalam memperkuat sistem agrikultur, mempertahankan biodiversitas, mendukung Bank Benih Nasional, dan membangun kedaulatan pangan Indonesia dalam jangka panjang.</p>'
                ),
            ],
            [
                'category' => 'Berita',
                'title' => 'TSTH2 dan Zhejiang University Dorong Herbal Indonesia Menuju Standar Global',
                'image_path' => '1789112056_tsth2-dan-zhejiang-university-dorong-herbal-indonesia-menuju-standar-global.jpg',
                'status' => 'published',
                'date' => '2026-04-23',
                'created_at' => '2026-09-11 07:34:16',
                'description' => $this->cleanHtml(
                    '<p>Prof. Yongping Yu, Deputy Director of Academic Committee, College of Pharmaceutical Sciences, Zhejiang University, bersama tim melakukan <i>kick-off meeting</i> dengan pimpinan Taman Sains Teknologi Herbal dan Hortikultura (TSTH2). Pertemuan ini menjadi langkah awal untuk membangun kolaborasi riset dalam pengembangan tanaman herbal Indonesia menuju obat herbal terstandar yang mampu memenuhi standar farmasi global.</p>'
                    . '<p>Kolaborasi tersebut membawa visi untuk meningkatkan posisi herbal Indonesia dari sekadar sumber bahan alam menjadi produk kesehatan berbasis sains. Pendekatan yang dikembangkan menggabungkan pengetahuan tradisional, standardisasi bahan baku, kimia bahan alam, farmakologi, serta teknologi <i>drug discovery</i>, dengan semangat pengembangan yang dapat disejajarkan dengan kemajuan <i>Traditional Chinese Medicine</i>.</p>'
                    . '<h2>Membawa Herbal Indonesia Lebih Jauh</h2>'
                    . '<p>Salah satu fokus pembahasan adalah pengembangan senyawa aktif herbal melalui <strong>modifikasi molekular</strong>. Pendekatan ini dilakukan untuk meningkatkan potensi, efektivitas, selektivitas, maupun karakteristik senyawa agar lebih sesuai untuk dikembangkan sebagai kandidat obat.</p>'
                    . '<p>Riset juga akan mengintegrasikan <strong>drug design</strong> dan analisis <strong>Structure Activity Relationship (SAR)</strong> untuk memahami hubungan antara struktur molekul dan aktivitas biologisnya. Melalui pendekatan ini, peneliti dapat mempelajari bagian struktur yang berperan terhadap aktivitas suatu senyawa serta merancang modifikasi secara lebih rasional.</p>'
                    . '<p>Pengembangan herbal dengan pendekatan tersebut memungkinkan penelitian bergerak lebih jauh dari sekadar identifikasi ekstrak aktif. Riset diarahkan untuk memahami senyawa yang bekerja, target biologis yang dipengaruhi, serta mekanisme yang mendasari aktivitasnya.</p>'
                    . '<h2>Dari Kick-Off Meeting Menuju Roadmap Kolaborasi</h2>'
                    . '<p>Diskusi yang dimulai pada awal April kemudian dilanjutkan pada <strong>19 April 2026</strong>, ketika Direktur TSTH2, <strong>Sri Fatmawati, Ph.D.</strong>, mengunjungi Zhejiang University untuk memperdalam arah kerja sama dan menyusun langkah implementasi berikutnya.</p>'
                    . '<p>Pertemuan tersebut memfokuskan pembahasan pada penyusunan <strong>kerangka operasional dan roadmap kolaborasi riset</strong>, sehingga setiap tahap penelitian memiliki arah, target, serta pembagian peran yang jelas.</p>'
                    . '<p>Kolaborasi juga dirancang untuk memastikan hubungan yang kuat antara hasil penelitian dan proses hilirisasi. Temuan laboratorium tidak berhenti pada publikasi, tetapi diarahkan menuju pengembangan prototipe, validasi, standardisasi, hingga kesiapan produksi.</p>'
                    . '<p>Fokus berikutnya adalah mempercepat pengembangan produk herbal berpotensi tinggi agar dapat memenuhi persyaratan mutu, keamanan, efektivitas, dan konsistensi yang dibutuhkan dalam standar farmasi internasional.</p>'
                    . '<h2>Menghubungkan Biodiversitas dengan Industri Farmasi</h2>'
                    . '<p>Indonesia memiliki kekayaan tanaman herbal dan senyawa alam yang sangat besar. Tantangannya adalah bagaimana kekayaan tersebut dapat dikembangkan melalui proses ilmiah yang konsisten dan diterjemahkan menjadi produk dengan nilai tambah tinggi.</p>'
                    . '<p>Kolaborasi TSTH2 dan Zhejiang University diarahkan untuk menjembatani kesenjangan tersebut. TSTH2 membawa kekuatan biodiversitas, sumber daya tanaman, dan ekosistem riset herbal, sementara Zhejiang University menghadirkan kompetensi dalam ilmu farmasi, desain obat, dan pengembangan kandidat molekul.</p>'
                    . '<p>Sinergi ini diharapkan dapat membangun jalur pengembangan herbal yang lebih terintegrasi, mulai dari pemilihan tanaman potensial, identifikasi dan optimasi senyawa aktif, pengujian mekanisme biologis, hingga hilirisasi.</p>'
                    . '<p>Bagi TSTH2, tujuan akhirnya bukan hanya menghasilkan penelitian mengenai tanaman herbal Indonesia. Kolaborasi ini diarahkan untuk membawa biodiversitas Indonesia menuju generasi baru produk herbal yang memiliki dasar ilmiah kuat, memenuhi standar farmasi dunia, dan mampu bersaing di tingkat global.</p>'
                ),
            ],
            [
                'category' => 'Berita',
                'title' => 'TSTH2 dan Kalbe Jajaki Pemetaan Molekuler Senyawa Herbal Indonesia',
                'image_path' => '1789114667_tsth2-dan-kalbe-jajaki-pemetaan-molekuler-senyawa-herbal-indonesia.jpg',
                'status' => 'published',
                'date' => '2026-05-05',
                'created_at' => '2026-09-11 08:17:47',
                'description' => $this->cleanHtml(
                    '<p><strong>05 Mei 2026 - </strong>Taman Sains Teknologi Herbal dan Hortikultura (TSTH2) menerima kunjungan <strong>Sie Djohan, Direktur Kalbe Farma</strong>, bersama <strong>dr. Sandy Qlintang, M.Biomed., Presiden Direktur Regenik Kalbe</strong>, dan tim. Pertemuan ini membahas peluang kolaborasi untuk memperkuat pemanfaatan etnomedisin Indonesia melalui riset ilmiah, bioteknologi, dan bioinformatika.</p>'
                    . '<p>Salah satu fokus utama diskusi adalah pengembangan <strong>pustaka senyawa metabolit sekunder</strong> yang diperoleh dari tanaman herbal Indonesia. Pustaka tersebut dapat mengintegrasikan informasi mengenai struktur molekul, sumber tanaman, aktivitas biologis, serta potensi pengembangan masing-masing senyawa.</p>'
                    . '<p>Dengan pendekatan ini, kekayaan kimia tanaman herbal Indonesia tidak hanya terdokumentasi, tetapi juga dapat dipelajari secara lebih sistematis sebagai dasar untuk mengidentifikasi senyawa potensial yang dapat diteliti lebih lanjut.</p>'
                    . '<h2>Membaca Potensi Senyawa melalui Bioinformatika</h2>'
                    . '<p>Bioinformatika menjadi salah satu pendekatan yang dibahas untuk memetakan hubungan antara <strong>struktur molekul, target biologis, potensi terapeutik, serta karakteristik ADME</strong> (<i>Absorption, Distribution, Metabolism, and Excretion</i>).</p>'
                    . '<p>Analisis ini dapat membantu menilai potensi suatu senyawa secara lebih terarah sebelum dilanjutkan ke tahap pengujian biologis yang lebih mendalam.</p>'
                    . '<h2>Dari Etnomedisin Menuju Riset Berbasis Bukti</h2>'
                    . '<p>Indonesia memiliki tradisi panjang dalam pemanfaatan tanaman untuk kesehatan. Pengetahuan etnomedisin tersebut menyimpan informasi penting yang dapat menjadi titik awal dalam mengeksplorasi tanaman dan senyawa dengan potensi biologis maupun terapeutik.</p>'
                    . '<p>Melalui pendekatan ilmiah, tanaman yang selama ini digunakan secara tradisional dapat dipelajari kandungan metabolit sekundernya, aktivitas biologisnya, serta kemungkinan interaksinya dengan target molekuler tertentu.</p>'
                    . '<p>Pendekatan ini membuka ruang bagi pengembangan obat herbal berbasis bukti ilmiah sekaligus memperkuat pemanfaatan biodiversitas Indonesia dalam riset kesehatan.</p>'
                    . '<h2>Menghubungkan Riset dengan Perspektif Industri</h2>'
                    . '<p>Diskusi TSTH2 dan Kalbe juga mempertemukan perspektif penelitian bahan alam dengan kebutuhan pengembangan industri.</p>'
                    . '<p>TSTH2 memiliki kapasitas dalam eksplorasi tanaman herbal, isolasi dan karakterisasi senyawa, serta pengembangan data ilmiah. Sementara itu, keterlibatan Kalbe memberikan perspektif mengenai validasi, pengembangan kandidat, serta tahapan yang diperlukan untuk membawa hasil penelitian menuju aplikasi yang lebih luas.</p>'
                    . '<p>Pertemuan ini menjadi ruang awal untuk melihat berbagai kemungkinan kerja sama yang dapat dikembangkan ke depan, khususnya dalam pemetaan molekuler, bioinformatika, dan pengembangan pustaka senyawa herbal Indonesia.</p>'
                ),
            ],
        ];

        foreach ($berita as $item) {
            Berita::create($item);
        }

        $this->command?->info('BeritaSeeder: ' . count($berita) . ' berita berhasil di-seed dari dump tsthid_database.');
    }

    private function cleanHtml(string $html): string
    {
        $text = preg_replace('/<\/h[1-6]>/i', "\n\n", $html);
        $text = preg_replace('/<h[1-6][^>]*>/i', "\n\n", $text);
        $text = preg_replace('/<\/p>/i', "\n\n", $text);
        $text = preg_replace('/<p[^>]*>/i', '', $text);
        $text = preg_replace('/<br\s*\/?>/i', "\n", $text);
        $text = strip_tags($text);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = str_replace("\u{00A0}", ' ', $text);
        $text = preg_replace("/[ \t]+\n/", "\n", $text);
        $text = preg_replace("/\n{3,}/", "\n\n", $text);

        return trim($text);
    }
}
