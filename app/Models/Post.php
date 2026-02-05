<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Post extends Model
{
    use HasSlug;
    
    protected $table = 'blogs';
    public $timestamps = false;
    protected $fillable = [
        'author',
        'tag',
        'title',
        'description',
        'keywords',
        'thumbnail',
        'content',
        'status',
        'featured',
        'slug',
        'created_at',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug');  
    }
}