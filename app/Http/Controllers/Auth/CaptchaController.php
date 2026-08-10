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

        // 2. Create image canvas (240x80 px)
        $width = 240;
        $height = 80;
        $image = imagecreatetruecolor($width, $height);

        // 3. Colors
        $bgColor = imagecolorallocate($image, 255, 255, 255); // White background
        $textColor = imagecolorallocate($image, 107, 17, 53); // Dark burgundy/purple
        $noiseColor1 = imagecolorallocate($image, 180, 80, 120);
        $noiseColor2 = imagecolorallocate($image, 210, 130, 160);
        $lineColor = imagecolorallocate($image, 120, 20, 60);

        // Fill background
        imagefill($image, 0, 0, $bgColor);

        // 4. Render digits onto temporary canvas then scale up 2.2x for BIG font
        $tempW = 120;
        $tempH = 36;
        $tempImg = imagecreatetruecolor($tempW, $tempH);
        $tempBg = imagecolorallocate($tempImg, 255, 255, 255);
        $tempText = imagecolorallocate($tempImg, 107, 17, 53);
        imagefill($tempImg, 0, 0, $tempBg);

        // Draw font 5 bold text on temp image
        $charW = 18;
        $startX = 6;
        for ($i = 0; $i < 6; $i++) {
            $char = $code[$i];
            $cx = $startX + ($i * $charW) + mt_rand(-1, 1);
            $cy = 8 + mt_rand(-3, 3);
            imagestring($tempImg, 5, $cx, $cy, $char, $tempText);
            imagestring($tempImg, 5, $cx + 1, $cy, $char, $tempText);
            imagestring($tempImg, 5, $cx, $cy + 1, $char, $tempText);
        }

        // Scale temp image up to main image (240x80)
        imagecopyresampled($image, $tempImg, 0, 0, 0, 0, $width, $height, $tempW, $tempH);
        imagedestroy($tempImg);

        // 5. Add random noise dots over the scaled image
        for ($i = 0; $i < 90; $i++) {
            $dotColor = ($i % 2 == 0) ? $noiseColor1 : $noiseColor2;
            $dotSize = mt_rand(3, 7);
            imagefilledellipse($image, mt_rand(0, $width), mt_rand(0, $height), $dotSize, $dotSize, $dotColor);
        }

        // 6. Add wavy noise lines over text
        for ($i = 0; $i < 3; $i++) {
            $x1 = mt_rand(0, 30);
            $y1 = mt_rand(10, $height - 10);
            $x2 = mt_rand($width - 40, $width);
            $y2 = mt_rand(10, $height - 10);
            imagesetthickness($image, mt_rand(2, 3));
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
