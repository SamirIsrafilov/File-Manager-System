<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Builder;
use Override;

class File extends Model
{
    /** @use HasFactory<\Database\Factories\FileFactory> */
    use HasFactory;
    public const DISK='local';


    // Filter dropdown-u üçün formatlar (jpeg ayrıca göstərilmir, jpg ilə birlikdə axtarılır)

    public const FILTER_TYPES=['pdf','doc','docx','xls','xlsx','jpg','webp','txt'];



    public const SORTS=[
        'newst'=>'Ən yeni',
        'oldest'=>'Ən köhnə',
        'name_asc'=>'Ad (A-Z)',
        'name_desc'=>'Ad (Z-A)',
    ];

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


    public function scopeFilter(Builder $query, array $filters): Builder{
        [$column,$direction]=match($filters['sort']??'newst'){
            'oldest'=>['created_at','asc'],
            'name_asc'=>['original_name','asc'],
            'name_desc'=>['original_name','desc'],
            default=>['created_at','desc'],
        };

        return $query
        ->when($filters['search']?? null, function (Builder $q, string $search){
              // % və _ simvollarını adi simvol kimi axtarmaq üçün escape edirik
              $q->where('original_name','like','%'. addcslashes($search, '%_\\') . '%');
        })
        ->when($filters['type']??null, function (Builder $q, string $type){
            $q->whereIn('extension', $type==='jpg' ? ['jpg', 'jpeg']:[$type]);
        })
        ->orderBy($column, $direction)
        ->orderby('id',$direction); //pagination zamani siranin qalmasi ucun
    }
}
