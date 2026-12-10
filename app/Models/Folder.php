<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;



class Folder extends Model
{
    /** @use HasFactory<\Database\Factories\FolderFactory> */
    use HasFactory;

    protected $fillable = ['name', 'parent_id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Folder::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Folder::class, 'parent_id');
    }

    public function files(): HasMany
    {
        return $this->hasMany(File::class);
    }


    public  function ancestors(): Collection
    {
        $ancestors = collect();
        $current = $this->parent()->first();


        while ($current) {
            $ancestors->prepend($current);
            $current = $current->parent()->first();
        }

        return $ancestors;
    }


    // Ozu ve butun alt (nested) qovluqlarin ID-leri

    public function descendantIds(): array{
        $ids=[$this->id];
        $current=[$this->id];

        while($current){
            $current=Folder::whereIn('parent_id', $current)->pluck('id')->all();
            $ids=array_merge($ids,$current);
        }
        return $ids;
    }
}
