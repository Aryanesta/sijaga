<?php

namespace App\Support\Surgicare\Patient;

use App\Enums\Surgicare\GuideType;
use App\Models\GuideContent;

final class PatientPortalMetaRepository
{
    /**
     * @return array<string, mixed>
     */
    public function section(string $sectionKey): array
    {
        $row = GuideContent::query()
            ->where('guide_type', GuideType::PortalMeta)
            ->where('section_key', $sectionKey)
            ->where('is_published', true)
            ->firstOrFail();

        return array_merge(
            ['title' => $row->title],
            $row->content ?? [],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function dashboardPage(): array
    {
        return $this->normalizeDashboardPage($this->section('dashboard'));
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
    public function featureCards(): array
    {
        $page = $this->dashboardPage();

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
    public function nextStepRecommendation(array $summary): array
    {
        return PatientDashboardContent::nextStepRecommendation($summary);
    }

    /**
     * @param  array<string, bool>  $summary
     */
    public function isCardLocked(array $card, array $summary): bool
    {
        $requiredKey = $card['locked_until_summary_key'] ?? null;

        if ($requiredKey === null) {
            return false;
        }

        return empty($summary[$requiredKey]);
    }

    /**
     * @param  array<string, bool>  $summary
     */
    public function isRouteAccessible(string $routeName, array $summary): bool
    {
        $card = $this->cardForRoute($routeName);

        if ($card === null) {
            return true;
        }

        return ! $this->isCardLocked($card, $summary);
    }

    public function lockMessageForRoute(string $routeName): string
    {
        $card = $this->cardForRoute($routeName);

        if ($card === null) {
            return 'Halaman ini belum dapat diakses. Selesaikan langkah sebelumnya terlebih dahulu.';
        }

        return match ($card['key'] ?? '') {
            'post_op', 'setelah', 'understanding-check-post' => 'Selesaikan Cek Pemahaman tahap sebelum operasi terlebih dahulu.',
            'understanding-check' => 'Selesaikan checklist Sebelum Operasi terlebih dahulu.',
            default => 'Selesaikan langkah sebelumnya terlebih dahulu.',
        };
    }

    /**
     * @param  array<string, bool>  $summary
     */
    public function understandingCheckNavRouteName(array $summary): string
    {
        if (! $summary['pre_op_quiz_complete']) {
            return 'apps.surgicare.patient.understanding-check.pre-operative';
        }

        if (! $summary['post_op_quiz_complete']) {
            return 'apps.surgicare.patient.understanding-check.post-operative';
        }

        return 'apps.surgicare.patient.understanding-check.pre-operative';
    }

    /**
     * @param  array<string, bool>  $summary
     * @return list<array{
     *     key: string,
     *     label: string,
     *     short: string,
     *     route: string,
     *     locked: bool,
     *     lock_message: string
     * }>
     */
    public function navigationItems(array $summary): array
    {
        $navDefinitions = [
            [
                'key' => 'dashboard',
                'label' => 'Beranda',
                'short' => 'Beranda',
                'route' => 'apps.surgicare.patient.index',
            ],
            [
                'key' => 'pre_op',
                'label' => 'Sebelum',
                'short' => 'Sebelum',
                'route' => 'apps.surgicare.patient.pre-operative',
            ],
            [
                'key' => 'post_op',
                'label' => 'Setelah',
                'short' => 'Setelah',
                'route' => 'apps.surgicare.patient.post-operative',
            ],
            [
                'key' => 'understanding-check',
                'label' => 'Cek Pemahaman',
                'short' => 'Cek',
                'route' => $this->understandingCheckNavRouteName($summary),
            ],
        ];

        $items = [];

        foreach ($navDefinitions as $definition) {
            $routeName = $definition['route'];
            $locked = ! $this->isRouteAccessible($routeName, $summary);

            $items[] = [
                ...$definition,
                'locked' => $locked,
                'lock_message' => $locked ? $this->lockMessageForRoute($routeName) : '',
            ];
        }

        return $items;
    }

    /**
     * @param  array<string, bool>  $summary
     */
    public function redirectRouteForDeniedAccess(string $routeName, array $summary): string
    {
        $card = $this->cardForRoute($routeName);
        $requiredKey = $card['locked_until_summary_key'] ?? null;

        if ($requiredKey === 'pre_op_complete') {
            return 'apps.surgicare.patient.pre-operative';
        }

        if ($requiredKey === 'pre_op_quiz_complete') {
            return 'apps.surgicare.patient.understanding-check.pre-operative';
        }

        return 'apps.surgicare.patient.index';
    }

    /**
     * @return array<string, mixed>|null
     */
    public function cardForRoute(string $routeName): ?array
    {
        if ($routeName === 'apps.surgicare.patient.understanding-check.post-operative') {
            return [
                'key' => 'understanding-check-post',
                'route' => $routeName,
                'locked_until_summary_key' => 'pre_op_quiz_complete',
            ];
        }

        if (in_array($routeName, [
            'apps.surgicare.patient.understanding-check',
            'apps.surgicare.patient.understanding-check.pre-operative',
        ], true)) {
            foreach ($this->featureCards() as $card) {
                if (($card['key'] ?? '') === 'understanding-check') {
                    return $card;
                }
            }
        }

        if ($routeName === 'apps.surgicare.patient.understanding-check.store') {
            return null;
        }

        foreach ($this->featureCards() as $card) {
            if (($card['route'] ?? '') === $routeName) {
                return $card;
            }
        }

        if ($routeName === 'apps.surgicare.patient.index') {
            return null;
        }

        foreach ($this->dashboardPage()['menu_cards'] as $card) {
            if (($card['route'] ?? '') === $routeName) {
                return $card;
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $page
     * @return array<string, mixed>
     */
    private function normalizeDashboardPage(array $page): array
    {
        if (! isset($page['understanding_check_cta']) && isset($page['siap_check_cta'])) {
            $page['understanding_check_cta'] = $page['siap_check_cta'];
            unset($page['siap_check_cta']);
        }

        if (isset($page['understanding_check_cta']) && is_array($page['understanding_check_cta'])) {
            $cta = &$page['understanding_check_cta'];

            if (($cta['summary_key'] ?? '') === 'siap_check_complete') {
                $cta['summary_key'] = 'understanding_check_complete';
            }

            if (($cta['locked_until_summary_key'] ?? null) === null) {
                $cta['locked_until_summary_key'] = 'pre_op_complete';
            }
        }

        if (isset($page['menu_cards']) && is_array($page['menu_cards'])) {
            foreach ($page['menu_cards'] as $index => $card) {
                if (! is_array($card)) {
                    continue;
                }

                $legacyKey = $card['key'] ?? '';
                $normalizedKey = match ($legacyKey) {
                    'sebelum' => 'pre_op',
                    'setelah' => 'post_op',
                    'keluarga' => 'family',
                    default => $legacyKey,
                };

                $page['menu_cards'][$index]['key'] = $normalizedKey;

                if ($normalizedKey === 'post_op' && ($card['locked_until_summary_key'] ?? null) === 'pre_op_complete') {
                    $page['menu_cards'][$index]['locked_until_summary_key'] = 'pre_op_quiz_complete';
                }
            }
        }

        return $page;
    }
}
