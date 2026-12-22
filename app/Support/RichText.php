<?php

namespace App\Support;

class RichText
{
    public static function render(?string $content): string
    {
        if (empty($content)) {
            return '';
        }

        // Legacy plain text (no HTML tags)
        if (!preg_match('/<[a-z][\s\S]*>/i', $content)) {
            return nl2br(e($content));
        }

        // Sanitize dangerous tags and attributes while keeping rich article formatting & images
        $clean = preg_replace('#<(script|style|object|embed|applet|form)[^>]*>.*?</\1>#is', '', $content);
        $clean = preg_replace('#<(script|style|object|embed|applet|form|input|button|textarea|select)[^>]*\/?>#is', '', $clean);

        // Allow iframes only from YouTube / YouTube-nocookie
        $clean = preg_replace_callback('#<iframe[^>]*>.*?</iframe>#is', function ($m) {
            if (preg_match('#src=["\']https?://(www\.)?(youtube\.com|youtube-nocookie\.com)/embed/[^"\']+["\']#i', $m[0])) {
                return $m[0];
            }
            return '';
        }, $clean);

        // Strip inline JS event handlers (onclick, onerror, onload, etc.)
        $clean = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean);

        // Neutralize javascript: URLs
        $clean = preg_replace('/(href|src)\s*=\s*(["\'])\s*javascript:[^"\']*\2/i', '$1=$2#$2', $clean);

        return $clean;
    }

    public static function plain(?string $content, int $limit = 0): string
    {
        $text = trim(html_entity_decode(strip_tags((string) $content), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        return $limit > 0 ? \Illuminate\Support\Str::limit($text, $limit) : $text;
    }
}
