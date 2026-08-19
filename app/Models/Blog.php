<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;
    protected $guarded = [];



    public function category()
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    public function scopeFilter($query, $filter) 
    {
        $filter->apply($query);    
    }

    public function getDateAttribute()
    {
        $date = $this->published_date ? date_create($this->published_date) : $this->created_at;
        return $date ? $date->format('l d M, Y') : '';
    }
}
