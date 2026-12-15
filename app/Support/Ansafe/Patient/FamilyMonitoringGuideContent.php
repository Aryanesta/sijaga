<?php

namespace App\Support\Ansafe\Patient;

final class FamilyMonitoringGuideContent
{
    /**
     * Static fall-prevention education page for the patient portal family monitoring UI.
     *
     * @return array{
     *     title: string,
     *     intro: string,
     *     disclaimer: string,
     *     feedback_partial: string,
     *     feedback_complete: string,
     *     intro_why: array{body: string, main_steps: list<string>},
     *     when_to_call_nurse: array{points: list<string>, fall_paragraph: string, principle: string},
     *     summary_checklist: list<array{step: string, label: string}>,
     *     blocks: list<array{
     *         key: string,
     *         heading: string,
     *         why_important: string,
     *         topics: list<array{title: string, points: list<string>}>,
     *         family_notes?: list<string>,
     *         checklist: list<array{id: string, label: string}>
     *     }>
     * }
     */
    public static function page(): array
    {
        return [
            'title' => 'Monitoring keluarga',
            'intro' => 'Materi ini untuk keluarga atau pendamping pasien. Bacalah langkah-langkah di bawah dan centang poin pemahaman setelah Anda memahaminya, sebagai panduan aman mendukung keselamatan pasien selama dirawat.',
            'disclaimer' => 'Materi ini bersifat edukasi umum dan pendukung. Kondisi tiap pasien berbeda (misalnya efek obat, anestesi, atau tingkat kekuatan tubuh). Kapan pasien boleh bangun atau berjalan, serta perlu tidaknya bantuan, tetap mengikuti instruksi tenaga kesehatan dan SOP Ruang Angsoka. Materi ini tidak menggantikan instruksi dokter, perawat, maupun keputusan klinis individual.',
            'feedback_partial' => 'Masih ada informasi yang perlu diperjelas. Silakan periksa kembali bagian yang belum dicentang dan tanyakan kepada perawat yang merawat Anda.',
            'feedback_complete' => 'Semua poin pemahaman checklist telah dicentang. Sampaikan pertanyaan kepada perawat bila masih ada yang belum jelas.',
            'intro_why' => [
                'body' => 'Setelah operasi atau saat dirawat, pasien lebih mudah jatuh. Efek obat bius dan obat pereda nyeri dapat menimbulkan pusing dan kantuk, tubuh terasa lemas, dan keseimbangan belum pulih. Jatuh di rumah sakit dapat menimbulkan cedera baru, membebani area operasi, dan memperpanjang masa perawatan. Sebagian besar kejadian jatuh dapat dicegah dengan langkah sederhana yang dilakukan bersama oleh pasien, keluarga, dan perawat.',
                'main_steps' => [
                    'Memasang pengaman tempat tidur (side rail)',
                    'Mengunci roda bed',
                    'Mendampingi dan mengawasi pasien',
                    'Menggunakan alas kaki yang tidak licin',
                    'Memastikan bel pemanggil perawat mudah dijangkau',
                    'Memastikan penerangan cukup',
                ],
            ],
            'blocks' => [
                [
                    'key' => 'side_rail',
                    'heading' => 'Memasang pengaman tempat tidur (side rail)',
                    'why_important' => 'Pasien yang masih mengantuk, bingung, atau gelisah setelah tindakan dapat bergerak tanpa sadar hingga terguling dari tempat tidur. Side rail berfungsi sebagai pembatas yang mencegah hal tersebut.',
                    'topics' => [
                        [
                            'title' => 'Fungsi side rail',
                            'points' => [
                                'Menjaga pasien tetap aman di atas bed, terutama saat efek obat bius atau obat lain masih ada, atau saat pasien tertidur.',
                            ],
                        ],
                        [
                            'title' => 'Pastikan terpasang dan terkunci',
                            'points' => [
                                'Side rail yang sudah dinaikkan perlu dipastikan benar-benar terkunci, bukan hanya terangkat.',
                            ],
                        ],
                        [
                            'title' => 'Jangan dilepas atau diturunkan sendiri',
                            'points' => [
                                'Side rail diturunkan hanya ketika ada perawat atau petugas yang membantu atau atas arahan tenaga kesehatan. Saat diturunkan untuk membantu pasien, pasien tetap harus didampingi.',
                            ],
                        ],
                        [
                            'title' => 'Bukan untuk dipanjat',
                            'points' => [
                                'Pasien dan keluarga tidak boleh memanjat atau melewati side rail, karena justru dapat menyebabkan jatuh dari posisi lebih tinggi.',
                            ],
                        ],
                    ],
                    'checklist' => [
                        ['id' => 'fm-side-rail-1', 'label' => 'Saya memahami fungsi side rail untuk keselamatan pasien.'],
                        ['id' => 'fm-side-rail-2', 'label' => 'Saya memastikan side rail terpasang dan terkunci.'],
                        ['id' => 'fm-side-rail-3', 'label' => 'Saya tidak akan menurunkan side rail tanpa arahan atau bantuan tenaga kesehatan.'],
                        ['id' => 'fm-side-rail-4', 'label' => 'Saya tidak akan memanjat atau melewati side rail.'],
                    ],
                ],
                [
                    'key' => 'bed_wheels',
                    'heading' => 'Mengunci roda bed',
                    'why_important' => 'Bed rumah sakit memiliki roda agar mudah dipindahkan. Bila roda tidak terkunci, bed dapat bergeser saat pasien naik, turun, atau bersandar, sehingga pasien kehilangan pijakan dan terjatuh.',
                    'topics' => [
                        [
                            'title' => 'Roda harus terkunci saat bed tidak sedang dipindahkan',
                            'points' => ['Terutama sebelum pasien naik atau turun dari bed.'],
                        ],
                        [
                            'title' => 'Periksa kunci roda secara berkala',
                            'points' => ['Pastikan kunci tetap terpasang, misalnya setelah bed dipindahkan atau dibersihkan.'],
                        ],
                        [
                            'title' => 'Jangan mendorong atau memindahkan bed sendiri',
                            'points' => ['Pemindahan bed dilakukan oleh petugas yang berwenang.'],
                        ],
                        [
                            'title' => 'Bila kunci roda tampak rusak atau tidak berfungsi',
                            'points' => ['Segera laporkan kepada perawat, jangan dibiarkan atau diperbaiki sendiri.'],
                        ],
                    ],
                    'checklist' => [
                        ['id' => 'fm-bed-wheels-1', 'label' => 'Saya mengetahui bahwa roda bed harus terkunci.'],
                        ['id' => 'fm-bed-wheels-2', 'label' => 'Saya memastikan roda terkunci sebelum pasien naik atau turun dari bed.'],
                        ['id' => 'fm-bed-wheels-3', 'label' => 'Saya akan melapor kepada perawat bila kunci roda tampak tidak berfungsi.'],
                        ['id' => 'fm-bed-wheels-4', 'label' => 'Saya tidak akan memindahkan bed sendiri.'],
                    ],
                ],
                [
                    'key' => 'supervision',
                    'heading' => 'Mendampingi dan mengawasi pasien',
                    'why_important' => 'Saat pasien bangun, berjalan, atau ke kamar mandi, risiko jatuh paling tinggi. Pusing saat berubah posisi, lemas, atau nyeri dapat muncul tiba-tiba. Pendamping dapat memberi topangan dan segera memanggil bantuan.',
                    'topics' => [
                        [
                            'title' => 'Saat pasien ingin bangun dari bed',
                            'points' => [
                                'Bantu secara bertahap: berbaring, duduk dulu beberapa saat, baru berdiri. Berubah posisi terlalu cepat dapat menyebabkan pusing.',
                            ],
                        ],
                        [
                            'title' => 'Saat pasien berjalan',
                            'points' => [
                                'Dampingi pasien di sisi, bukan hanya mengawasi dari jauh. Gunakan alat bantu (misalnya walker atau tongkat) bila disediakan.',
                            ],
                        ],
                        [
                            'title' => 'Saat pasien ke kamar mandi',
                            'points' => [
                                'Kamar mandi adalah area yang lantainya sering basah dan licin serta ruangnya sempit. Pasien sebaiknya tidak ke kamar mandi sendiri tanpa pendamping.',
                            ],
                        ],
                        [
                            'title' => 'Ikuti instruksi mobilisasi',
                            'points' => [
                                'Pasien hanya boleh bergerak sesuai izin tenaga kesehatan. Tanyakan kepada perawat kapan dan bagaimana pasien boleh bangun atau berjalan.',
                            ],
                        ],
                        [
                            'title' => 'Perhatikan tanda bahaya',
                            'points' => [
                                'Hentikan aktivitas dan panggil perawat bila pasien tampak pucat, pusing, lemas, berkeringat dingin, atau tidak stabil.',
                            ],
                        ],
                    ],
                    'family_notes' => [
                        'Jangan biarkan pasien bangun atau berjalan sendiri bila belum jelas diperbolehkan.',
                        'Jangan menahan pasien dengan tenaga berlebihan saat hendak jatuh; bila pasien mulai terjatuh, bantu menurunkannya perlahan dan segera panggil perawat.',
                    ],
                    'checklist' => [
                        ['id' => 'fm-supervision-1', 'label' => 'Saya mengetahui bahwa pasien perlu didampingi saat bangun, berjalan, atau ke kamar mandi.'],
                        ['id' => 'fm-supervision-2', 'label' => 'Saya menanyakan kepada perawat kapan dan bagaimana pasien boleh bergerak.'],
                        ['id' => 'fm-supervision-3', 'label' => 'Saya membantu pasien berubah posisi secara bertahap (berbaring → duduk → berdiri).'],
                        ['id' => 'fm-supervision-4', 'label' => 'Saya akan memanggil perawat bila pasien pusing, lemas, atau tidak stabil.'],
                        ['id' => 'fm-supervision-5', 'label' => 'Saya tidak akan membiarkan pasien pergi ke kamar mandi sendiri tanpa pendamping.'],
                    ],
                ],
                [
                    'key' => 'footwear_floor',
                    'heading' => 'Alas kaki tidak licin dan lantai aman',
                    'why_important' => 'Lantai rumah sakit bisa menjadi licin karena bekas air, tumpahan, atau baru dipel. Kaki yang tidak beralas atau alas kaki yang licin mudah tergelincir, apalagi saat pasien masih lemas.',
                    'topics' => [
                        [
                            'title' => 'Gunakan sandal atau alas kaki yang tidak licin',
                            'points' => [
                                'Pilih yang pas di kaki, bersol tidak licin, dan tidak mudah lepas. Hindari alas kaki yang terlalu longgar, terlalu besar, atau bersol halus.',
                            ],
                        ],
                        [
                            'title' => 'Pakaikan saat pasien turun dari bed',
                            'points' => ['Pasang alas kaki saat pasien masih duduk di tepi bed, sebelum berdiri.'],
                        ],
                        [
                            'title' => 'Bila pasien tidak memakai alas kaki',
                            'points' => ['Pastikan lantai tidak basah atau licin sebelum pasien menapak.'],
                        ],
                        [
                            'title' => 'Bersihkan atau laporkan lantai basah',
                            'points' => ['Bila ada tumpahan atau lantai basah, segera laporkan kepada petugas agar dibersihkan. Jangan dibiarkan.'],
                        ],
                        [
                            'title' => 'Rapikan jalur jalan',
                            'points' => ['Singkirkan barang yang dapat tersandung, seperti tas, kabel, atau selang yang tidak diperlukan.'],
                        ],
                    ],
                    'checklist' => [
                        ['id' => 'fm-footwear-1', 'label' => 'Saya menyiapkan sandal atau alas kaki yang tidak licin dan pas di kaki.'],
                        ['id' => 'fm-footwear-2', 'label' => 'Saya memakaikan alas kaki saat pasien duduk di tepi bed, sebelum berdiri.'],
                        ['id' => 'fm-footwear-3', 'label' => 'Jika pasien tidak beralas kaki, saya memastikan lantai tidak basah atau licin.'],
                        ['id' => 'fm-footwear-4', 'label' => 'Saya melaporkan lantai basah atau licin kepada petugas.'],
                        ['id' => 'fm-footwear-5', 'label' => 'Saya memastikan jalur jalan pasien bebas dari barang yang dapat membuat tersandung.'],
                    ],
                ],
                [
                    'key' => 'call_bell',
                    'heading' => 'Bel pemanggil perawat mudah dijangkau',
                    'why_important' => 'Pasien yang merasa butuh bantuan tetapi tidak dapat menjangkau bel cenderung mencoba bangun sendiri, dan hal ini sering menjadi penyebab jatuh. Bel yang mudah dijangkau memudahkan pasien meminta bantuan dengan aman.',
                    'topics' => [
                        [
                            'title' => 'Letakkan bel di dalam jangkauan tangan pasien',
                            'points' => ['Sebaiknya di sisi tubuh yang paling mudah digerakkan.'],
                        ],
                        [
                            'title' => 'Pasien dan keluarga perlu tahu cara memakainya',
                            'points' => ['Minta perawat menunjukkan cara menekan bel, dan pastikan pasien bisa melakukannya.'],
                        ],
                        [
                            'title' => 'Gunakan bel saat butuh bantuan',
                            'points' => [
                                'Misalnya saat ingin bangun, ke kamar mandi, merasa pusing, nyeri, atau butuh sesuatu yang tidak terjangkau. Meminta bantuan bukan merepotkan, tetapi bagian dari keselamatan.',
                            ],
                        ],
                        [
                            'title' => 'Periksa posisi bel secara berkala',
                            'points' => [
                                'Terutama setelah pasien berubah posisi atau setelah bed dirapikan, karena bel dapat bergeser atau jatuh ke bawah.',
                            ],
                        ],
                        [
                            'title' => 'Bila bel tidak berfungsi',
                            'points' => ['Segera sampaikan kepada perawat.'],
                        ],
                    ],
                    'checklist' => [
                        ['id' => 'fm-call-bell-1', 'label' => 'Saya mengetahui letak bel pemanggil perawat.'],
                        ['id' => 'fm-call-bell-2', 'label' => 'Saya memastikan bel berada dalam jangkauan pasien.'],
                        ['id' => 'fm-call-bell-3', 'label' => 'Saya tahu cara menggunakan bel.'],
                        ['id' => 'fm-call-bell-4', 'label' => 'Saya akan menekan bel bila membutuhkan bantuan, bukan bangun sendiri.'],
                        ['id' => 'fm-call-bell-5', 'label' => 'Saya akan melapor bila bel tidak berfungsi.'],
                    ],
                ],
                [
                    'key' => 'lighting',
                    'heading' => 'Penerangan cukup',
                    'why_important' => 'Ruangan yang gelap atau remang-remang membuat pasien sulit melihat lantai, tepi bed, atau hambatan di jalan, terutama pada malam hari atau saat ke kamar mandi. Penglihatan pasien pun bisa belum optimal akibat efek obat.',
                    'topics' => [
                        [
                            'title' => 'Pastikan ruangan dan jalur menuju kamar mandi cukup terang',
                            'points' => ['Terutama saat pasien akan bangun atau berjalan.'],
                        ],
                        [
                            'title' => 'Perhatikan saat malam hari',
                            'points' => [
                                'Pasien yang terbangun malam hari untuk ke kamar mandi berisiko lebih tinggi. Pastikan ada pencahayaan yang cukup tanpa mengganggu istirahat, sesuai ketentuan ruangan.',
                            ],
                        ],
                        [
                            'title' => 'Pastikan lampu mudah dinyalakan',
                            'points' => ['Pasien atau pendamping dapat menjangkau saklar atau tombol lampu dengan mudah.'],
                        ],
                        [
                            'title' => 'Laporkan lampu yang mati atau redup',
                            'points' => ['Sampaikan kepada petugas agar segera diperbaiki.'],
                        ],
                    ],
                    'checklist' => [
                        ['id' => 'fm-lighting-1', 'label' => 'Saya memastikan ruangan dan jalur ke kamar mandi cukup terang.'],
                        ['id' => 'fm-lighting-2', 'label' => 'Saya memastikan lampu dapat dinyalakan dengan mudah saat dibutuhkan.'],
                        ['id' => 'fm-lighting-3', 'label' => 'Saya melaporkan lampu yang mati atau redup kepada petugas.'],
                        ['id' => 'fm-lighting-4', 'label' => 'Saya memastikan pencahayaan cukup sebelum pasien bangun atau berjalan, terutama malam hari.'],
                    ],
                ],
            ],
            'when_to_call_nurse' => [
                'points' => [
                    'Pasien terjatuh, hampir jatuh, atau merasa akan jatuh',
                    'Pasien pusing, lemas, pucat, atau tidak stabil saat bergerak',
                    'Side rail, roda bed, bel, atau lampu tampak rusak atau tidak berfungsi',
                    'Lantai basah atau licin dan belum dibersihkan',
                    'Pasien ingin bangun, berjalan, atau ke kamar mandi tetapi belum jelas apakah diperbolehkan atau butuh bantuan',
                    'Keluarga ragu apakah suatu tindakan aman dilakukan',
                ],
                'fall_paragraph' => 'Bila pasien terjatuh: jangan langsung mengangkat atau menggerakkan pasien. Panggil perawat segera agar kondisi pasien dinilai terlebih dahulu, meskipun pasien mengatakan tidak apa-apa.',
                'principle' => 'Jika ragu, jangan mengambil keputusan sendiri. Lebih baik bertanya dan dipastikan aman.',
            ],
            'summary_checklist' => [
                ['step' => '1', 'label' => 'Side rail terpasang dan terkunci'],
                ['step' => '2', 'label' => 'Roda bed terkunci'],
                ['step' => '3', 'label' => 'Pasien didampingi dan diawasi saat bangun, berjalan, atau ke kamar mandi'],
                ['step' => '4', 'label' => 'Alas kaki tidak licin dipakai, atau lantai dipastikan tidak basah atau licin'],
                ['step' => '5', 'label' => 'Bel pemanggil perawat mudah dijangkau'],
                ['step' => '6', 'label' => 'Penerangan cukup'],
            ],
        ];
    }

    /**
     * @return list<string>
     */
    public static function allChecklistItemIds(): array
    {
        $ids = [];

        foreach (self::page()['blocks'] as $block) {
            foreach ($block['checklist'] as $item) {
                $ids[] = $item['id'];
            }
        }

        return $ids;
    }

    /**
     * @return array<string, list<string>>
     */
    public static function checklistIdsByBlockKey(): array
    {
        $map = [];

        foreach (self::page()['blocks'] as $block) {
            $map[$block['key']] = array_column($block['checklist'], 'id');
        }

        return $map;
    }
}
