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

    /**
     * Extract clean non-empty text lines from either legacy newline text or Summernote HTML.
     */
    public static function lines(?string $content): array
    {
        if (empty($content)) {
            return [];
        }

        // Convert block endings and line breaks to newline before stripping tags
        $normalized = preg_replace('#<\s*br\s*/?\s*>#i', "\n", $content);
        $normalized = preg_replace('#</\s*(p|li|div|tr|h[1-6])\s*>#i', "\n", $normalized);
        $plain = html_entity_decode(strip_tags($normalized), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        $lines = preg_split('/\r\n|\r|\n/', $plain) ?: [];
        $result = [];
        foreach ($lines as $line) {
            // Normalize non-breaking spaces and trim
            $clean = trim(preg_replace('/[\x{00A0}\s]+/u', ' ', $line));
            if ($clean !== '') {
                $result[] = $clean;
            }
        }
        return $result;
    }
}
