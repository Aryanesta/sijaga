<?php

namespace App\Support\Surgicare\Patient;

final class PatientDashboardContent
{
    /**
     * @return array{
     *     title: string,
     *     tagline: string,
     *     subtitle: string,
     *     intro: string,
     *     important_notice: string,
     *     menu_cards: list<array{
     *         key: string,
     *         step: int,
     *         title: string,
     *         description: string,
     *         route: string,
     *         summary_key: string,
     *         locked_until_summary_key: string|null
     *     }>,
     *     understanding_check_cta: array{
     *         key: string,
     *         step: int,
     *         title: string,
     *         description: string,
     *         route: string,
     *         summary_key: string,
     *         locked_until_summary_key: string|null
     *     }
     * }
     */
    public static function page(): array
    {
        return [
            'title' => 'Surgicare',
            'tagline' => 'Lebih siap, lebih paham, lebih aman.',
            'subtitle' => 'Edukasi persiapan dan pemulihan operasi untuk pasien',
            'intro' => 'Selamat datang di Surgicare. Surgicare membantu pasien dan keluarga memahami hal-hal yang perlu diketahui sebelum operasi, setelah operasi, serta peran keluarga dalam mendukung proses perawatan. Gunakan informasi ini sebagai pendamping edukasi yang diberikan oleh tenaga kesehatan.',
            'important_notice' => 'Informasi dalam Surgicare merupakan media pendukung edukasi. Informasi ini tidak menggantikan instruksi dokter, perawat, SOP rumah sakit, informed consent, maupun keputusan klinis individual.',
            'menu_cards' => [
                [
                    'key' => 'pre_op',
                    'step' => 1,
                    'title' => 'Sebelum Operasi',
                    'description' => 'Apa yang perlu saya pahami dan persiapkan sebelum operasi?',
                    'route' => 'apps.surgicare.patient.pre-operative',
                    'summary_key' => 'pre_op_complete',
                    'locked_until_summary_key' => null,
                ],
                [
                    'key' => 'post_op',
                    'step' => 2,
                    'title' => 'Setelah Operasi',
                    'description' => 'Apa yang perlu saya ketahui selama proses pemulihan?',
                    'route' => 'apps.surgicare.patient.post-operative',
                    'summary_key' => 'post_op_complete',
                    'locked_until_summary_key' => 'pre_op_quiz_complete',
                ],
                [
                    'key' => 'family',
                    'step' => 3,
                    'title' => 'Untuk Keluarga',
                    'description' => 'Bagaimana keluarga dapat membantu pasien?',
                    'route' => 'apps.surgicare.patient.family-support',
                    'summary_key' => 'family_complete',
                    'locked_until_summary_key' => null,
                ],
            ],
            'understanding_check_cta' => [
                'key' => 'understanding-check',
                'step' => 4,
                'title' => 'Cek Pemahaman',
                'description' => 'Sudah memahami informasinya? Yuk, cek pemahaman Anda.',
                'route' => 'apps.surgicare.patient.understanding-check.pre-operative',
                'summary_key' => 'understanding_check_complete',
                'locked_until_summary_key' => 'pre_op_complete',
            ],
        ];
    }

    /**
     * @return list<array{
     *     key: string,
     *     step: int,
     *     title: string,
     *     description: string,
     *     route: string,
     *     summary_key: string,
     *     locked_until_summary_key: string|null
     * }>
     */
    public static function featureCards(): array
    {
        $page = self::page();

        return [...$page['menu_cards'], $page['understanding_check_cta']];
    }

    /**
     * @param  array{
     *     pre_op_complete: bool,
     *     post_op_complete: bool,
     *     family_complete: bool,
     *     pre_op_quiz_complete: bool,
     *     post_op_quiz_complete: bool,
     *     understanding_check_complete: bool,
     *     understanding_check_good: bool
     * }  $summary
     * @return array{title: string, description: string, route: string, complete: bool}
     */
    public static function nextStepRecommendation(array $summary): array
    {
        $page = self::page();

        if (! $summary['pre_op_complete']) {
            $card = $page['menu_cards'][0];

            return [
                'title' => 'Langkah berikutnya: '.$card['title'],
                'description' => 'Mulai dengan membaca materi edukasi dan centang checklist pemahaman sebelum operasi.',
                'route' => $card['route'],
                'complete' => false,
            ];
        }

        if (! $summary['pre_op_quiz_complete']) {
            $card = $page['understanding_check_cta'];

            return [
                'title' => 'Langkah berikutnya: '.$card['title'],
                'description' => 'Uji pemahaman Anda atas materi sebelum operasi dengan beberapa pertanyaan singkat.',
                'route' => 'apps.surgicare.patient.understanding-check.pre-operative',
                'complete' => false,
            ];
        }

        if (! $summary['post_op_complete']) {
            $card = $page['menu_cards'][1];

            return [
                'title' => 'Langkah berikutnya: '.$card['title'],
                'description' => 'Pelajari panduan pemulihan pasca operasi dan centang checklist pemahaman.',
                'route' => $card['route'],
                'complete' => false,
            ];
        }

        if (! $summary['post_op_quiz_complete']) {
            $card = $page['understanding_check_cta'];

            return [
                'title' => 'Langkah berikutnya: '.$card['title'],
                'description' => 'Uji pemahaman Anda atas materi setelah operasi dengan beberapa pertanyaan singkat.',
                'route' => 'apps.surgicare.patient.understanding-check.post-operative',
                'complete' => false,
            ];
        }

        return [
            'title' => 'Anda sudah menyelesaikan alur utama',
            'description' => 'Anda dapat membuka kembali materi edukasi atau Cek Pemahaman kapan saja jika perlu mengulang.',
            'route' => $page['menu_cards'][0]['route'],
            'complete' => true,
        ];
    }

    /**
     * @param  array<string, bool>  $summary
     */
    public static function isCardLocked(array $card, array $summary): bool
    {
        $requiredKey = $card['locked_until_summary_key'] ?? null;

        if ($requiredKey === null) {
            return false;
        }

        return empty($summary[$requiredKey]);
    }
}
