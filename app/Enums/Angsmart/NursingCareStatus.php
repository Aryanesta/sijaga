<?php

namespace App\Enums\Angsmart;

enum NursingCareStatus: string
{
    case TindakanSelesai = 'selesai';
    case DalamAsuhan = 'dalam_asuhan';
    case MenungguTindakan = 'menunggu_tindakan';

    public function label(): string
    {
        return match ($this) {
            self::TindakanSelesai => 'Tindakan Selesai',
            self::DalamAsuhan => 'Dalam Asuhan',
            self::MenungguTindakan => 'Menunggu Tindakan',
        };
    }

    public function badgeTone(): string
    {
        return match ($this) {
            self::TindakanSelesai => 'success',
            self::DalamAsuhan => 'warning',
            self::MenungguTindakan => 'emergency',
        };
    }

    /**
     * @param  list<NursingActionStatus>  $actionStatuses
     */
    public static function fromActionStatuses(array $actionStatuses): self
    {
        if ($actionStatuses === []) {
            return self::MenungguTindakan;
        }

        $allSelesai = true;
        $allBelum = true;

        foreach ($actionStatuses as $status) {
            if ($status !== NursingActionStatus::Selesai) {
                $allSelesai = false;
            }

            if ($status !== NursingActionStatus::Belum) {
                $allBelum = false;
            }
        }

        if ($allSelesai) {
            return self::TindakanSelesai;
        }

        if ($allBelum) {
            return self::MenungguTindakan;
        }

        return self::DalamAsuhan;
    }
}
