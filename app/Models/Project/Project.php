<?php

namespace App\Models\Project;

use App\Models\Group;
use App\Models\Media;
use App\Models\Status;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory, SoftDeletes;


    protected $guarded = ['id'];


    protected function projectStatus(): Attribute
    {
       return Attribute::make(
            get: function(){
               return match ($this->status) {
                   0 => [
                       'color' => 'primary',
                       'status' => 'آغاز نشده'
                   ],
                   1 => [
                       'color' => 'instagram',
                       'status' => 'در حال انجام'
                   ],
                   2 => [
                       'color' => 'dark',
                       'status' => 'توقف موقت'
                   ],
                   3 => [
                       'color' => 'success',
                       'status' => 'تکمیل شده'
                   ],
                   4 => [
                       'color' => 'danger',
                       'status' => 'کنسل شده'
                   ],
                   5 => [
                       'color' => 'secondary',
                       'status' => 'منقضی شده'
                   ],
                   default => [
                       'color' => 'primary',
                       'status' => ''
                   ],
               };
            }
        );
    }



    public function scopeSearch($query, $value): void
    {
        $query->where('title', 'LIKE', "%{$value}%")
            ->orWhere('id', 'LIKE', "%{$value}%")
            ->orWhere('client', 'LIKE', "%{$value}%");
    }


    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'group_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'status_id')->where('type', 1);
    }

    public function medias(): MorphMany
    {
        return $this->morphMany(Media::class, 'mediable');
    }
}
