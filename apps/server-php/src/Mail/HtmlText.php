<?php

declare(strict_types=1);

namespace Fma\Mail;

/** Readable plain text of an HTML-only mail (list snippet, quoted replies). Not a sanitizer. */
final class HtmlText
{
    private const BLOCK_TAGS = 'address|article|aside|blockquote|br|center|dd|div|dl|dt|figcaption|figure|footer|form|h[1-6]|header|hr|li|main|nav|ol|p|pre|section|table|tbody|tfoot|thead|title|tr|ul';

    public static function toText(string $html): string
    {
        $html = self::replace('#<(style|script)\b[^>]*>.*?</\1>#is', '', $html);
        // Line breaks in the source mean nothing in HTML; block tags do.
        $html = self::replace('#[ \t\r\n\f]+#', ' ', $html);
        $html = self::replace('#</?(?:' . self::BLOCK_TAGS . ')\b[^>]*>#i', "\n", $html);
        $html = self::replace('#</?t[dh]\b[^>]*>#i', ' ', $html);
        $text = html_entity_decode(strip_tags($html), \ENT_QUOTES | \ENT_HTML5, 'UTF-8');
        $text = self::replace('# {2,}#', ' ', $text);
        $text = self::replace('# ?\n ?#', "\n", $text);

        return trim(self::replace('#\n{3,}#', "\n\n", $text));
    }

    /** Keeps the input if PCRE gives up (e.g. backtrack limit on a huge mail). */
    private static function replace(string $pattern, string $replacement, string $subject): string
    {
        return preg_replace($pattern, $replacement, $subject) ?? $subject;
    }
}
