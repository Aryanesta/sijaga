<?php

namespace Tests\Unit;

use App\Support\Ansafe\AnsafePatientPresenter;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AnsafePatientPresenterRoomBedTest extends TestCase
{
    #[Test]
    public function format_room_bed_display_handles_slash_format_parts(): void
    {
        $this->assertSame('104 / 2', AnsafePatientPresenter::formatRoomBedDisplay('104', '2'));
    }

    #[Test]
    public function format_room_bed_display_handles_room_only(): void
    {
        $this->assertSame('A-12', AnsafePatientPresenter::formatRoomBedDisplay('A-12', '—'));
    }

    #[Test]
    public function format_room_bed_display_handles_bed_only(): void
    {
        $this->assertSame('Bed 3', AnsafePatientPresenter::formatRoomBedDisplay('—', '3'));
    }

    #[Test]
    public function format_room_bed_display_handles_missing_values(): void
    {
        $this->assertSame('—', AnsafePatientPresenter::formatRoomBedDisplay('—', '—'));
    }
}
