<?php

namespace App\Support\Surgicare\Patient;

final class UnderstandingCheckContent
{
    /**
     * Determines which evaluation quiz to show. Stub: always pre-operative until guide completion rules are wired.
     */
    public static function resolveEvaluationPhase(string $slug): UnderstandingCheckPhase
    {
        // TODO: use $slug + GuideProgressRepository completion (e.g. post_op_complete → PostOperative).
        unset($slug);

        return UnderstandingCheckPhase::PreOperative;
    }

    public static function phaseLabel(UnderstandingCheckPhase $phase): string
    {
        return match ($phase) {
            UnderstandingCheckPhase::PreOperative => 'Evaluasi pemahaman — Sebelum operasi',
            UnderstandingCheckPhase::PostOperative => 'Evaluasi pemahaman — Setelah operasi',
        };
    }

    public static function disclaimer(): string
    {
        return 'Cek Pemahaman membantu Anda mengingat materi edukasi. Hasil ini bukan penilaian lulus/gagal dan tidak menggantikan instruksi dokter, perawat, atau keputusan klinis individual.';
    }

    public static function intro(): string
    {
        return 'Sudah paham? Yuk, cek sebentar. Jawab beberapa pertanyaan sederhana untuk mengetahui informasi yang sudah Anda pahami dan bagian yang mungkin masih perlu dijelaskan kembali.';
    }

    public static function metaLabelForPhase(UnderstandingCheckPhase $phase): string
    {
        $count = count(self::questionsForPhase($phase));

        return $count.' pertanyaan • ±'.max(1, (int) ceil($count * 0.5)).' menit';
    }

    public static function primaryReviewRoute(UnderstandingCheckPhase $phase): string
    {
        return match ($phase) {
            UnderstandingCheckPhase::PreOperative => 'apps.surgicare.patient.pre-operative',
            UnderstandingCheckPhase::PostOperative => 'apps.surgicare.patient.post-operative',
        };
    }

    /**
     * @return list<array{label: string, complete: bool}>
     */
    public static function studiedMaterialsForPhase(UnderstandingCheckPhase $phase, array $progress): array
    {
        return match ($phase) {
            UnderstandingCheckPhase::PreOperative => [
                [
                    'label' => 'Sebelum Operasi',
                    'complete' => $progress['pre_op_completed_at'] !== null,
                ],
            ],
            UnderstandingCheckPhase::PostOperative => [
                [
                    'label' => 'Setelah Operasi',
                    'complete' => $progress['post_op_completed_at'] !== null,
                ],
            ],
        };
    }

    /**
     * @return list<array{
     *     id: string,
     *     prompt: string,
     *     options: list<string>,
     *     correct: string,
     *     feedback_correct: string,
     *     feedback_incorrect: string,
     *     review_route: string
     * }>
     */
    public static function questionsForPhase(UnderstandingCheckPhase $phase): array
    {
        return match ($phase) {
            UnderstandingCheckPhase::PreOperative => self::preOperativeQuestions(),
            UnderstandingCheckPhase::PostOperative => self::postOperativeQuestions(),
        };
    }

    /**
     * @return list<string>
     */
    public static function questionIdsForPhase(UnderstandingCheckPhase $phase): array
    {
        return array_column(self::questionsForPhase($phase), 'id');
    }

    /**
     * All questions across phases (monitoring / legacy).
     *
     * @return list<array{
     *     id: string,
     *     prompt: string,
     *     options: list<string>,
     *     correct: string,
     *     feedback_correct: string,
     *     feedback_incorrect: string,
     *     review_route: string
     * }>
     */
    public static function questions(): array
    {
        return array_merge(
            self::preOperativeQuestions(),
            self::postOperativeQuestions(),
        );
    }

    /**
     * @return array{good: string, needs_review: string, closing: string, ask_nurse: string}
     */
    public static function finalMessages(): array
    {
        return [
            'good' => 'PEMAHAMAN BAIK',
            'needs_review' => 'MASIH ADA INFORMASI YANG PERLU DIPERJELAS',
            'closing' => self::finalClosingForPhase(UnderstandingCheckPhase::PreOperative),
            'ask_nurse' => self::finalAskNurseReminder(),
        ];
    }

    public static function finalClosingForPhase(UnderstandingCheckPhase $phase): string
    {
        return match ($phase) {
            UnderstandingCheckPhase::PreOperative => 'Quiz Pre-OP selesai. Jika ada yang belum jelas, pelajari kembali materi atau langsung tanyakan ke perawat Anda.',
            UnderstandingCheckPhase::PostOperative => 'Quiz Post-OP selesai. Jika ada yang belum jelas, pelajari kembali materi atau langsung tanyakan ke perawat Anda.',
        };
    }

