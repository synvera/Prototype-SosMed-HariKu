<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'caption',
        'visibility',
        'media_category',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function media(): HasMany
    {
        return $this->hasMany(PostMedia::class)->orderBy('sort_order');
    }

    public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }

    public function saves(): HasMany
    {
        return $this->hasMany(Save::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    // Hanya mengambil komentar utama (bukan reply)
    public function rootComments(): HasMany
    {
        return $this->hasMany(Comment::class)->whereNull('parent_id');
    }

    // Scope keamanan: hanya postingan public
    public function scopePublicOnly(Builder $query): Builder
    {
        return $query->where('posts.visibility', 'public');
    }

    // Scope keamanan: postingan yang boleh dilihat oleh user tertentu
    public function scopeVisibleTo(Builder $query, ?User $viewer): Builder
    {
        if (! $viewer) {
            return $query->where('posts.visibility', 'public');
        }

        return $query->where(function (Builder $q) use ($viewer) {
            $q->where('posts.visibility', 'public')
              ->orWhere('posts.user_id', $viewer->id);
        });
    }
}