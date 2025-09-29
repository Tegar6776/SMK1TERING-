<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'title',
        'description',
        'media_path',
        'media_type',
        'video_type',
        'youtube_url',
        'thumbnail_path',
        'is_featured',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Determine if the gallery item is an image
     *
     * @return bool
     */
    public function isImage(): bool
    {
        return $this->media_type === 'image';
    }

    /**
     * Determine if the gallery item is a video
     *
     * @return bool
     */
    public function isVideo(): bool
    {
        return $this->media_type === 'video';
    }
    
    /**
     * Determine if the video is a YouTube video
     *
     * @return bool
     */
    public function isYoutubeVideo(): bool
    {
        return $this->media_type === 'video' && $this->video_type === 'youtube';
    }
    
    /**
     * Determine if the video is an uploaded video file
     *
     * @return bool
     */
    public function isUploadedVideo(): bool
    {
        return $this->media_type === 'video' && $this->video_type === 'upload';
    }
    
    /**
     * Get the YouTube video ID from the URL
     *
     * @return string|null
     */
    public function getYoutubeVideoId(): ?string
    {
        if (!$this->isYoutubeVideo() || empty($this->youtube_url)) {
            return null;
        }
        
        // Extract YouTube video ID from various URL formats
        preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/', $this->youtube_url, $matches);
        
        return $matches[1] ?? null;
    }
}
