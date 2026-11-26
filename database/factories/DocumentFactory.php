<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Document>
 */
class DocumentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $extension = fake()->randomElement(['pdf','docx','xlsx','pptx','jpg','png','zip','txt']);
        
        
        return [
            'user_id' => User::factory(),
            'original_name' => fake()->words(2,true) . '.' . $extension,
            'path' => 'documents/' . Str::uuid() . '.' . $extension,
            'extension' => $extension,
            'size' => fake()->numberBetween(100*1024, 200*1024 *1024),
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function ($document) {
            Storage::put($document->path, 'Testna datoteka: ' . $document->original_name);
        });
    }
}
