<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BlogCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\BlogCategory::firstOrCreate(['name' => 'နေ့စဉ်သတင်း']);
        \App\Models\BlogCategory::firstOrCreate(['name' => 'ဘာသာပြန်ဆောင်းပါးများ']);
        
        // Update existing blogs
        \App\Models\Blog::query()->update(['blog_category_id' => 1]);
    }
}
