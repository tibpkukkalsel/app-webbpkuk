<?php

namespace App\Services;

use App\Models\Video;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class VideoService
{
    public function buatSlug($judul, $idVideo = null)
    {
        $slug = Str::slug($judul);
        $originalSlug = $slug;
        $i = 1;

        while (
            Video::where('slug', $slug)
                ->when($idVideo, function ($q) use ($idVideo) {
                    $q->where('id_video', '!=', $idVideo);
                })
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $i;
            $i++;
        }

        return $slug;
    }

    public function ekstrakVideoInfo($url)
    {
        if (blank($url)) {
            return ['sumber' => 'youtube', 'id' => null];
        }

        $trimmedUrl = trim($url);

        // Check Instagram Reel or Post URL
        if (preg_match('/(?:instagram\.com|instagr\.am)\/(?:p|reel|reels)\/([a-zA-Z0-9_-]+)/i', $trimmedUrl, $matches)) {
            return [
                'sumber' => 'instagram',
                'id' => $matches[1]
            ];
        }

        // YouTube URL pattern
        $ytPattern = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/';
        if (preg_match($ytPattern, $trimmedUrl, $matches)) {
            return [
                'sumber' => 'youtube',
                'id' => $matches[1]
            ];
        }

        if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $trimmedUrl)) {
            return [
                'sumber' => 'youtube',
                'id' => $trimmedUrl
            ];
        }

        return ['sumber' => 'youtube', 'id' => null];
    }

    public function buatYoutubeId($url)
    {
        $info = $this->ekstrakVideoInfo($url);
        return $info['id'];
    }

    public function unduhMetadataInstagram($shortcode)
    {
        if (blank($shortcode)) {
            return ['thumbnail' => null, 'caption' => null];
        }

        $localFile = "video/thumbnail/{$shortcode}.jpg";
        $caption = null;
        $thumbnailPath = null;

        try {
            $igUrl = "https://www.instagram.com/reel/{$shortcode}/";
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $igUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 6);
            curl_setopt($ch, CURLOPT_USERAGENT, 'facebookexternalhit/1.1 (+http://www.facebook.com/externalhit_uatext.php)');
            $html = curl_exec($ch);

            // Extract Caption from og:title or og:description
            if (preg_match('/<meta property="og:title" content="([^"]+)"/i', $html, $mTitle)) {
                $rawTitle = html_entity_decode($mTitle[1]);
                if (preg_match('/on Instagram:\s*["“](.*?)["”]/s', $rawTitle, $mCap)) {
                    $caption = trim($mCap[1]);
                }
            }

            if (empty($caption) && preg_match('/<meta property="og:description" content="([^"]+)"/i', $html, $mDesc)) {
                $rawDesc = html_entity_decode($mDesc[1]);
                if (preg_match('/:\s*["“](.*?)["”]/s', $rawDesc, $mCap)) {
                    $caption = trim($mCap[1]);
                } else {
                    $caption = trim($rawDesc);
                }
            }

            // Extract & Save Thumbnail
            if (!\Illuminate\Support\Facades\Storage::disk('public')->exists($localFile)) {
                if (preg_match('/<meta property="og:image" content="([^"]+)"/i', $html, $mImg)) {
                    $imgUrl = html_entity_decode($mImg[1]);
                    curl_setopt($ch, CURLOPT_URL, $imgUrl);
                    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)');
                    $imgData = curl_exec($ch);

                    if ($imgData && strlen($imgData) > 1000) {
                        \Illuminate\Support\Facades\Storage::disk('public')->put($localFile, $imgData);
                        $thumbnailPath = asset('storage/' . $localFile);
                    }
                }
            } else {
                $thumbnailPath = asset('storage/' . $localFile);
            }
        } catch (\Throwable $e) {
            // Silently fallback if network blocked
        }

        return [
            'thumbnail' => $thumbnailPath,
            'caption' => $caption
        ];
    }

    public function unduhThumbnailInstagram($shortcode)
    {
        $meta = $this->unduhMetadataInstagram($shortcode);
        return $meta['thumbnail'];
    }

    public function saveDraft($idVideo, $data)
    {
        if (isset($data['url_youtube'])) {
            $info = $this->ekstrakVideoInfo($data['url_youtube']);
            $data['sumber'] = $info['sumber'];
            $data['youtube_id'] = $info['id'];
            unset($data['url_youtube']);
        }

        if (!empty($data['judul'])) {
            $data['slug'] = $this->buatSlug($data['judul'], $idVideo);
        }

        if (!$idVideo) {
            $data['status'] = $data['status'] ?? 0;
            $data['view_count'] = 0;
            $data['id_user'] = $data['id_user'] ?? (Auth::id() ?? \App\Models\User::first()?->id ?? 1);
        }

        if ($idVideo) {
            $video = Video::findOrFail($idVideo);
            $video->update($data);
        } else {
            $video = Video::create($data);
        }

        if ($video->sumber === 'instagram' && $video->youtube_id) {
            $meta = $this->unduhMetadataInstagram($video->youtube_id);
            if (empty($video->ringkasan) && !empty($meta['caption'])) {
                $video->update(['ringkasan' => $meta['caption']]);
            }
        }

        return $video;
    }

    public function publish($idVideo, $status)
    {
        return Video::where('id_video', $idVideo)
            ->update([
                'status' => $status
            ]);
    }

    public function load($idVideo)
    {
        return Video::findOrFail($idVideo);
    }

    public function hapus($idVideo)
    {
        $video = $this->load($idVideo);
        return $video->delete();
    }

    public function getPaginatedData($search = '', $perPage = 10)
    {
        return Video::with(['kategori', 'user'])
            ->when(!Auth::user()?->hasRole('Superadmin'), function ($q) {
                $q->where('id_user', Auth::id());
            })
            ->when($search, function ($q) use ($search) {
                $q->where('judul', 'like', '%' . $search . '%');
            })
            ->orderByDesc('id_video')
            ->paginate($perPage);
    }
}
