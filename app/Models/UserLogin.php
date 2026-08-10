<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Http;

class UserLogin extends Model
{
    protected $table = 'user_logins';

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'ip_address',
        'user_agent',
        'browser',
        'platform',
        'location',
        'city',
        'region',
        'country',
        'isp',
        'status',
        'login_at',
    ];

    protected $casts = [
        'login_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Helper to record login attempts with geolocation details.
     */
    public static function record($userOrEmail, bool $isSuccess, string $ipAddress, ?string $userAgent): self
    {
        $userId = null;
        $name = null;
        $email = null;

        if ($userOrEmail instanceof User) {
            $userId = $userOrEmail->id;
            $name = $userOrEmail->name;
            $email = $userOrEmail->email;
        } else {
            $email = (string) $userOrEmail;
            $existingUser = User::where('email', $email)->first();
            if ($existingUser) {
                $userId = $existingUser->id;
                $name = $existingUser->name;
            }
        }

        // Parse User Agent for Browser & OS
        $parsedAgent = static::parseUserAgent($userAgent);

        // Fetch IP Geolocation
        $geo = static::fetchIpGeo($ipAddress);

        return static::create([
            'user_id'    => $userId,
            'name'       => $name ?: ($email ?: 'Pengunjung'),
            'email'      => $email,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'browser'    => $parsedAgent['browser'],
            'platform'   => $parsedAgent['platform'],
            'location'   => $geo['location'],
            'city'       => $geo['city'],
            'region'     => $geo['region'],
            'country'    => $geo['country'],
            'isp'        => $geo['isp'],
            'status'     => $isSuccess ? 'Sukses' : 'Gagal',
            'login_at'   => now(),
        ]);
    }

    /**
     * Simple User Agent parser for Browser & OS Platform.
     */
    public static function parseUserAgent(?string $agent): array
    {
        if (empty($agent)) {
            return ['browser' => 'Unknown', 'platform' => 'Unknown OS'];
        }

        $platform = 'Unknown OS';
        if (preg_match('/windows nt 10/i', $agent)) $platform = 'Windows 10/11';
        elseif (preg_match('/windows nt 6.3/i', $agent)) $platform = 'Windows 8.1';
        elseif (preg_match('/windows nt 6.1/i', $agent)) $platform = 'Windows 7';
        elseif (preg_match('/mac os x/i', $agent)) $platform = 'macOS';
        elseif (preg_match('/android/i', $agent)) $platform = 'Android';
        elseif (preg_match('/iphone|ipad|ipod/i', $agent)) $platform = 'iOS';
        elseif (preg_match('/linux/i', $agent)) $platform = 'Linux';

        $browser = 'Unknown Browser';
        if (preg_match('/edg/i', $agent)) $browser = 'Edge';
        elseif (preg_match('/chrome/i', $agent)) $browser = 'Chrome';
        elseif (preg_match('/firefox/i', $agent)) $browser = 'Firefox';
        elseif (preg_match('/safari/i', $agent)) $browser = 'Safari';
        elseif (preg_match('/opera|opr/i', $agent)) $browser = 'Opera';

        return [
            'browser'  => $browser,
            'platform' => $platform,
        ];
    }

    /**
     * Fetch IP Geolocation info using ip-api.com API.
     */
    public static function fetchIpGeo(string $ip): array
    {
        $default = [
            'location' => 'Lokal / Private Network',
            'city'     => 'Localhost',
            'region'   => 'Localhost',
            'country'  => 'Indonesia',
            'isp'      => 'Localhost',
        ];

        if ($ip === '127.0.0.1' || $ip === '::1' || str_starts_with($ip, '192.168.') || str_starts_with($ip, '10.')) {
            return $default;
        }

        try {
            $response = Http::timeout(3)->get("http://ip-api.com/json/{$ip}?fields=status,country,regionName,city,isp");
            if ($response->successful() && $response->json('status') === 'success') {
                $data = $response->json();
                $city = $data['city'] ?? '';
                $region = $data['regionName'] ?? '';
                $country = $data['country'] ?? '';
                $isp = $data['isp'] ?? '';

                $locParts = array_filter([$city, $region, $country]);
                $location = !empty($locParts) ? implode(', ', $locParts) : 'Tidak Diketahui';

                return [
                    'location' => $location,
                    'city'     => $city,
                    'region'   => $region,
                    'country'  => $country,
                    'isp'      => $isp,
                ];
            }
        } catch (\Exception $e) {
            // Fallback gracefully
        }

        return [
            'location' => 'Tidak Diketahui',
            'city'     => '-',
            'region'   => '-',
            'country'  => '-',
            'isp'      => '-',
        ];
    }
}
