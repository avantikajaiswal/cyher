<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{
    protected $fillable = [
        'incident_code',
        'user_id',
        'title',
        'description',
        'category',
        'risk_level',
        'escalation_score',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function evidenceFiles()
    {
        return $this->hasMany(EvidenceFile::class);
    }

    public function analysisResult()
    {
        return $this->hasOne(AnalysisResult::class);
    }
}