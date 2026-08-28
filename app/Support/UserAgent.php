<?php

namespace App\Support;

/**
 * Lightweight User-Agent parser — replaces the abandoned jenssegers/agent.
 * Provides basic browser, platform and device string detection for activity logs.
 */
class UserAgent
{
    private string $ua;

    public function __construct(string $userAgent = '')
    {
        $this->ua = $userAgent ?: ($_SERVER['HTTP_USER_AGENT'] ?? '');
    }

    public function browser(): string
    {
        $ua = $this->ua;

        if (str_contains($ua, 'Edg/') || str_contains($ua, 'EdgA/'))  return 'Edge';
        if (str_contains($ua, 'OPR/') || str_contains($ua, 'Opera'))   return 'Opera';
        if (str_contains($ua, 'Chrome'))                                return 'Chrome';
        if (str_contains($ua, 'Firefox'))                               return 'Firefox';
        if (str_contains($ua, 'Safari'))                                return 'Safari';
        if (str_contains($ua, 'MSIE') || str_contains($ua, 'Trident')) return 'Internet Explorer';

        return 'Unknown';
    }

    public function platform(): string
    {
        $ua = $this->ua;

        if (str_contains($ua, 'Android'))    return 'Android';
        if (str_contains($ua, 'iPhone') || str_contains($ua, 'iPad')) return 'iOS';
        if (str_contains($ua, 'Windows'))    return 'Windows';
        if (str_contains($ua, 'Macintosh'))  return 'macOS';
        if (str_contains($ua, 'Linux'))      return 'Linux';

        return 'Unknown';
    }

    public function device(): string
    {
        $ua = $this->ua;

        if (str_contains($ua, 'iPhone'))  return 'iPhone';
        if (str_contains($ua, 'iPad'))    return 'iPad';
        if (str_contains($ua, 'Android') && str_contains($ua, 'Mobile')) return 'Android Phone';
        if (str_contains($ua, 'Android')) return 'Android Tablet';

        return 'Desktop';
    }
}
