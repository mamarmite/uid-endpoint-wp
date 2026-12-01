<?php

namespace Mamarmite\UIDEndpoint\Helpers;


use Mamarmite\UIDEndpoint\Adapters\AdapterFactory;

if (!defined('ABSPATH')) {
    die('Invalid request.');
}

class PostHelper {

    public static function is_public_entity( \WP_Post $post ): bool {
        return $post->post_status === 'publish'
            && $post->post_password === '';
    }
}
