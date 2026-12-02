<?php

namespace MotoPress\Appointment\Gutenberg;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @since 1.3
 */
class Init {


	public function __construct() {

		if ( mpa_wordpress_at_least( '5.8' ) ) {
			add_filter( 'block_categories_all', array( $this, 'registerBlockCategories' ) );
		} else {
			add_filter( 'block_categories', array( $this, 'registerBlockCategories' ) );
		}

		if ( mpa_wordpress_at_least( '6.9' ) ) {
			add_action( 'enqueue_block_assets', array( $this, 'enqueueBlockAssets' ) );
			$this->registerBlocks();
		} else {
			add_action( 'enqueue_block_editor_assets', array( $this, 'enqueueBlockEditorAssets_WP_before_6_9' ) );
			$this->includeBlocks_WP_before_6_9();
		}
	}

	public function registerBlockCategories( $categories ) {

		return array_merge(
			$categories,
			array(
				array(
					'slug'  => 'mpa-gutenberg-blocks',
					'title' => mpapp()->getName(),
				),
			)
		);
	}

	/**
	 * Register a block types using the metadata stored in the block.json files.
	 */
	private function registerBlocks() {

		$blocks = array(
			'appointment-form',
			'employee-additional-information',
			'employee-contacts',
			'employee-content',
			'employee-image',
			'employee-schedule',
			'employee-services-list',
			'employees-list',
			'employee-social-networks',
			'employee-title',
			'locations-list',
			'service-categories',
			'services-list',
		);

		foreach ( $blocks as $block ) {
			$blockDir = mpapp()->getPluginPath( 'assets/blocks/' . $block );
			if ( file_exists( $blockDir . '/block.json' ) ) {
				register_block_type( $blockDir );
			}
		}
	}

	/**
	 * Enqueue editor-only styles and shared block data.
	 */
	public function enqueueBlockAssets() {

		if ( ! is_admin() ) {
			return;
		}

		mpapp()->assets()->initAssets();
		mpapp()->assets()->enqueueScript( 'flatpickr' );

		mpapp()->assets()->enqueueStyle( 'mpa-gutenberg-blocks' );
	}

	public function includeBlocks_WP_before_6_9() {
		new Blocks\AppointmentFormBlock();
		new Blocks\EmployeesListBlock();
		new Blocks\LocationsListBlock();
		new Blocks\ServiceCategoriesBlock();
		new Blocks\ServiceListBlock();
		new Blocks\EmployeeImageBlock();
		new Blocks\EmployeeTitleBlock();
		new Blocks\EmployeeServicesListBlock();
		new Blocks\EmployeeScheduleBlock();
		new Blocks\EmployeeContentBlock();
		new Blocks\EmployeeContactsBlock();
		new Blocks\EmployeeSocialNetworksBlock();
		new Blocks\EmployeeAdditionalInfoBlock();
	}

	public function enqueueBlockEditorAssets_WP_before_6_9() {

		$unselectedId = array( 0 => esc_html__( '— Unselected —', 'motopress-appointment' ) );

		// Enqueue the bundled block JS file
		wp_enqueue_script( 'mpa-gutenberg-blocks' );

		wp_localize_script(
			'mpa-gutenberg-blocks',
			'MotoPress_Appointment',
			apply_filters(
				'mpa_gutenberg_blocks_localize_data',
				array(
					'get' => array(
						'service_categories' => $unselectedId + mpa_get_service_categories(),
						'services'           => $unselectedId + mpa_get_services(),
						'locations'          => $unselectedId + mpa_get_locations(),
						'employees'          => $unselectedId + mpa_get_employees(),
					),
				)
			)
		);

		wp_enqueue_style( 'mpa-gutenberg-blocks' );
	}
}
