<?php

namespace Mamarmite\UIDEndpoint\Helpers;

if (!defined('ABSPATH')) {
    die('Invalid request.');
}

class JSONHelper {

    static function render_json(array $entity): void {
        echo \esc_html(self::encode_jsonld($entity));
    }

    //anciennement : , JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    static int $DEFAULT_JSONLD_FLAGS = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT;

    static function encode_jsonld( array $data ): string {
        return \wp_json_encode( $data, self::$DEFAULT_JSONLD_FLAGS );
    }
}
