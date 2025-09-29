<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample gallery items
        $galleryItems = [
            [
                'title' => 'School Building',
                'description' => 'Our main school building with modern facilities',
                'media_path' => 'gallery/images/sample-1.jpg',
                'media_type' => 'image',
                'is_featured' => true,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Science Lab',
                'description' => 'Students working in our state-of-the-art science laboratory',
                'media_path' => 'gallery/images/sample-2.jpg',
                'media_type' => 'image',
                'is_featured' => false,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'School Event',
                'description' => 'Annual cultural program highlights',
                'media_path' => 'gallery/videos/sample-1.mp4',
                'media_type' => 'video',
                'thumbnail_path' => 'gallery/thumbnails/video-thumb-1.jpg',
                'is_featured' => true,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Computer Lab',
                'description' => 'Modern computer lab with latest equipment',
                'media_path' => 'gallery/images/sample-3.jpg',
                'media_type' => 'image',
                'is_featured' => false,
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'Sports Day',
                'description' => 'Annual sports day competition',
                'media_path' => 'gallery/images/sample-4.jpg',
                'media_type' => 'image',
                'is_featured' => false,
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'title' => 'Principal Speech',
                'description' => 'Welcome message from our principal',
                'media_path' => 'gallery/videos/sample-2.mp4',
                'media_type' => 'video',
                'thumbnail_path' => 'gallery/thumbnails/video-thumb-2.jpg',
                'is_featured' => false,
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        // Ensure the storage directories exist
        Storage::makeDirectory('public/gallery/images');
        Storage::makeDirectory('public/gallery/videos');
        Storage::makeDirectory('public/gallery/thumbnails');

        // Create the gallery items
        foreach ($galleryItems as $item) {
            Gallery::create($item);
        }

        // Create additional gallery items using factory
        Gallery::factory()->count(18)->create();
    }
}