    public static function finalAskNurseReminder(): string
    {
        return 'Lebih baik bertanya daripada sesat dijalan.';
    }

    /**
     * @return list<array{
     *     id: string,
     *     prompt: string,
     *     options: list<string>,
     *     correct: string,
     *     feedback_correct: string,
     *     feedback_incorrect: string,
     *     review_route: string
     * }>
     */
    private static function preOperativeQuestions(): array
    {
        $review = 'apps.surgicare.patient.pre-operative';

        return [
            [
                'id' => 'pre_a1',
                'prompt' => 'Jika Anda belum sepenuhnya memahami tindakan operasi yang akan dijalani, apa yang sebaiknya dilakukan?',
                'options' => [
                    'Menebak-nebak sendiri berdasarkan pengalaman orang lain',
                    'Membiarkannya saja karena dokter pasti tahu yang terbaik',
                    'Meminta penjelasan kembali kepada dokter/perawat',
                    'Mencari jawaban dari internet dan menganggapnya pasti sama',
                ],
                'correct' => 'Meminta penjelasan kembali kepada dokter/perawat',
                'feedback_correct' => 'Benar! Setiap pasien dan tindakan bisa berbeda; penjelasan langsung dari tenaga kesehatan memastikan informasi sesuai kondisi Anda.',
                'feedback_incorrect' => 'Mari pahami kembali. Setiap pasien dan tindakan bisa berbeda; penjelasan langsung dari tenaga kesehatan memastikan informasi sesuai kondisi Anda.',
                'review_route' => $review,
            ],
            [
                'id' => 'pre_a2',
                'prompt' => 'Manakah informasi yang WAJIB disampaikan kepada tenaga kesehatan sebelum operasi?',
                'options' => [
                    'Hanya penyakit yang sedang diobati saat ini',
                    'Alergi, obat yang dikonsumsi, riwayat penyakit, dan riwayat operasi sebelumnya',
                    'Cukup nama dan tanggal lahir saja',
                    'Tidak perlu disampaikan kecuali ditanya langsung',
                ],
                'correct' => 'Alergi, obat yang dikonsumsi, riwayat penyakit, dan riwayat operasi sebelumnya',
                'feedback_correct' => 'Benar! Informasi lengkap membantu tim medis merencanakan tindakan dan anestesi dengan lebih aman.',
                'feedback_incorrect' => 'Mari pahami kembali. Informasi lengkap membantu tim medis merencanakan tindakan dan anestesi dengan lebih aman.',
                'review_route' => $review,
            ],
            [
                'id' => 'pre_a3',
                'prompt' => 'Siapa yang menentukan durasi puasa sebelum operasi?',
                'options' => [
                    'Pasien menentukan sendiri sesuai kebiasaan',
                    'Keluarga berdasarkan pengalaman operasi sebelumnya',
                    'Tenaga kesehatan sesuai kondisi dan jenis tindakan',
                    'Ditentukan sama untuk semua jenis operasi',
                ],
                'correct' => 'Tenaga kesehatan sesuai kondisi dan jenis tindakan',
                'feedback_correct' => 'Benar! Durasi puasa berbeda tergantung jenis anestesi dan kondisi pasien, sehingga harus mengikuti instruksi tenaga kesehatan.',
                'feedback_incorrect' => 'Mari pahami kembali. Durasi puasa berbeda tergantung jenis anestesi dan kondisi pasien, sehingga harus mengikuti instruksi tenaga kesehatan.',
                'review_route' => $review,
            ],
            [
                'id' => 'pre_a4',
                'prompt' => 'Apa yang sebaiknya dilakukan terhadap obat rutin sebelum operasi?',
                'options' => [
                    'Menghentikan semua obat secara mandiri agar aman',
                    'Tetap minum semua obat seperti biasa tanpa bertanya',
                    'Mengikuti instruksi tenaga kesehatan mengenai obat mana yang dilanjutkan/dihentikan',
                    'Menambah dosis agar kondisi lebih stabil',
                ],
                'correct' => 'Mengikuti instruksi tenaga kesehatan mengenai obat mana yang dilanjutkan/dihentikan',
                'feedback_correct' => 'Benar! Sebagian obat perlu dihentikan sementara, sebagian lain justru harus tetap diminum — keputusan ini bersifat individual dan medis.',
                'feedback_incorrect' => 'Mari pahami kembali. Sebagian obat perlu dihentikan sementara, sebagian lain justru harus tetap diminum — keputusan ini bersifat individual dan medis.',
                'review_route' => $review,
            ],
            [
                'id' => 'pre_a5',
                'prompt' => 'Apa yang sebaiknya dilakukan jika pasien merasa cemas menjelang operasi?',
                'options' => [
                    'Memendam perasaan agar terlihat tenang',
                    'Menyampaikan kekhawatiran kepada perawat/keluarga',
                    'Membatalkan operasi karena takut',
                    'Mengabaikan perasaan tersebut sepenuhnya',
                ],
                'correct' => 'Menyampaikan kekhawatiran kepada perawat/keluarga',
                'feedback_correct' => 'Benar! Rasa cemas adalah hal wajar; menyampaikannya membuka kesempatan mendapat dukungan dan penjelasan tambahan.',
                'feedback_incorrect' => 'Mari pahami kembali. Rasa cemas adalah hal wajar; menyampaikannya membuka kesempatan mendapat dukungan dan penjelasan tambahan.',
                'review_route' => $review,
            ],
            [
                'id' => 'pre_a6',
                'prompt' => 'Jika checklist kesiapan sebelum operasi belum terisi penuh (misalnya 8 dari 12), apa artinya?',
                'options' => [
                    'Pasien dinyatakan belum siap dan operasi harus ditunda',
                    'Pasien dinyatakan gagal memahami materi',
                    'Masih ada informasi yang perlu diperjelas kembali',
                    'Checklist tidak berpengaruh apa pun',
                ],
                'correct' => 'Masih ada informasi yang perlu diperjelas kembali',
                'feedback_correct' => 'Benar! Checklist bukan alat penilaian lulus/gagal, melainkan pengingat bagian mana yang masih perlu didiskusikan dengan perawat.',
                'feedback_incorrect' => 'Mari pahami kembali. Checklist bukan alat penilaian lulus/gagal, melainkan pengingat bagian mana yang masih perlu didiskusikan dengan perawat.',
                'review_route' => $review,
            ],
        ];
    }

