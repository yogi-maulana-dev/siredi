<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Category;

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
        $title = fake()->words(5, true);
        $uuid = Str::uuid();

        return [
            'uuid' => $uuid,
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'title' => $title,
            'slug' => Str::slug($title . '-' . Str::random(5)),
            'abstract' => fake()->paragraphs(3, true),
            'authors' => fake()->names(3, true),
            'keywords' => implode(', ', fake()->words(5)),
            'publication_year' => fake()->year(),
            'file_name' => $uuid . '.pdf',
            'file_type' => 'pdf',
            'file_size' => fake()->numberBetween(100000, 5000000),
            'file_hash' => hash('sha256', fake()->uuid()),
            'download_count' => fake()->numberBetween(0, 1000),
            'status' => 'draft',
            'published_at' => null,
        ];
    }

    /**
     * Create a published document.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'published',
            'published_at' => fake()->dateTime(),
        ]);
    }

    /**
     * Create an archived document.
     */
    public function archived(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'archived',
            'published_at' => fake()->dateTime(),
        ]);
    }
}
