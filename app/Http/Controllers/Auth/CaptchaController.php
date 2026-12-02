<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CaptchaController extends Controller
{
    /**
     * Generate custom 6-digit distorted CAPTCHA image using PHP GD
     */
    public function generate()
    {
        // 1. Generate 6-digit code
        $code = (string) mt_rand(100000, 999999);
        Session::put('captcha_code', $code);

        // 2. Create image canvas (280x90 px)
        $width = 280;
        $height = 90;
        $image = imagecreatetruecolor($width, $height);

        // 3. Colors
        $bgColor = imagecolorallocate($image, 255, 255, 255); // Pure white
        $textColor = imagecolorallocate($image, 15, 23, 42); // Deep slate navy #0f172a
        $noiseColor1 = imagecolorallocate($image, 203, 213, 225); // Light slate
        $noiseColor2 = imagecolorallocate($image, 148, 163, 184);
        $lineColor = imagecolorallocate($image, 0, 102, 255); // Blue accent

        // Fill background
        imagefill($image, 0, 0, $bgColor);

        // 4. Render digits onto compact temporary canvas then scale up 3.2x for VERY LARGE text
        $tempW = 85;
        $tempH = 22;
        $tempImg = imagecreatetruecolor($tempW, $tempH);
        $tempBg = imagecolorallocate($tempImg, 255, 255, 255);
        $tempText = imagecolorallocate($tempImg, 15, 23, 42);
        imagefill($tempImg, 0, 0, $tempBg);

        // Draw font 5 bold text on temp image
        $charW = 13;
        $startX = 4;
        for ($i = 0; $i < 6; $i++) {
            $char = $code[$i];
            $cx = $startX + ($i * $charW);
            $cy = 3;
            imagestring($tempImg, 5, $cx, $cy, $char, $tempText);
            imagestring($tempImg, 5, $cx + 1, $cy, $char, $tempText);
            imagestring($tempImg, 5, $cx, $cy + 1, $char, $tempText);
        }

        // Scale temp image up to main image (280x90) with high crispness
        imagecopyresampled($image, $tempImg, 0, 0, 0, 0, $width, $height, $tempW, $tempH);
        imagedestroy($tempImg);

        // 5. Add subtle noise dots around background
        for ($i = 0; $i < 40; $i++) {
            $dotColor = ($i % 2 == 0) ? $noiseColor1 : $noiseColor2;
            $dotSize = mt_rand(3, 5);
            imagefilledellipse($image, mt_rand(0, $width), mt_rand(0, $height), $dotSize, $dotSize, $dotColor);
        }

        // 6. Add 2 light security lines
        for ($i = 0; $i < 2; $i++) {
            $x1 = mt_rand(0, 30);
            $y1 = mt_rand(15, $height - 15);
            $x2 = mt_rand($width - 40, $width);
            $y2 = mt_rand(15, $height - 15);
            imagesetthickness($image, 2);
            imageline($image, $x1, $y1, $x2, $y2, $lineColor);
        }

        // 7. Output image buffer
        ob_start();
        imagepng($image);
        $imageData = ob_get_clean();
        imagedestroy($image);

        return response($imageData, 200)
            ->header('Content-Type', 'image/png')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }
}
