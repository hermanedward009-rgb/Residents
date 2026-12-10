<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Response;

class ElectricityRoundArchive extends Model
{
    protected $fillable = [
        'round_number',
        'electricity_setting_id',
        'pdf_data',
        'total_collected',
        'resident_count',
        'all_residents_paid',
        'finalized_at',
        'finalized_by',
    ];

    protected function casts(): array
    {
        return [
            'total_collected' => 'decimal:2',
            'all_residents_paid' => 'boolean',
            'finalized_at' => 'datetime',
        ];
    }

    public function setting(): BelongsTo
    {
        return $this->belongsTo(ElectricitySetting::class, 'electricity_setting_id');
    }

    public function finalizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'finalized_by');
    }

    public function pdfDownloadFilename(): string
    {
        return 'block-l-electricity-round-'.$this->round_number.'.pdf';
    }

    public function pdfBinary(): ?string
    {
        $binary = base64_decode((string) $this->pdf_data, true);

        return $binary === false ? null : $binary;
    }

    public function toPdfDownloadResponse(bool $inline = false): Response
    {
        $binary = $this->pdfBinary();
        if ($binary === null) {
            abort(404);
        }

        $filename = $this->pdfDownloadFilename();
        $disposition = ($inline ? 'inline' : 'attachment').'; filename="'.$filename.'"';

        return response($binary, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => $disposition,
        ]);
    }
}
