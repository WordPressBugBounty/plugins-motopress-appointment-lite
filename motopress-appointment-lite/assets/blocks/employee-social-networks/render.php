<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @var array $attributes Block attributes.
 * @var string $content Block default content.
 * @var \WP_Block $block Block instance.
 */
// phpcs:ignore
echo mpapp()->blockRenderer()->renderEmployeeSocialNetworks( $attributes, $content );
