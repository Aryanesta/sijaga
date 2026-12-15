<?php

use App\Enums\Surgicare\GuideType;
use App\Models\GuideContent;
use App\Support\Surgicare\Patient\UnderstandingCheckContent;
use App\Support\Surgicare\Patient\UnderstandingCheckPhase;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const PREVIOUS_CLOSING = 'Cek Pemahaman selesai. Jika masih terdapat informasi yang belum jelas, pelajari kembali materi atau sampaikan kepada perawat yang merawat Anda.';

    private const PREVIOUS_ASK_NURSE = 'Sampaikan pertanyaan atau kekhawatiran Anda langsung kepada perawat yang merawat — lebih baik bertanya daripada menebak sendiri.';

    public function up(): void
    {
        $record = GuideContent::query()
            ->where('guide_type', GuideType::PortalMeta)
            ->where('section_key', 'understanding_check')
            ->first();

        if ($record === null) {
            return;
        }

        /** @var array<string, mixed> $content */
        $content = $record->content;
        $content['final_closing_pre'] = UnderstandingCheckContent::finalClosingForPhase(UnderstandingCheckPhase::PreOperative);
        $content['final_closing_post'] = UnderstandingCheckContent::finalClosingForPhase(UnderstandingCheckPhase::PostOperative);
        $content['final_ask_nurse'] = UnderstandingCheckContent::finalAskNurseReminder();
        $content['final_closing'] = $content['final_closing_pre'];

        $record->update(['content' => $content]);
    }

    public function down(): void
    {
        $record = GuideContent::query()
            ->where('guide_type', GuideType::PortalMeta)
            ->where('section_key', 'understanding_check')
            ->first();

        if ($record === null) {
            return;
        }

        /** @var array<string, mixed> $content */
        $content = $record->content;
        $content['final_closing'] = self::PREVIOUS_CLOSING;
        $content['final_ask_nurse'] = self::PREVIOUS_ASK_NURSE;
        unset($content['final_closing_pre'], $content['final_closing_post']);

        $record->update(['content' => $content]);
    }
};
