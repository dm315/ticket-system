<?php

namespace App\Models\tasks;

use App\Models\Media;
use App\Models\Status;
use App\Models\User;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    protected function taskStatus(): Attribute
    {
        return Attribute::make(
            get: function () {
                return match ($this->status) {
                    0 => [
                        'color' => 'info',
                        'status' => 'جدید'
                    ],
                    1 => [
                        'color' => 'instagram',
                        'status' => 'در حال انجام'
                    ],
                    2 => [
                        'color' => 'success',
                        'status' => 'انجام شده'
                    ],
                    default => [
                        'color' => 'transparent',
                        'status' => '-'
                    ],
                };
            }
        );
    }


    public function scopeSearch($query, $value): void
    {
        $query->where('subject', 'LIKE', "%{$value}%")
            ->orWhere('id', 'LIKE', "%{$value}%");
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'task_user')->withPivot(['access', 'is_owner']);
    }

    public function owner()
    {
        $owners = $this->users()->where('is_owner', 1)->get();
        foreach ($owners as $owner) {
            return $owner;
        }
    }


    public function medias(): MorphMany
    {
        return $this->morphMany(Media::class, 'mediable');
    }

}
