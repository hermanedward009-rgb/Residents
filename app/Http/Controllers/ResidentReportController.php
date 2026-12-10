<?php

namespace App\Http\Controllers;

use App\Models\ElectricityRoundArchive;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ResidentReportController extends Controller
{
    public function index(): View
    {
        $archivedRounds = ElectricityRoundArchive::query()
            ->orderByDesc('round_number')
            ->get();

        return view('reports.index', compact('archivedRounds'));
    }

    public function downloadRoundArchive(ElectricityRoundArchive $archive): Response
    {
        return $archive->toPdfDownloadResponse();
    }

    public function viewRoundArchive(ElectricityRoundArchive $archive): Response
    {
        return $archive->toPdfDownloadResponse(inline: true);
    }
}
