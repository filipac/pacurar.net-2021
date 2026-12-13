<?php

namespace App\View;

use WP_Post;

final class Journal
{
    public static function minutes(WP_Post $post): int
    {
        $text = wp_strip_all_tags(strip_shortcodes($post->post_content));
        return max(1, (int) ceil(preg_match_all('/[\p{L}\p{N}]+/u', $text) / 200));
    }

    public static function category(\WP_Term $term): string
    {
        if (str_starts_with($term->slug, 'uncategorized')) {
            return ICL_LANGUAGE_CODE === 'ro' ? 'Diverse' : 'General';
        }

        return $term->name;
    }

    /** Count frames without loading a Jetpack player in every card. */
    public static function slideCount(WP_Post $post): int
    {
        if (!str_contains($post->post_content, 'wp:jetpack/story')) {
            return 0;
        }

        foreach (parse_blocks($post->post_content) as $block) {
            if ($block['blockName'] === 'jetpack/story') {
                return count($block['attrs']['mediaFiles'] ?? []);
            }
        }

        return 0;
    }

    private array $recentCovers = [];

    public function illustration(WP_Post $post): string
    {
        $topics = strtolower($post->post_name);
        $covers = ['desk', 'mountains', 'notebook', 'town', 'books', 'cabin'];
        $name = match (true) {
            (bool) preg_match('/\b(php|laravel|alpine|wordpress|cod|code|linux|mysql|programare)\b/', $topics) => 'desk',
            (bool) preg_match('/\b(travel|vacanta|drum|munte|excursie|express)\b/', $topics) => 'mountains',
            (bool) preg_match('/\b(carte|carti|books|cat|pisic[a-z]*)\b/', $topics) => 'books',
            (bool) preg_match('/\b(craciun|christmas|sarbatori|iarna|winter)\b/', $topics) => 'cabin',
            (bool) preg_match('/\b(permis|oras|masina|city|trafic)\b/', $topics) => 'town',
            default => $covers[crc32($post->ID) % count($covers)],
        };

        // Keep neighboring cards distinct even on a single-topic archive.
        if (in_array($name, $this->recentCovers, true)) {
            $available = array_values(array_diff($covers, $this->recentCovers));
            $name = $available[crc32($post->ID) % count($available)];
        }
        $this->recentCovers = array_slice([...$this->recentCovers, $name], -2);

        return get_stylesheet_directory_uri()."/resources/journal/{$name}.webp";
    }
}
