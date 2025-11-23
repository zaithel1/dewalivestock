<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Livestock extends Model
{
    use HasFactory;

    protected $fillable = [
        // 🔗 Relations
        'user_id',
        'category_id',
        'breed_id',

        // 🐄 Core Animal Details
        'name',
        'slug',
        'age',
        'gender',
        'weight',
        'color',
        'health_status',
        'main_vaccines',
        'description',

        // 💰 Pricing and Availability
        'price',
        'discount_price',
        'negotiable',
        'availability_status',

        // 📍 Location Info
        'county',
        'sub_county',
        'location',
        'address',

        // 🌟 Promotion
        'is_featured',
        'is_discounted',

        // 🖼️ Media
        'cover_image',
        'gallery_images',

        // 🕒 Metadata
        'views',
    ];

    protected $casts = [
        'gallery_images' => 'array',
        'is_featured' => 'boolean',
        'is_discounted' => 'boolean',
        'negotiable' => 'boolean',
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function breed()
    {
        return $this->belongsTo(Breed::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeDiscounted($query)
    {
        return $query->where('is_discounted', true);
    }

    public function scopeNewToday($query)
    {
        return $query->whereDate('created_at', now()->toDateString());
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors & Mutators
    |--------------------------------------------------------------------------
    */
    protected static function boot()
    {
        parent::boot();

        // Automatically generate slug on create
        static::creating(function ($livestock) {
            if (empty($livestock->slug)) {
                $livestock->slug = Str::slug($livestock->name . '-' . Str::random(4));
            }
        });
    }

    public function getDisplayPriceAttribute()
    {
        return $this->discount_price ?? $this->price;
    }
}
