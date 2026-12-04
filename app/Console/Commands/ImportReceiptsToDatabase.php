<?php

namespace App\Console\Commands;

use App\Models\ElectricityPayment;
use App\Services\ElectricityPaymentRecorder;
use Illuminate\Console\Command;

class ImportReceiptsToDatabase extends Command
{
    protected $signature = 'portal:import-receipts';

    protected $description = 'Copy legacy electricity receipt files into Postgres so they survive Render redeploys';

    public function handle(): int
    {
        $imported = 0;

        ElectricityPayment::query()
            ->whereNull('receipt_data')
            ->whereNotNull('receipt_path')
            ->each(function (ElectricityPayment $payment) use (&$imported): void {
                if (ElectricityPaymentRecorder::backfillReceiptFromDisk($payment)) {
                    $imported++;
                }
            });

        if ($imported > 0) {
            $this->info("Imported {$imported} electricity receipt(s) into the database.");
        }

        return self::SUCCESS;
    }
}
