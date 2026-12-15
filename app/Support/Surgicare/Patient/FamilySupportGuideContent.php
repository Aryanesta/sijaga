<?php

namespace App\Support\Surgicare\Patient;

final class FamilySupportGuideContent
{
    /**
     * @return array{
     *     title: string,
     *     intro: string,
     *     disclaimer: string,
     *     why_family_role: array{body: string, points: list<string>},
     *     feedback_partial: string,
     *     feedback_complete: string,
     *     question_notes_title: string,
     *     question_notes_placeholder: string,
     *     question_templates: list<string>,
     *     blocks: list<array{
     *         key: string,
     *         badge: string,
     *         heading: string,
     *         summary?: string,
     *         topics?: list<array{title: string, body?: string, points?: list<string>}>,
     *         restrictions?: list<array{action: string, risk: string}>,
     *         checklist: list<array{id: string, label: string}>
     *     }>
     * }
     */
    public static function page(): array
    {
        return [
            'title' => 'Untuk Keluarga',
            'intro' => 'Materi ini ditujukan untuk keluarga atau pendamping pasien. Anda dapat membacanya dan mengisi checklist menggunakan akun pasien terkait, sebagai panduan aman mendukung proses perawatan.',
            'disclaimer' => 'Status materi: DRAFT/edukasi awam — belum divalidasi klinis sepenuhnya. Sebelum digunakan resmi, wajib direview tim keperawatan Ruang Angsoka. Informasi ini bersifat pendukung dan tidak menggantikan instruksi dokter, perawat, SOP rumah sakit, maupun keputusan klinis individual.',
            'why_family_role' => [
                'body' => 'Namun, dukungan keluarga perlu diarahkan dengan tepat agar membantu, bukan justru menghambat atau membahayakan proses perawatan. Modul ini disusun untuk menjembatani niat baik keluarga dengan panduan yang aman.',
                'points' => [
                    'Menurunkan tingkat kecemasan pasien sebelum operasi',
                    'Membantu pasien lebih patuh terhadap instruksi pemulihan',
                    'Mempercepat deteksi dini perubahan kondisi (karena keluarga mengenal kebiasaan pasien sehari-hari)',
                    'Memberi rasa aman secara emosional, yang berkontribusi pada proses penyembuhan',
                ],
            ],
            'feedback_partial' => 'Masih ada bagian checklist yang perlu dicentang. Silakan baca kembali materi terkait atau tanyakan kepada perawat.',
            'feedback_complete' => 'Checklist kesiapan keluarga selesai. Terus ikuti instruksi tenaga kesehatan dan gunakan catatan pertanyaan saat bertemu perawat.',
            'question_notes_title' => 'Catat pertanyaan keluarga',
            'question_notes_placeholder' => 'Tulis pertanyaan yang ingin disampaikan saat bertemu perawat atau dokter…',
            'question_templates' => [
                'Kapan pasien boleh mulai duduk/berjalan?',
                'Kapan pasien boleh makan dan minum seperti biasa?',
                'Apakah pasien boleh dimandikan hari ini?',
                'Bagaimana cara membantu pasien berpindah posisi dengan aman?',
                'Obat apa saja yang akan diberikan dan untuk apa fungsinya?',
                'Apa tanda-tanda yang harus kami laporkan segera?',
                'Kapan perkiraan pasien boleh pulang?',
                'Apa yang perlu kami siapkan di rumah untuk masa pemulihan?',
            ],
            'blocks' => [
                [
                    'key' => 'sebelum',
                    'badge' => '1',
                    'heading' => 'Sebelum operasi',
                    'summary' => 'Dukungan emosional, komunikasi dengan tenaga kesehatan, dan persiapan praktis.',
                    'topics' => [
                        [
                            'title' => 'Dukungan emosional',
                            'points' => [
                                'Hadir secara fisik — duduk di samping pasien, memegang tangan, atau sekadar berada di ruangan yang sama sudah memberi efek menenangkan.',
                                'Validasi perasaan — hindari kalimat yang meremehkan; lebih baik menegaskan bahwa kekhawatiran wajar dan Anda menemani.',
                                'Menjaga suasana tenang — hindari membahas hal-hal yang memicu stres tepat sebelum operasi.',
                                'Humor ringan bila sesuai — sesuaikan dengan karakter pasien.',
                            ],
                        ],
                        [
                            'title' => 'Membantu komunikasi dengan tenaga kesehatan',
                            'points' => [
                                'Menemani saat dokter/perawat memberi penjelasan agar detail tidak terlewat.',
                                'Membantu menyusun pertanyaan sebelum bertemu dokter (durasi operasi, efek anestesi, tanda waspada, dll.).',
                                'Mencatat jawaban — gunakan buku catatan atau fitur Catat Pertanyaan di aplikasi.',
                            ],
                        ],
                        [
                            'title' => 'Membantu persiapan praktis',
                            'points' => [
                                'Memastikan dokumen (KTP, kartu BPJS/asuransi, rujukan, hasil pemeriksaan) lengkap dan mudah diakses.',
                                'Menyiapkan pakaian dan barang pribadi sesuai ketentuan ruangan.',
                                'Mengingatkan instruksi puasa/persiapan dengan menegaskan kembali arahan tenaga kesehatan, bukan menentukan sendiri.',
                                'Mengatur logistik antar, menunggu, dan pengasuhan di rumah selama proses berlangsung.',
                            ],
                        ],
                    ],
                    'checklist' => [
                        ['id' => 'f_sebelum_emosi', 'label' => 'Saya memahami cara memberikan dukungan emosional kepada pasien.'],
                        ['id' => 'f_sebelum_dokumen', 'label' => 'Saya sudah membantu menyiapkan dokumen dan kebutuhan pasien.'],
                        ['id' => 'f_sebelum_tanya', 'label' => 'Saya tahu bagaimana membantu pasien menyampaikan pertanyaan ke tenaga kesehatan.'],
                        ['id' => 'f_sebelum_instruksi', 'label' => 'Saya memahami bahwa instruksi puasa/obat mengikuti arahan tenaga kesehatan, bukan asumsi keluarga.'],
                    ],
                ],
                [
                    'key' => 'setelah',
                    'badge' => '2',
                    'heading' => 'Setelah operasi',
                    'summary' => 'Pendampingan pemulihan, observasi, kebutuhan sehari-hari, dan dukungan emosional.',
                    'topics' => [
                        [
                            'title' => 'Fase pemulihan awal',
                            'points' => [
                                'Pasien mungkin mengantuk atau bingung akibat sisa anestesi — normal, tetapi lapor bila kesadaran terasa tidak wajar atau memburuk.',
                                'Bicara tenang dan sederhana; hindari banyak informasi sekaligus saat pasien baru sadar.',
                                'Bantu orientasi: operasi selesai, lokasi ruangan, dan kehadiran keluarga.',
                            ],
                        ],
                        [
                            'title' => 'Mendukung kenyamanan fisik',
                            'points' => [
                                'Atur bantal/selimut sesuai arahan perawat.',
                                'Hubungkan perawat bila pasien memerlukan sesuatu, alih-alih menanganinya sendiri.',
                                'Temani latihan duduk/berdiri/berjalan sesuai jadwal yang diinstruksikan, tanpa memaksa.',
                            ],
                        ],
                        [
                            'title' => 'Mengamati dan melaporkan perubahan kondisi',
                            'body' => 'Keluarga sering menyadari perubahan kecil lebih dulu. Prinsip: keluarga tidak perlu mendiagnosis, cukup mengenali "ini terlihat berbeda dari biasanya" lalu melaporkannya.',
                            'points' => [
                                'Perubahan warna kulit (pucat, kebiruan)',
                                'Perubahan pola napas (lebih cepat, terlihat berat)',
                                'Keringat dingin berlebihan',
                                'Pasien lebih bingung, mengantuk berlebihan, atau sulit dibangunkan',
                                'Keluhan nyeri dari ekspresi wajah meski tidak disampaikan verbal',
                                'Perubahan pada balutan luka (lihat materi Setelah Operasi pasien)',
                            ],
                        ],
                        [
                            'title' => 'Membantu kebutuhan sehari-hari',
                            'points' => [
                                'Makan/minum hanya sesuai instruksi.',
                                'Kebersihan diri ringan sesuai arahan perawat.',
                                'Pengingat lembut jadwal obat, latihan napas, atau mobilisasi — tanpa memaksa.',
                            ],
                        ],
                        [
                            'title' => 'Mendukung kondisi emosional pasca operasi',
                            'points' => [
                                'Reaksi lemas, sedih, atau frustrasi wajar selama pemulihan.',
                                'Hindari membandingkan dengan orang lain; setiap pemulihan berbeda.',
                                'Berikan apresiasi kecil atas progres pasien.',
                            ],
                        ],
                    ],
                    'checklist' => [
                        ['id' => 'f_setelah_anestesi', 'label' => 'Saya memahami kondisi umum pasien pasca-anestesi (mengantuk, bingung sementara).'],
                        ['id' => 'f_setelah_kenyamanan', 'label' => 'Saya tahu cara membantu kenyamanan fisik pasien sesuai arahan.'],
                        ['id' => 'f_setelah_lapor', 'label' => 'Saya memahami tanda-tanda yang perlu saya laporkan ke perawat.'],
                        ['id' => 'f_post_batas', 'label' => 'Saya tahu batasan hal yang tidak boleh saya lakukan sendiri.'],
                        ['id' => 'f_setelah_bantuan', 'label' => 'Saya mengetahui kapan harus segera meminta bantuan.'],
                        ['id' => 'f_setelah_selfcare', 'label' => 'Saya memahami pentingnya menjaga kondisi diri saya sendiri selama mendampingi pasien.'],
                    ],
                ],
                [
                    'key' => 'batasan',
                    'badge' => '3',
                    'heading' => 'Yang tidak boleh dilakukan tanpa instruksi',
                    'summary' => 'Niat baik yang salah arah dapat membahayakan pasien.',
                    'restrictions' => [
                        ['action' => 'Memberikan obat sendiri (termasuk obat dari rumah/warung)', 'risk' => 'Berpotensi interaksi obat, overdosis, atau menutupi gejala penting'],
                        ['action' => 'Memberi makan/minum sebelum dipastikan boleh', 'risk' => 'Risiko mual, muntah, tersedak, atau komplikasi pencernaan'],
                        ['action' => 'Membuka atau mengganti balutan luka', 'risk' => 'Meningkatkan risiko infeksi dan mengganggu penyembuhan'],
                        ['action' => 'Memindahkan/menggerakkan pasien tanpa instruksi mobilisasi', 'risk' => 'Risiko jatuh, cedera area operasi, atau gangguan sirkulasi'],
                        ['action' => 'Memaksa pasien bergerak/berlatih di luar kemampuannya', 'risk' => 'Cedera baru atau memperlambat pemulihan'],
                        ['action' => 'Mengabaikan atau meremehkan keluhan pasien', 'risk' => 'Keluhan kecil bisa jadi tanda awal komplikasi'],
                        ['action' => 'Mengganti instruksi tenaga kesehatan dengan informasi internet/media sosial', 'risk' => 'Informasi umum tidak memperhitungkan kondisi spesifik pasien'],
                    ],
                    'checklist' => [],
                ],
                [
                    'key' => 'darurat',
                    'badge' => '4',
                    'heading' => 'Kapan segera meminta bantuan',
                    'summary' => 'Kalau ragu, jangan ditunda — laporkan ke perawat.',
                    'topics' => [
                        [
                            'title' => 'Segera hubungi atau panggil perawat bila',
                            'points' => [
                                'Keluhan pasien semakin berat atau tidak biasa',
                                'Nyeri sangat mengganggu dan tidak membaik',
                                'Perdarahan dari luka atau tempat tidak biasa',
                                'Sesak napas atau napas terlihat berat',
                                'Perubahan pada luka operasi',
                                'Perubahan kesadaran (sulit dibangunkan, bingung, bicara tidak jelas tiba-tiba)',
                                'Demam atau suhu tubuh tidak wajar',
                                'Keluarga merasa ragu apakah suatu tindakan boleh dilakukan',
                            ],
                        ],
                        [
                            'title' => 'Prinsip utama',
                            'body' => 'Kalau ragu, jangan ditunda dan jangan ditangani sendiri — tanyakan atau laporkan ke perawat. Lebih baik bertanya dan ternyata tidak apa-apa, daripada menunggu dan ternyata terlambat.',
                        ],
                    ],
                    'checklist' => [],
                ],
                [
                    'key' => 'selfcare',
                    'badge' => '5',
                    'heading' => 'Merawat diri sebagai pendamping',
                    'summary' => 'Keluarga yang kelelahan sulit mendukung pasien dengan baik.',
                    'topics' => [
                        [
                            'title' => 'Caregiver self-care',
                            'points' => [
                                'Bergantian menjaga dengan anggota keluarga lain bila memungkinkan.',
                                'Tetap makan dan istirahat cukup.',
                                'Meminta penjelasan berulang kepada tenaga kesehatan tanpa sungkan.',
                                'Menyampaikan kekhawatiran diri sendiri kepada perawat juga diperbolehkan.',
                            ],
                        ],
                    ],
                    'checklist' => [],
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
