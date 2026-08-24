<?php

namespace Database\seeders\Content;

use App\Models\Category;

class CategoriesSeeder extends Base
{

    public function run(): void
    {
        foreach ($this->data as $name) {
            if (!Category::where('name','=', $name)->exists()) {

                // categories/4
                // categories/cold-tea
                $slug = slug($name);

                Category::create([
                    'name' => ucfirst(strtolower($name)),
                    'slug' => $slug,
                ]);
            }
        }
    }
}
