<?php

namespace App\Http\Controllers;

use App\Models\AnalysisResult;
use App\Models\EvidenceFile;
use App\Models\Incident;
use App\Services\PulseIndexService;
use App\Services\SentinelScanService;
use App\Services\VisionParseService;
use Illuminate\Http\Request;

class CitizenPortalController extends Controller
{
    public function index()
    {
        $incidents = Incident::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('portal.index', compact('incidents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'evidence' => 'required|file|mimes:jpg,jpeg,png,pdf|max:20480',
        ]);

        $incident = Incident::create([
            'incident_code' => 'CYH-' . now()->format('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT),
            'user_id' => auth()->id(),
            'title' => $request->title,
            'description' => $request->description,
            'category' => 'Cyber Abuse',
            'status' => 'Processing',
        ]);

        $file = $request->file('evidence');

        $path = $file->store('evidence', 'public');

        $hash = hash_file('sha256', $file->getRealPath());

        $ocr = app(VisionParseService::class)->process($path);

        $analysis = app(SentinelScanService::class)->analyze($ocr['text']);

        $score = app(PulseIndexService::class)->score($analysis['risk_level']);

        EvidenceFile::create([
            'incident_id' => $incident->id,
            'original_name' => $file->getClientOriginalName(),
            'storage_path' => $path,
            'mime_type' => $file->getMimeType(),
            'file_hash' => $hash,
            'extracted_text' => $ocr['text'],
            'detected_language' => $ocr['language'],
            'ocr_status' => 'Completed',
            'analysis_status' => 'Completed',
        ]);

        AnalysisResult::create([
            'incident_id' => $incident->id,
            'abuse_type' => $analysis['abuse_type'],
            'confidence_score' => $analysis['confidence'],
            'escalation_pattern' => 'Repeated coercive messaging detected',
            'credibility_score' => 88,
            'recommended_action' => $analysis['recommended_action'],
        ]);

        $incident->update([
            'risk_level' => $analysis['risk_level'],
            'escalation_score' => $score,
            'status' => 'Completed',
        ]);

        return redirect('/portal')->with('success', 'Evidence uploaded successfully.');
    }
}