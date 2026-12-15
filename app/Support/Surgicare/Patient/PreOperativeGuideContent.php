<?php

namespace App\Support\Surgicare\Patient;

final class PreOperativeGuideContent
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
     *         why_important: string,
     *         topics: list<array{title: string, body?: string, points?: list<string>}>,
     *         checklist: list<array{id: string, label: string}>
     *     }>
     * }
     */
    public static function page(): array
    {
        return [
            'title' => 'Sebelum Operasi',
            'intro' => 'Pelajari persiapan sebelum operasi langkah demi langkah. Baca setiap bagian, lalu centang checklist konfirmasi pemahaman setelah Anda siap.',
            'disclaimer' => 'Seluruh isi materi di halaman ini bersifat edukasi umum/pendukung. Detail klinis spesifik (durasi puasa, obat yang dihentikan/dilanjutkan, jenis pemeriksaan, dan sejenisnya) tetap mengikuti instruksi tenaga kesehatan dan SOP Ruang Angsoka, karena berbeda untuk tiap pasien dan jenis tindakan.',
            'feedback_partial' => 'Masih ada informasi yang perlu diperjelas. Silakan periksa kembali bagian yang belum dicentang dan tanyakan kepada perawat yang merawat Anda.',
            'feedback_complete' => 'Checklist pemahaman sebelum operasi selesai. Anda dapat melanjutkan ke cek paham pra-op.',
            'blocks' => [
                [
                    'key' => 'a',
                    'heading' => 'Pahami rencana operasi',
                    'why_important' => 'Memahami tindakan yang akan dijalani membantu pasien merasa lebih tenang dan siap secara mental. Pasien yang memahami apa, mengapa, dan bagaimana suatu tindakan dilakukan cenderung lebih kooperatif selama proses perawatan dan lebih cepat mengenali bila ada sesuatu yang tidak sesuai rencana.',
                    'topics' => [
                        [
                            'title' => 'Apa yang akan dilakukan',
                            'body' => 'Tenaga kesehatan (dokter bedah/anestesi/perawat) akan menjelaskan nama tindakan, area tubuh yang akan ditangani, dan gambaran umum prosesnya. Pasien berhak meminta penjelasan ini diulang dengan bahasa yang lebih sederhana bila belum paham.',
                        ],
                        [
                            'title' => 'Tujuan tindakan',
                            'body' => 'Setiap operasi memiliki tujuan medis tertentu (mis. mengangkat jaringan bermasalah, memperbaiki fungsi organ, mengatasi cedera). Memahami tujuan ini membantu pasien memahami mengapa persiapan tertentu diperlukan.',
                        ],
                        [
                            'title' => 'Kesempatan bertanya',
                            'body' => 'Bagian dari persetujuan tindakan (informed consent) adalah memastikan pasien benar-benar paham, bukan sekadar menandatangani formulir. Pasien dianjurkan mencatat pertanyaan sebelum bertemu dokter/perawat agar tidak lupa.',
                        ],
                        [
                            'title' => 'Kepada siapa bertanya',
                            'body' => 'Biasanya perawat ruangan adalah kontak pertama yang paling mudah dihubungi sehari-hari, sedangkan dokter penanggung jawab menjelaskan hal-hal yang lebih spesifik secara medis.',
                        ],
                    ],
                    'checklist' => [
                        ['id' => 'a_tindakan', 'label' => 'Saya mengetahui tindakan yang akan dilakukan.'],
                        ['id' => 'a_tujuan', 'label' => 'Saya memahami tujuan tindakan berdasarkan penjelasan tenaga kesehatan.'],
                        ['id' => 'a_tanya', 'label' => 'Saya sudah mendapatkan kesempatan untuk bertanya.'],
                        ['id' => 'a_kontak', 'label' => 'Saya mengetahui kepada siapa saya dapat bertanya jika masih belum jelas.'],
                    ],
                ],
                [
                    'key' => 'b',
                    'heading' => 'Sampaikan informasi kesehatan',
                    'why_important' => 'Informasi kesehatan yang lengkap dan jujur membantu tim medis merencanakan tindakan dengan lebih aman. Informasi yang tidak disampaikan (baik karena lupa maupun dianggap tidak penting) dapat memengaruhi keputusan klinis, misalnya pemilihan jenis anestesi atau kewaspadaan terhadap reaksi tertentu selama tindakan.',
                    'topics' => [
                        [
                            'title' => 'Obat',
                            'body' => 'Sampaikan semua obat yang sedang dikonsumsi, termasuk obat bebas, suplemen, vitamin, atau jamu, karena beberapa di antaranya dapat memengaruhi pembekuan darah atau berinteraksi dengan obat anestesi. Jangan berasumsi bahwa obat "kecil" seperti vitamin tidak perlu disebutkan.',
                        ],
                        [
                            'title' => 'Alergi',
                            'body' => 'Sampaikan alergi obat, makanan, atau bahan tertentu (misalnya lateks) beserta bentuk reaksinya (gatal, sesak, bengkak, dsb.) agar tim medis dapat menghindari pemicu tersebut.',
                        ],
                        [
                            'title' => 'Riwayat kesehatan',
                            'body' => 'Kondisi seperti tekanan darah tinggi, diabetes, gangguan jantung, atau paru-paru dapat memengaruhi cara tim medis mempersiapkan dan memantau pasien selama dan setelah operasi.',
                        ],
                        [
                            'title' => 'Riwayat tindakan',
                            'body' => 'Pengalaman operasi sebelumnya, termasuk masalah dengan anestesi (misalnya mual berat, sulit sadar, atau reaksi tidak biasa), adalah informasi berharga untuk mengantisipasi kejadian serupa.',
                        ],
                    ],
                    'checklist' => [
                        ['id' => 'b_alergi', 'label' => 'Saya sudah menyampaikan alergi yang saya ketahui.'],
                        ['id' => 'b_obat', 'label' => 'Saya sudah menyampaikan obat yang sedang digunakan.'],
                        ['id' => 'b_penyakit', 'label' => 'Saya sudah menyampaikan riwayat penyakit.'],
                        ['id' => 'b_riwayat', 'label' => 'Saya sudah menyampaikan riwayat operasi/tindakan sebelumnya.'],
                        ['id' => 'b_keluhan', 'label' => 'Saya sudah menyampaikan perubahan kondisi atau keluhan yang saya alami.'],
                    ],
                ],
                [
                    'key' => 'c',
                    'heading' => 'Persiapan fisik',
                    'why_important' => 'Persiapan fisik yang tepat mengurangi risiko komplikasi selama tindakan, seperti aspirasi (makanan/cairan masuk ke saluran napas saat dibius) atau infeksi pada area operasi.',
                    'topics' => [
                        [
                            'title' => 'Kebersihan diri',
                            'body' => 'Menjaga kebersihan tubuh, termasuk area yang akan dioperasi, membantu mengurangi risiko infeksi. Beberapa fasilitas kesehatan memiliki instruksi khusus seperti mandi dengan sabun antiseptik sebelum tindakan.',
                        ],
                        [
                            'title' => 'Makan dan minum',
                            'body' => 'Instruksi puasa sebelum operasi (umumnya terkait anestesi) bertujuan mengosongkan lambung agar risiko muntah dan aspirasi saat dibius berkurang. Durasi puasa berbeda-beda tergantung jenis anestesi dan kondisi pasien, sehingga harus mengikuti instruksi tenaga kesehatan, bukan aturan umum yang dibaca di internet.',
                        ],
                        [
                            'title' => 'Obat',
                            'body' => 'Beberapa obat (misalnya pengencer darah) mungkin perlu dihentikan sementara sebelum operasi, sementara obat lain (misalnya untuk tekanan darah) justru harus tetap diminum. Keputusan ini bersifat individual dan hanya boleh diputuskan oleh tenaga kesehatan yang merawat.',
                        ],
                        [
                            'title' => 'Pemeriksaan',
                            'body' => 'Pemeriksaan seperti tes darah, EKG, atau rontgen sebelum operasi membantu memastikan pasien dalam kondisi yang aman untuk menjalani tindakan dan anestesi.',
                        ],
                        [
                            'title' => 'Kebutuhan pribadi',
                            'body' => 'Menyiapkan barang yang benar-benar diperlukan (dokumen identitas, hasil pemeriksaan, pakaian ganti sesuai ketentuan) dan menghindari membawa barang berharga yang tidak diperlukan untuk mengurangi risiko kehilangan/kerepotan.',
                        ],
                    ],
                    'checklist' => [
                        ['id' => 'c_kebersihan', 'label' => 'Saya memahami instruksi kebersihan diri.'],
                        ['id' => 'c_makan', 'label' => 'Saya memahami instruksi makan dan minum yang diberikan.'],
                        ['id' => 'c_obat', 'label' => 'Saya memahami instruksi terkait obat.'],
                        ['id' => 'c_pemeriksaan', 'label' => 'Saya mengetahui pemeriksaan yang perlu saya jalani.'],
                        ['id' => 'c_pribadi', 'label' => 'Saya sudah menyiapkan kebutuhan pribadi sesuai arahan.'],
                    ],
                ],
                [
                    'key' => 'd',
                    'heading' => 'Persiapan psikologis',
                    'why_important' => 'Rasa cemas menjelang operasi adalah reaksi yang wajar dan dialami banyak orang — bukan tanda kelemahan. Kecemasan yang tidak disampaikan justru dapat memengaruhi tekanan darah, detak jantung, dan kenyamanan pasien selama proses perawatan.',
                    'topics' => [
                        [
                            'title' => 'Penjelasan materi',
                            'points' => [
                                'Menyampaikan rasa takut atau khawatir kepada perawat membuka kesempatan untuk mendapatkan penjelasan tambahan yang bisa meredakan kecemasan tersebut.',
                                'Dukungan keluarga terbukti membantu pasien merasa lebih tenang; pasien dianjurkan untuk tidak ragu meminta didampingi.',
                                'Latihan napas sederhana (tarik napas perlahan, tahan sebentar, embuskan perlahan) dapat digunakan sebagai teknik relaksasi ringan untuk meredakan ketegangan — ini bukan terapi medis dan tidak menggantikan penanganan kecemasan yang memerlukan bantuan profesional.',
                            ],
                        ],
                    ],
                    'checklist' => [
                        ['id' => 'd_khawatir', 'label' => 'Saya sudah menyampaikan kekhawatiran yang saya rasakan.'],
                        ['id' => 'd_kontak', 'label' => 'Saya tahu kepada siapa saya dapat bertanya.'],
                        ['id' => 'd_penjelasan', 'label' => 'Saya merasa memiliki kesempatan untuk mendapatkan penjelasan kembali.'],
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
     * IDs used to mark pre-op guide complete (all block checklist items).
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