    /**
     * @return list<array{
     *     id: string,
     *     prompt: string,
     *     options: list<string>,
     *     correct: string,
     *     feedback_correct: string,
     *     feedback_incorrect: string,
     *     review_route: string
     * }>
     */
    private static function postOperativeQuestions(): array
    {
        $review = 'apps.surgicare.patient.post-operative';

        return [
            [
                'id' => 'post_b1',
                'prompt' => 'Bagaimana proses pemulihan setelah operasi umumnya berlangsung?',
                'options' => [
                    'Instan, pasien langsung pulih sepenuhnya',
                    'Bertahap dan dipantau sesuai kondisi masing-masing pasien',
                    'Sama persis untuk semua pasien tanpa pengecualian',
                    'Tidak memerlukan pemantauan apa pun',
                ],
                'correct' => 'Bertahap dan dipantau sesuai kondisi masing-masing pasien',
                'feedback_correct' => 'Benar! Pemulihan bersifat individual; aktivitas ditingkatkan bertahap sesuai instruksi tenaga kesehatan.',
                'feedback_incorrect' => 'Mari pahami kembali. Pemulihan bersifat individual; aktivitas ditingkatkan bertahap sesuai instruksi tenaga kesehatan.',
                'review_route' => $review,
            ],
            [
                'id' => 'post_b2',
                'prompt' => 'Apa yang sebaiknya dilakukan jika pasien merasa nyeri setelah operasi?',
                'options' => [
                    'Menahannya karena dianggap wajar',
                    'Mengobati sendiri dengan obat pereda nyeri dari rumah',
                    'Menyampaikan kepada perawat agar dapat dinilai dan ditangani sesuai kondisi',
                    'Menunggu sampai nyeri hilang dengan sendirinya',
                ],
                'correct' => 'Menyampaikan kepada perawat agar dapat dinilai dan ditangani sesuai kondisi',
                'feedback_correct' => 'Benar! Melaporkan nyeri membantu perawat menilai kondisi dan memberikan penanganan yang sesuai.',
                'feedback_incorrect' => 'Mari pahami kembali. Melaporkan nyeri membantu perawat menilai kondisi dan memberikan penanganan yang sesuai; menahan nyeri tanpa lapor dapat memperlambat pemulihan.',
                'review_route' => $review,
            ],
            [
                'id' => 'post_b3',
                'prompt' => 'Apa yang harus dilakukan jika balutan luka terlihat basah atau ada perubahan pada luka?',
                'options' => [
                    'Membuka balutan sendiri untuk memeriksa',
                    'Mengganti balutan sendiri dengan yang baru',
                    'Segera melaporkan kepada perawat tanpa membuka balutan sendiri',
                    'Membiarkannya karena dianggap normal',
                ],
                'correct' => 'Segera melaporkan kepada perawat tanpa membuka balutan sendiri',
                'feedback_correct' => 'Benar! Membuka/mengganti balutan sendiri berisiko menimbulkan infeksi; perubahan pada luka perlu dinilai oleh tenaga kesehatan.',
                'feedback_incorrect' => 'Mari pahami kembali. Membuka/mengganti balutan sendiri berisiko menimbulkan infeksi; perubahan pada luka perlu dinilai oleh tenaga kesehatan.',
                'review_route' => $review,
            ],
            [
                'id' => 'post_b4',
                'prompt' => 'Sebelum mencoba duduk, berdiri, atau berjalan setelah operasi, apa yang sebaiknya dilakukan pasien/keluarga?',
                'options' => [
                    'Langsung mencoba bergerak sendiri tanpa bertanya',
                    'Menunggu instruksi dan bantuan dari perawat sesuai kondisi pasien',
                    'Memaksakan diri agar cepat pulih',
                    'Menunggu keluarga memutuskan sendiri kapan waktunya',
                ],
                'correct' => 'Menunggu instruksi dan bantuan dari perawat sesuai kondisi pasien',
                'feedback_correct' => 'Benar! Mobilisasi yang terlalu cepat atau tanpa arahan berisiko menyebabkan pusing, jatuh, atau membebani area operasi.',
                'feedback_incorrect' => 'Mari pahami kembali. Mobilisasi yang terlalu cepat atau tanpa arahan berisiko menyebabkan pusing, jatuh, atau membebani area operasi.',
                'review_route' => $review,
            ],
            [
                'id' => 'post_b5',
                'prompt' => 'Bagaimana aturan makan dan minum setelah operasi?',
                'options' => [
                    'Boleh makan/minum apa saja segera setelah sadar',
                    'Mengikuti instruksi tenaga kesehatan mengenai waktu dan jenis makanan',
                    'Ditentukan sendiri oleh pasien berdasarkan rasa lapar',
                    'Tidak ada aturan khusus',
                ],
                'correct' => 'Mengikuti instruksi tenaga kesehatan mengenai waktu dan jenis makanan',
                'feedback_correct' => 'Benar! Sistem pencernaan memerlukan waktu pulih; makan/minum sebelum diizinkan berisiko menimbulkan mual atau komplikasi.',
                'feedback_incorrect' => 'Mari pahami kembali. Sistem pencernaan memerlukan waktu pulih; makan/minum sebelum diizinkan berisiko menimbulkan mual atau komplikasi.',
                'review_route' => $review,
            ],
            [
                'id' => 'post_b6',
                'prompt' => 'Apakah pasien boleh menghentikan obat sendiri karena merasa sudah membaik?',
                'options' => [
                    'Ya, boleh jika merasa lebih nyaman',
                    'Ya, asal memberi tahu keluarga terlebih dahulu',
                    'Tidak, tetap ikuti instruksi dan sampaikan keluhan kepada tenaga kesehatan',
                    'Boleh, karena obat hanya bersifat opsional',
                ],
                'correct' => 'Tidak, tetap ikuti instruksi dan sampaikan keluhan kepada tenaga kesehatan',
                'feedback_correct' => 'Benar! Menghentikan/mengubah obat sendiri dapat mengurangi efektivitas pengobatan atau menimbulkan efek yang tidak diinginkan.',
                'feedback_incorrect' => 'Mari pahami kembali. Menghentikan/mengubah obat sendiri dapat mengurangi efektivitas pengobatan atau menimbulkan efek yang tidak diinginkan.',
                'review_route' => $review,
            ],
            [
                'id' => 'post_b7',
                'prompt' => 'Jika pasien tiba-tiba mengalami sesak napas atau perdarahan, apa yang harus dilakukan?',
                'options' => [
                    'Menunggu dan mengamati dulu apakah membaik sendiri',
                    'Mencari informasi penanganan dari internet',
                    'Segera melaporkan/memanggil perawat tanpa menunda',
                    'Menghubungi keluarga terlebih dahulu sebelum melapor ke perawat',
                ],
                'correct' => 'Segera melaporkan/memanggil perawat tanpa menunda',
                'feedback_correct' => 'Benar! Kondisi seperti ini dapat menjadi tanda komplikasi serius yang memerlukan penanganan cepat dari tenaga kesehatan.',
                'feedback_incorrect' => 'Mari pahami kembali. Kondisi seperti ini dapat menjadi tanda komplikasi serius yang memerlukan penanganan cepat dari tenaga kesehatan.',
                'review_route' => $review,
            ],
        ];
    }
}
