<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfficialDocument extends Model
{
    protected $table = 'official_documents';

    protected $fillable = [
        'doc_reference_no',
        'title_en',
        'title_hi',
        'category',
        'issuing_authority',
        'publication_date',
        'file_format',
        'file_size_bytes',
        'sha256_checksum',
        'storage_path',
        'is_archived',
    ];

    protected $casts = [
        'publication_date' => 'date',
        'is_archived' => 'boolean',
        'file_size_bytes' => 'integer',
    ];

    public function getFormattedSizeAttribute()
    {
        $bytes = $this->file_size_bytes;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }
        return $bytes . ' B';
    }
}

