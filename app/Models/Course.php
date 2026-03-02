<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Course extends Model
{
    use HasSlug , HasFactory;
    protected $guarded=[];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug');
    }

    public function instructor(){
        return $this->belongsTo(User::class,'instructor_id');
    }

    public function chapters(){
        return $this->hasMany(CourseChapter::class,'course_id')->orderBy('order', 'asc');
    }

    public function lessons(){
        return $this->hasMany(CourseChapterLesson::class , 'chapter_id')->orderBy('order', 'asc');
    }

    public function level(){
        return $this->belongsTo(CourseLevel::class);
    }

    public function language(){
        return $this->belongsTo(CourseLanguage::class);
    }

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
    
    public function calculatePrice()
    {
        if ($this->discount) {
            return $this->price - $this->discount;
        }
        return $this->price;
    }
}
