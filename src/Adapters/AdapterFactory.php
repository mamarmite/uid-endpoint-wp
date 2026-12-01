<?php
namespace Mamarmite\UIDEndpoint\Adapters;

use Mamarmite\UIDEndpoint\Helpers\PostHelper;

if (!defined('ABSPATH')) {
    die('Invalid request.');
}

/**
 * Class AdapterFactory
 * Factory to create appropriate adapters
 */
class AdapterFactory
{
    protected static array $adapters = [
        'organization' => OrganizationAdapter::class,
        'artiste' => ArtistAdapter::class,
        'place' => PlaceAdapter::class,
        'event' => EventAdapter::class,
        'programmation' => EventAdapter::class,
        'creative_work' => CreativeWorkAdapter::class,
        'production' => CreativeWorkAdapter::class,
    ];

    /**
     * Create adapter for given post type
     *
     * @param string $postType
     * @return SchemaAdapterInterface
     */
    public static function create(\WP_Post $post): SchemaAdapterInterface|null
    {
        $postType = strtolower($post->post_type);

        if (self::is_public_and_supported_entity($post)) {
            $adapterClass = self::$adapters[$postType];
            return new $adapterClass($post);
        }
        return null;
    }

    public static function transform(\WP_Post $post): array
    {
        $schemaAdapter = self::create($post);
        return $schemaAdapter->transform();
    }

    /**
     * Check if target post is supported in current implementation.
     * @param \WP_Post $post
     * @return bool
     */
    public static function is_supported(\WP_Post $post): bool {
        if ($post AND $post->post_type) {
            return array_key_exists($post->post_type, static::$adapters);
        }
        return false;
    }


    public static function is_public_and_supported_entity( \WP_Post $post ): bool {
        return PostHelper::is_public_entity($post)
            && self::is_supported( $post );
    }

    public static function get_supported_post_type(): array {
        return array_keys(static::$adapters);
    }

    /**
     * Register custom adapter
     *
     * @param string $postType
     * @param string $adapterClass
     */
    public static function register(string $postType, string $adapterClass): void
    {
        self::$adapters[strtolower($postType)] = $adapterClass;
    }

}
