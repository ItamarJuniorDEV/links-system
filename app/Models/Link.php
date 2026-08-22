<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Link extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'link',
        'name',
        'sort',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function clicks()
    {
        return $this->hasMany(Click::class);
    }

    private function move(int $direction): void
    {
        DB::transaction(function () use ($direction) {
            $links = self::query()
                ->where('user_id', $this->user_id)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $current = $links->firstWhere('id', $this->id);

            if (! $current) {
                return;
            }

            $neighbor = $direction < 0
                ? $links->where('sort', '<', $current->sort)->sortByDesc('sort')->first()
                : $links->where('sort', '>', $current->sort)->sortBy('sort')->first();

            if (! $neighbor) {
                return;
            }

            $sort = $current->sort;
            $current->sort = $neighbor->sort;
            $neighbor->sort = $sort;

            $current->save();
            $neighbor->save();
        });
    }

    public function moveUp(): void
    {
        $this->move(-1);
    }

    public function moveDown(): void
    {
        $this->move(1);
    }
}
