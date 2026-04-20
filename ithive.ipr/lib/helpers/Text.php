<?php

namespace IPR\Helpers;

class Text
{
    /**
     * Wrap links in text with html tag "a".
     *
     * @param string $text
     * @return string
     */
    public static function replaceLinksToHtml(string $text): string
    {
        return preg_replace(
            '/(http:\/\/|https:\/\/)?(www)?([\da-z\.-]+)\.([a-z\.]+)([\/\w\.-\?\%\&]*)?/i',
            '<a href="\1\2\3.\4$5">\\2\\3.\\4</a>',
            $text
        );
    }
}