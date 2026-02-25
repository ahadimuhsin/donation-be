<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Campaign extends Model
{
    use SoftDeletes, HasFactory;
    protected $fillable = [
        'title', 'slug', 'category_id', 'target_donation', 'max_date',
        'description', 'image', 'user_id',
    ];

    #[Scope]
    protected function filter(Builder $query, array $request)
    {
        $query->when($request["q"] ?? false, function($query, $value){
            $query->where("title", "like", "%$value%");
        });
    }

    protected function image(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => asset(path: '/storage/campaigns/' . $value),
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

     public function sumDonation(): HasMany
    {
        return $this->hasMany(Donation::class)
        ->selectRaw('donations.campaign_id, SUM(donations.amount) AS total')
        ->where('donations.status', 'success')
        ->groupBy('donations.campaign_id');
    }
}
