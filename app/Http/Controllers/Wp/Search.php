<?php

namespace App\Http\Controllers\Wp;

use App\Http\Controllers\Controller;
use App\Models\Wp\Post\Post;
use Illuminate\Http\Request;

class Search extends Controller
{
    public static function suggestions(\WP_REST_Request $request): \WP_REST_Response
    {
        $term = trim($request['search']);
        if (mb_strlen($term) < 2) {
            return new \WP_REST_Response([]);
        }

        // Opt this secondary query into Relevanssi's normal search and language filters.
        // WordPress uses search_columns when the plugin is inactive.
        $query = new \WP_Query([
            's' => $term,
            'relevanssi' => true,
            'search_columns' => ['post_title', 'post_content'],
            'post_type' => 'post',
            'post_status' => 'publish',
            'has_password' => false,
            'posts_per_page' => 5,
            'no_found_rows' => true,
            'ignore_sticky_posts' => true,
            'update_post_term_cache' => false,
            'update_post_meta_cache' => false,
        ]);

        $hits = [];
        foreach ($query->posts as $post) {
            // A search provider can also return virtual results or protected posts.
            if (!$post instanceof \WP_Post || $post->post_type !== 'post' ||
                $post->post_status !== 'publish' || $post->post_password !== '') {
                continue;
            }
            $hits[] = [
                'id' => $post->ID,
                'title' => html_entity_decode(wp_strip_all_tags($post->post_title), ENT_QUOTES | ENT_HTML5, 'UTF-8') ?: get_the_date('j M Y', $post),
                'url' => get_permalink($post),
                'date' => get_the_date('Y-m-d', $post),
            ];
        }

        return new \WP_REST_Response($hits);
    }

    public function indexSearch()
    {
        return $this->resolveView('generic.search_root');
    }
    public function index()
    {
        $data = [
            'posts' => Post::queriedPosts(),
        ];

        // Let LaraWelP figure out the view file.
        // 'wp.page' is the default view if no matched view found.
        return $this->resolveView('generic.search', $data);
    }
}
