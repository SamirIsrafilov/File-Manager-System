<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;



class File extends Model
{
    /** @use HasFactory<\Database\Factories\FileFactory> */
    use HasFactory;

    protected $fillable = [
        'folder_id',
        'orginal_name',
        'stored_name',
        'path',
        'mime_type',
        'extension',
        'size',
    ];

    public function user() : BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function folder(): BelongsTo{
        return $this->belongsTo(Folder::class);
    }
}
