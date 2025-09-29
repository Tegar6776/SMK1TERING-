<?php

namespace Database\Factories;

use App\Models\Gallery;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Gallery>
 */
class GalleryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $mediaType = fake()->randomElement(['image', 'video']);
        $titles = [
            'Kegiatan Upacara Bendera',
            'Lomba Sains Sekolah',
            'Pertunjukan Seni Budaya',
            'Kegiatan Olahraga',
            'Workshop Teknologi',
            'Kunjungan Industri',
            'Pelatihan Guru',
            'Acara Wisuda'
        ];

        return [
            'title' => fake('id_ID')->randomElement($titles),
            'description' => fake('id_ID')->optional(0.7)->paragraph(),
            'media_path' => $mediaType === 'image' ? 'galleries/image-' . fake()->randomNumber(3) . '.jpg' : null,
            'media_type' => $mediaType,
            'video_type' => $mediaType === 'video' ? fake()->randomElement(['youtube', 'upload']) : null,
            'youtube_url' => $mediaType === 'video' && fake()->boolean(60) ? 'https://www.youtube.com/watch?v=' . fake()->regexify('[A-Za-z0-9_-]{11}') : null,
            'thumbnail_path' => $mediaType === 'video' ? 'galleries/thumb-' . fake()->randomNumber(3) . '.jpg' : null,
            'is_featured' => fake()->boolean(20),
            'sort_order' => fake()->numberBetween(0, 100),
            'is_active' => fake()->boolean(90),
        ];
    }

    /**
     * Indicate that the gallery item is an image.
     */
    public function image(): static
    {
        return $this->state(fn (array $attributes) => [
            'media_type' => 'image',
            'media_path' => 'galleries/image-' . fake()->randomNumber(3) . '.jpg',
            'video_type' => null,
            'youtube_url' => null,
            'thumbnail_path' => null,
        ]);
    }

    /**
     * Indicate that the gallery item is a YouTube video.
     */
    public function youtubeVideo(): static
    {
        return $this->state(fn (array $attributes) => [
            'media_type' => 'video',
            'media_path' => null,
            'video_type' => 'youtube',
            'youtube_url' => 'https://www.youtube.com/watch?v=' . fake()->regexify('[A-Za-z0-9_-]{11}'),
            'thumbnail_path' => 'galleries/thumb-' . fake()->randomNumber(3) . '.jpg',
        ]);
    }

    /**
     * Indicate that the gallery item is an uploaded video.
     */
    public function uploadedVideo(): static
    {
        return $this->state(fn (array $attributes) => [
            'media_type' => 'video',
            'media_path' => 'galleries/video-' . fake()->randomNumber(3) . '.mp4',
            'video_type' => 'upload',
            'youtube_url' => null,
            'thumbnail_path' => 'galleries/thumb-' . fake()->randomNumber(3) . '.jpg',
        ]);
    }
}
