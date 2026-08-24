<?php

namespace Database\seeders\Content;

use App\Models\Ingredient;

class IngredientsSeeder extends Base
{

    public function run(): void
    {
        foreach ($this->data as $name) {
            if (!Ingredient::where('name','=', $name)->exists()) {
                Ingredient::create([
                    'name' => ucfirst(strtolower($name)),
                    'amount' => round(rand(500, 2500) / 1000, 2)
                ]);
            }
        }
    }
}
