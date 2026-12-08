<?php

namespace App\Services;

use App\Models\MasterAttendance;
use App\Models\Prize;
use App\Models\LuckySpin;
use Illuminate\Support\Facades\DB;
use Exception;

class LuckySpinService
{
    /**
     * Mengambil daftar peserta yang memenuhi mode eligibility saat ini.
     */
    public function getParticipants()
    {
        return $this->participantPool()
            ->whereNotIn(
                'badge_id',
                LuckySpin::query()
                    ->select('badge_id')
                    ->whereNotNull('badge_id')
            )
            // ->inRandomOrder()
            ->get(['badge_id', 'name', 'position', 'department', 'is_manager']);
    }

    public function getEligibleParticipants()
    {
        return $this->participantPool()
            // Keep forfeited badge records excluded; only Remove deletes the record and restores eligibility.
            ->whereNotIn('badge_id', LuckySpin::query()->select('badge_id')->whereNotNull('badge_id'));
    }

    public function getStatistics(): array
    {
        // Forfeited records stop counting as winners, which frees their draw slot.
        $winners = LuckySpin::activeWinner()->count();

        return [
            'checkedIn' => \App\Support\FlowMode::bypassesCheckin()
                ? $this->participantPool()->count()
                : MasterAttendance::whereHas('attendance')->count(),
            'winners' => $winners,
            'winnerSlots' => Prize::sum('stock'),
            'eligible' => $this->getEligibleParticipants()->count(),
        ];
    }

    private function participantPool()
    {
        $query = MasterAttendance::query();

        if (! \App\Support\FlowMode::bypassesCheckin()) {
            $query->where('is_manager', false)
                ->whereHas('confirmation', fn ($confirmation) => $confirmation->where('is_attending', true))
                ->whereHas('attendance');
        }

        return $query;
    }

    /**
     * Mengambil daftar ID Badge peserta yang sudah pernah menang Lucky Spin.
     */
    public function getExistingWinnerBadgeIds(): array
        {
            return LuckySpin::query()
                ->whereNotNull('badge_id')
                ->pluck('badge_id')
                ->filter()
                ->unique()
                ->values()
                ->toArray();
        }

    /**
     * Mengambil hadiah aktif (stok > 0) teratas.
     */
    public function getCurrentPrize(): ?Prize
    {
        return Prize::where('stock', '>', 0)
            ->orderBy('id', 'asc')
            ->first();
    }

    /**
     * Mengambil daftar nama seluruh hadiah yang masih memiliki stok.
     */
    public function getActivePrizes(): array
    {
        return Prize::where('stock', '>', 0)->pluck('name')->toArray();
    }

    /**
     * Proses Spin Pemenang (Acak dari kandidat non-manager yang eligible).
     */
    public function drawWinner(?array $expectedBadges = null): array
    {
        return DB::transaction(function () use ($expectedBadges) {
            $stats = $this->getStatistics();

            // if ($stats['winners'] >= $stats['winnerSlots']) {
            //     throw new Exception('Semua slot hadiah telah digunakan. Tidak ada drawing tersisa.');
            // }

            // Keep one canonical order so the reel index refers to the same participant.
            $eligibleCandidates = $this->getEligibleParticipants()
                // ->inRandomOrder()
                ->get();

            if ($eligibleCandidates->isEmpty()) {
                throw new Exception('Tidak ada peserta eligible yang tersisa.');
            }

            if ($expectedBadges !== null) {
                $expected = array_map('strval', $expectedBadges);
                $current = $eligibleCandidates->pluck('badge_id')->map(fn ($b) => (string) $b)->all();

                $a = $expected;
                $b = $current;
                sort($a);
                sort($b);

                // Cek sebagai himpunan, urutan boleh beda (urutan diacak di browser)
                if ($a !== $b) {
                    throw new Exception('Daftar peserta berubah. Muat ulang halaman sebelum melakukan undian.');
                }

                $order = $expected;
            } else {
                $order = $eligibleCandidates->pluck('badge_id')->map(fn ($b) => (string) $b)->all();
            }

            // Pilih pemenang secara acak
            $candidates = $eligibleCandidates->values();
            $winner = $candidates->get(random_int(0, $candidates->count() - 1));

            // Index mengacu ke urutan yang dikirim browser
            $winnerIndex = array_search((string) $winner->badge_id, $expectedBadges, true);

            // Simpan Record Pemenang
            $luckySpin = LuckySpin::create([
                'badge_id' => $winner->badge_id,
                'prize_id' => null,
                'won_at' => now(),
            ]);

            return [
                'id' => $luckySpin->id,
                'draw' => $luckySpin->id,
                'badge' => $winner->badge_id,
                'name' => $winner->name,
                'position' => $winner->position,
                'department' => $winner->department,
                'index' => $winnerIndex,
            ];
        });
    }

    /**
     * Proses Pembatalan / Forfeit Pemenang berdasarkan Badge ID.
     */
    public function forfeitWinnerByBadge(string $badgeId): void
    {
        DB::transaction(function () use ($badgeId) {
            $spinRecord = LuckySpin::activeWinner()->where('badge_id', $badgeId)->firstOrFail();

            $spinRecord->update(['won_at' => LuckySpin::FORFEITED_AT]);
        });
    }

    public function removeWinnerByBadge(string $badgeId): void
    {
        DB::transaction(function () use ($badgeId) {
            LuckySpin::activeWinner()->where('badge_id', $badgeId)->firstOrFail()->delete();
        });
    }

    public function resetDrawings(): void
    {
        DB::transaction(function () {
            LuckySpin::query()->delete();
        });
    }
}
