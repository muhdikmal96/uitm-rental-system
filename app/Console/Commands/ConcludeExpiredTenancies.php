<?php

namespace App\Console\Commands;

use App\Models\RoomTenant;
use App\Services\TenancyConclusionService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ConcludeExpiredTenancies extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tenancies:conclude-expired
        {--batch-size=100 : Number of active tenancy records processed per batch}
        {--max-records=1000 : Maximum total records to evaluate in a single run}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically conclude active tenancies whose end_date is strictly before today in Asia/Kuala_Lumpur.';

    /**
     * Execute the console command.
     */
    public function handle(TenancyConclusionService $conclusionService): int
    {
        $lock = Cache::lock('tenancies:conclude-expired', 300);
        if (!$lock->get()) {
            $this->warn('Skipped: another tenancies:conclude-expired run is currently in progress.');
            return self::SUCCESS;
        }

        try {
            $batchSize = max(1, min(500, (int) $this->option('batch-size')));
            $maxRecords = max(1, min(10000, (int) $this->option('max-records')));
            $localToday = now('Asia/Kuala_Lumpur')->toDateString();

            $missingDateIds = RoomTenant::where('status', 'active')
                ->where(function ($query) {
                    $query->whereNull('start_date')->orWhereNull('end_date');
                })
                ->orderBy('id')
                ->limit($maxRecords)
                ->pluck('id');

            $invalidDateIds = collect();
            $inconsistentDateIds = collect();

            DB::table('room_tenants')
                ->where('status', 'active')
                ->whereNotNull('start_date')
                ->whereNotNull('end_date')
                ->select('id', 'start_date', 'end_date')
                ->orderBy('id')
                ->chunkById(500, function ($rows) use (&$invalidDateIds, &$inconsistentDateIds, $maxRecords) {
                    foreach ($rows as $row) {
                        $startYmd = TenancyConclusionService::parseStrictCalendarDate($row->start_date);
                        $endYmd = TenancyConclusionService::parseStrictCalendarDate($row->end_date);

                        if ($startYmd === null || $endYmd === null) {
                            if ($invalidDateIds->count() < $maxRecords) {
                                $invalidDateIds->push((int) $row->id);
                            }
                            continue;
                        }

                        if ($endYmd < $startYmd && $inconsistentDateIds->count() < $maxRecords) {
                            $inconsistentDateIds->push((int) $row->id);
                        }
                    }
                });

            $concludedCount = 0;
            $skippedCount = 0;
            $evaluatedCount = 0;
            $lastId = 0;

            while ($evaluatedCount < $maxRecords) {
                $remaining = $maxRecords - $evaluatedCount;
                $take = min($batchSize, $remaining);

                $candidates = RoomTenant::where('status', 'active')
                    ->whereNotNull('start_date')
                    ->whereNotNull('end_date')
                    ->whereColumn('end_date', '>=', 'start_date')
                    ->whereDate('end_date', '<', $localToday)
                    ->where('id', '>', $lastId)
                    ->orderBy('id')
                    ->limit($take)
                    ->get();

                if ($candidates->isEmpty()) {
                    break;
                }

                foreach ($candidates as $tenant) {
                    $lastId = (int) $tenant->id;

                    $startYmd = TenancyConclusionService::parseStrictCalendarDate($tenant->getRawOriginal('start_date'));
                    $endYmd = TenancyConclusionService::parseStrictCalendarDate($tenant->getRawOriginal('end_date'));
                    if ($startYmd === null || $endYmd === null) {
                        if (!$invalidDateIds->contains((int) $tenant->id)) {
                            $invalidDateIds->push((int) $tenant->id);
                        }
                        $skippedCount++;
                        continue;
                    }

                    $result = $conclusionService->concludeAutomatically($tenant, $localToday);
                    if (($result['reason'] ?? null) === 'invalid_dates') {
                        if (!$invalidDateIds->contains((int) $tenant->id)) {
                            $invalidDateIds->push((int) $tenant->id);
                        }
                        $skippedCount++;
                        continue;
                    }

                    $evaluatedCount++;
                    if (($result['outcome'] ?? null) === 'concluded') {
                        $concludedCount++;
                    } else {
                        $skippedCount++;
                    }
                }
            }

            if ($missingDateIds->isNotEmpty() || $invalidDateIds->isNotEmpty() || $inconsistentDateIds->isNotEmpty()) {
                Log::warning('tenancies:conclude-expired detected active tenancy date anomalies.', [
                    'local_date' => $localToday,
                    'missing_dates_count' => $missingDateIds->count(),
                    'missing_dates_tenancy_ids' => $missingDateIds->values()->all(),
                    'invalid_dates_count' => $invalidDateIds->count(),
                    'invalid_dates_tenancy_ids' => $invalidDateIds->values()->all(),
                    'inconsistent_date_count' => $inconsistentDateIds->count(),
                    'inconsistent_date_tenancy_ids' => $inconsistentDateIds->values()->all(),
                ]);

                $this->warn(sprintf(
                    'Anomalies skipped without personal data — missing dates: %d, invalid dates: %d, inconsistent dates: %d.',
                    $missingDateIds->count(),
                    $invalidDateIds->count(),
                    $inconsistentDateIds->count()
                ));
            }

            $this->info(sprintf(
                'Processed %d expired tenancy candidate(s) for %s (Asia/Kuala_Lumpur): %d concluded, %d skipped.',
                $evaluatedCount,
                $localToday,
                $concludedCount,
                $skippedCount
            ));

            return self::SUCCESS;
        } finally {
            $lock->release();
        }
    }
}
