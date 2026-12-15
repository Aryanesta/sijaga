<?php

namespace App\Support\Surgicare\Patient;

final class PostOperativeGuideContent
{
    /**
     * @return array{
     *     title: string,
     *     intro: string,
     *     disclaimer: string,
     *     feedback_partial: string,
     *     feedback_complete: string,
     *     blocks: list<array{
     *         key: string,
     *         heading: string,
     *         summary?: string,
     *         topics: list<array{title: string, body?: string, points?: list<string>}>,
     *         checklist: list<array{id: string, label: string}>
     *     }>
     * }
     */
    public static function page(): array
    {
        return [
            'title' => 'Setelah Operasi',
            'intro' => 'Pelajari pemulihan setelah operasi langkah demi langkah. Baca setiap bagian, lalu centang checklist konfirmasi pemahaman setelah Anda siap.',
            'disclaimer' => 'Seluruh isi materi di halaman ini bersifat edukasi umum/pendukung. Detail klinis spesifik tetap mengikuti instruksi tenaga kesehatan dan SOP Ruang Angsoka, karena berbeda untuk tiap pasien dan jenis tindakan.',
            'feedback_partial' => 'Masih ada bagian yang perlu Anda pahami. Silakan buka kembali materi yang belum dicentang atau tanyakan kepada perawat.',
            'feedback_complete' => 'Checklist pemulihan selesai. Tetap ikuti instruksi tenaga kesehatan yang merawat Anda.',
            'blocks' => [
                [
                    'key' => 'a',
                    'heading' => 'Proses pemulihan',
                    'summary' => 'Pemantauan di ruang pemulihan dan pemulihan bertahap sesuai instruksi.',
                    'topics' => [
                        [
                            'title' => 'Penjelasan materi',
                            'body' => 'Setelah operasi, pasien biasanya dipindahkan ke ruang pemulihan untuk dipantau secara ketat (tekanan darah, denyut nadi, kesadaran, pernapasan) selama efek anestesi berangsur hilang. Pemulihan bersifat bertahap — setiap pasien berbeda tergantung jenis operasi, kondisi kesehatan, dan respons tubuh masing-masing. Aktivitas seperti duduk, berdiri, atau berjalan akan ditingkatkan secara perlahan sesuai instruksi, bukan berdasarkan keinginan pasien semata.',
                        ],
                    ],
                    'checklist' => [
                        ['id' => 'a_pantau', 'label' => 'Saya memahami bahwa kondisi saya akan dipantau setelah operasi.'],
                        ['id' => 'a_bertahap', 'label' => 'Saya memahami bahwa pemulihan dilakukan secara bertahap.'],
                        ['id' => 'a_aktivitas', 'label' => 'Saya memahami bahwa aktivitas disesuaikan dengan kondisi dan instruksi tenaga kesehatan.'],
                    ],
                ],
                [
                    'key' => 'b',
                    'heading' => 'Nyeri',
                    'summary' => 'Melaporkan nyeri adalah bagian penting perawatan, bukan tanda lemah.',
                    'topics' => [
                        [
                            'title' => 'Penjelasan materi',
                            'body' => 'Nyeri setelah operasi adalah hal yang umum karena adanya luka dan proses penyembuhan jaringan. Melaporkan nyeri bukan tanda lemah, melainkan bagian penting dari perawatan — perawat menggunakan informasi ini untuk menilai skala nyeri dan menentukan penanganan yang sesuai (misalnya pemberian obat pereda nyeri sesuai instruksi dokter). Menahan nyeri tanpa melapor dapat memperlambat pemulihan dan mengganggu istirahat serta mobilisasi.',
                        ],
                        [
                            'title' => 'Yang perlu disampaikan',
                            'points' => [
                                'Seberapa berat nyeri dirasakan',
                                'Lokasi nyeri',
                                'Apakah nyeri bertambah, berkurang, atau berubah sifat (misalnya dari nyeri tumpul menjadi berdenyut)',
                            ],
                        ],
                    ],
                    'checklist' => [
                        ['id' => 'b_lapor', 'label' => 'Saya tahu bahwa nyeri perlu disampaikan kepada perawat.'],
                        ['id' => 'b_berubah', 'label' => 'Saya akan memberitahu perawat jika nyeri bertambah atau berubah.'],
                        ['id' => 'b_tahan', 'label' => 'Saya tahu bahwa saya tidak perlu menahan keluhan tanpa melaporkannya.'],
                    ],
                ],
                [
                    'key' => 'c',
                    'heading' => 'Perawatan luka',
                    'summary' => 'Ikuti instruksi perawatan luka; laporkan tanda yang mengkhawatirkan.',
                    'topics' => [
                        [
                            'title' => 'Penjelasan materi',
                            'body' => 'Luka operasi memerlukan waktu untuk sembuh, dan balutan biasanya dipasang untuk melindungi luka dari kotoran dan bakteri. Membuka balutan sendiri tanpa instruksi dapat meningkatkan risiko infeksi atau mengganggu proses penyembuhan.',
                        ],
                        [
                            'title' => 'Tanda yang perlu segera dilaporkan',
                            'points' => [
                                'Perdarahan — darah yang merembes atau menetes dari balutan',
                                'Perubahan kondisi luka — kemerahan yang meluas, luka yang tampak terbuka',
                                'Cairan tidak biasa — nanah, cairan berbau, atau warna yang mencurigakan',
                                'Pembengkakan — terutama bila disertai nyeri yang meningkat',
                                'Nyeri yang semakin berat di area luka',
                            ],
                        ],
                    ],
                    'checklist' => [
                        ['id' => 'c_instruksi', 'label' => 'Saya memahami instruksi perawatan luka.'],
                        ['id' => 'c_balutan', 'label' => 'Saya tahu bahwa saya tidak boleh membuka balutan tanpa instruksi.'],
                        ['id' => 'c_perubahan', 'label' => 'Saya tahu bahwa perubahan pada luka perlu disampaikan kepada perawat.'],
                    ],
                ],
                [
                    'key' => 'd',
                    'heading' => 'Mobilisasi',
                    'summary' => 'Bergerak bertahap sesuai instruksi tenaga kesehatan.',
                    'topics' => [
                        [
                            'title' => 'Penjelasan materi',
                            'body' => 'Bergerak secara bertahap setelah operasi (disebut mobilisasi dini bila sesuai kondisi) dapat membantu mencegah komplikasi seperti kekakuan otot, gangguan sirkulasi, atau masalah pernapasan. Namun, waktu dan cara mobilisasi harus sesuai instruksi tenaga kesehatan, karena terlalu cepat bergerak tanpa arahan bisa berisiko (misalnya pusing, jatuh, atau membebani area operasi).',
                        ],
                        [
                            'title' => 'Untuk pasien',
                            'points' => [
                                'Tanyakan kepada perawat apakah dan kapan Anda sudah boleh duduk/berdiri/berjalan',
                                'Gunakan alat bantu (misalnya walker, kursi) bila disediakan',
                                'Segera beri tahu bila merasa pusing, lemas, atau tidak stabil saat bergerak',
                            ],
                        ],
                        [
                            'title' => 'Untuk keluarga',
                            'body' => 'Jangan memindahkan atau membantu pasien berjalan sebelum mengetahui instruksi mobilisasi dari perawat, karena gerakan yang salah dapat membahayakan pasien maupun keluarga yang membantu. Materi peran keluarga lebih lengkap ada di halaman Untuk Keluarga.',
                        ],
                    ],
                    'checklist' => [
                        ['id' => 'd_izin', 'label' => 'Saya mengetahui apakah saya sudah diperbolehkan bergerak.'],
                        ['id' => 'd_bantuan', 'label' => 'Saya mengetahui apakah saya membutuhkan bantuan.'],
                        ['id' => 'd_minta', 'label' => 'Saya akan meminta bantuan jika diperlukan.'],
                        ['id' => 'd_paksa', 'label' => 'Saya tidak akan memaksakan diri.'],
                    ],
                ],
                [
                    'key' => 'e',
                    'heading' => 'Makan dan minum',
                    'summary' => 'Makan dan minum dimulai bertahap sesuai arahan tenaga kesehatan.',
                    'topics' => [
                        [
                            'title' => 'Penjelasan materi',
                            'body' => 'Setelah operasi, sistem pencernaan mungkin memerlukan waktu untuk kembali berfungsi normal, terutama setelah anestesi atau tindakan pada organ pencernaan. Karena itu, makan/minum sering dimulai secara bertahap (misalnya dari air putih ke makanan lunak) sesuai arahan, bukan langsung makanan biasa. Memulai makan/minum sebelum diizinkan berisiko menimbulkan mual, muntah, atau gangguan lain.',
                        ],
                    ],
                    'checklist' => [
                        ['id' => 'e_instruksi', 'label' => 'Saya memahami bahwa makan dan minum mengikuti instruksi tenaga kesehatan.'],
                        ['id' => 'e_tanya', 'label' => 'Saya akan bertanya jika belum mengetahui kapan saya diperbolehkan makan/minum.'],
                    ],
                ],
                [
                    'key' => 'f',
                    'heading' => 'Obat',
                    'summary' => 'Gunakan obat sesuai instruksi; laporkan efek samping, jangan ubah dosis sendiri.',
                    'topics' => [
                        [
                            'title' => 'Penjelasan materi',
                            'body' => 'Obat setelah operasi (misalnya pereda nyeri, antibiotik, atau obat rutin lain) diberikan dengan dosis dan jadwal yang sudah disesuaikan dengan kondisi pasien. Mengubah dosis atau jadwal secara sepihak — termasuk berhenti minum obat karena merasa "sudah membaik" — dapat mengganggu efektivitas pengobatan atau menimbulkan efek yang tidak diinginkan. Bila muncul efek samping (misalnya mual, ruam, kantuk berlebihan), sampaikan kepada perawat/dokter alih-alih menghentikan obat sendiri.',
                        ],
                    ],
                    'checklist' => [
                        ['id' => 'f_pakai', 'label' => 'Saya memahami penggunaan obat sesuai instruksi.'],
                        ['id' => 'f_dosis', 'label' => 'Saya tidak akan mengubah dosis sendiri.'],
                        ['id' => 'f_stop', 'label' => 'Saya tidak akan menghentikan obat tanpa berkonsultasi.'],
                        ['id' => 'f_lapor', 'label' => 'Saya akan melaporkan keluhan terkait obat kepada tenaga kesehatan.'],
                    ],
                ],
                [
                    'key' => 'g',
                    'heading' => 'Kondisi yang perlu segera dilaporkan',
                    'summary' => 'Segera laporkan perubahan kondisi yang mengkhawatirkan.',
                    'topics' => [
                        [
                            'title' => 'Penjelasan materi',
                            'body' => 'Beberapa perubahan kondisi setelah operasi dapat menjadi tanda komplikasi yang memerlukan penanganan segera. Pasien dan keluarga dianjurkan untuk tidak menunggu atau "melihat dulu apakah membaik sendiri" bila mengalami salah satu dari hal berikut (daftar final tetap mengikuti SOP dan kebijakan klinis Ruang Angsoka):',
                        ],
                        [
                            'title' => 'Perhatikan hal berikut',
                            'points' => [
                                'Keluhan yang semakin berat dari waktu ke waktu',
                                'Perdarahan yang tidak berhenti atau bertambah banyak',
                                'Sesak napas atau kesulitan bernapas',
                                'Perubahan mencurigakan pada luka (lihat bagian Perawatan Luka)',
                                'Demam',
                                'Muntah yang terjadi berulang kali',
                                'Perubahan kesadaran (misalnya menjadi bingung, sulit dibangunkan)',
                                'Kelemahan atau pusing yang mengkhawatirkan',
                                'Perubahan kondisi lain yang dirasakan tidak biasa dibanding sebelumnya',
                            ],
                        ],
                    ],
                    'checklist' => [
                        ['id' => 'g_lapor', 'label' => 'Saya mengetahui bahwa perubahan kondisi perlu dilaporkan.'],
                        ['id' => 'g_kepada', 'label' => 'Saya mengetahui kepada siapa saya harus melapor.'],
                        ['id' => 'g_tunggu', 'label' => 'Saya memahami bahwa saya tidak perlu menunggu jika kondisi saya mengkhawatirkan.'],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return list<string>
     */
    public static function allChecklistItemIds(): array
    {
        return self::masterChecklistItemIds();
    }

    /**
     * IDs used to mark post-op guide complete (all block checklist items).
     *
     * @return list<string>
     */
    public static function masterChecklistItemIds(): array
    {
        $ids = [];

        foreach (self::page()['blocks'] as $block) {
            foreach ($block['checklist'] as $item) {
                $ids[] = $item['id'];
            }
        }

        return $ids;
    }
}
