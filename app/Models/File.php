<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Override;

class File extends Model
{
    /** @use HasFactory<\Database\Factories\FileFactory> */
    use HasFactory;
    public const DISK='local';

    protected $fillable = [
        'folder_id',
        'original_name',
        'stored_name',
        'path',
        'mime_type',
        'extension',
        'size',
    ];



    #[Override]
    protected static function booted(): void
    {
    // Eloquent ile tek fayl silinende diskdeki faylda silinir

       static::deleted(function(File $file){
        Storage::disk(self::DISK)->delete($file->path);
       });
    }

    public function user() : BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function folder(): BelongsTo{
        return $this->belongsTo(Folder::class);
    }


    protected function formattedSize(): Attribute{
        return Attribute::get(function(){
            $units=['B', 'KB', 'MB', 'GB'];
            $size=$this->size;
            $i=0;

            while ($size >= 1024 && $i< count($units)-1){
                $size /= 1024;
                $i++;
            }
            return round($size, $i===0 ? 0 : 1) . ' ' . $units[$i];
        });
    }
}
