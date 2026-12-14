<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name_fr',
        'name_ar',
        'slug',
        'icon',
        'parent_id',
        'display_order',
        'active',
    ];

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function artisans()
    {
        return $this->belongsToMany(Artisan::class);
    }
}
