<?php

namespace MotoPress\Appointment\Gutenberg;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class BlockRenderer {

	public function transformAttributes( array $attributes ): array {
		if ( isset( $attributes['anchor'] ) ) {
			$attributes['html_id'] = $attributes['anchor'];
			unset( $attributes['anchor'] );
		}

		if ( isset( $attributes['className'] ) ) {
			$attributes['html_class'] = $attributes['className'];
			unset( $attributes['className'] );
		}

		return $attributes;
	}

	public function renderAppointmentForm( array $attributes, string $content = '' ): string {
		return mpa_shortcodes()->appointmentForm()->render( $this->transformAttributes( $attributes ), $content );
	}

	public function renderServicesList( array $attributes, string $content = '' ): string {
		return mpa_shortcodes()->servicesList()->render( $this->transformAttributes( $attributes ), $content );
	}

	public function renderLocationsList( array $attributes, string $content = '' ): string {
		return mpa_shortcodes()->locationsList()->render( $this->transformAttributes( $attributes ), $content );
	}

	public function renderEmployeesList( array $attributes, string $content = '' ): string {
		return mpa_shortcodes()->employeesList()->render( $this->transformAttributes( $attributes ), $content );
	}

	public function renderServiceCategories( array $attributes, string $content = '' ): string {
		return mpa_shortcodes()->serviceCategories()->render( $this->transformAttributes( $attributes ), $content );
	}

	public function renderEmployeeImage( array $attributes, string $content = '' ): string {
		return mpa_shortcodes()->employeeImage()->render( $this->transformAttributes( $attributes ), $content );
	}

	public function renderEmployeeTitle( array $attributes, string $content = '' ): string {
		return mpa_shortcodes()->employeeTitle()->render( $this->transformAttributes( $attributes ), $content );
	}

	public function renderEmployeeServicesList( array $attributes, string $content = '' ): string {
		return mpa_shortcodes()->employeeServiceList()->render( $this->transformAttributes( $attributes ), $content );
	}

	public function renderEmployeeSchedule( array $attributes, string $content = '' ): string {
		return mpa_shortcodes()->employeeSchedule()->render( $this->transformAttributes( $attributes ), $content );
	}

	public function renderEmployeeContent( array $attributes, string $content = '' ): string {
		return mpa_shortcodes()->employeeContent()->render( $this->transformAttributes( $attributes ), $content );
	}

	public function renderEmployeeContacts( array $attributes, string $content = '' ): string {
		return mpa_shortcodes()->employeeContacts()->render( $this->transformAttributes( $attributes ), $content );
	}

	public function renderEmployeeSocialNetworks( array $attributes, string $content = '' ): string {
		return mpa_shortcodes()->employeeSocialNetworks()->render( $this->transformAttributes( $attributes ), $content );
	}

	public function renderEmployeeAdditionalInfo( array $attributes, string $content = '' ): string {
		return mpa_shortcodes()->employeeAdditionalInfo()->render( $this->transformAttributes( $attributes ), $content );
	}
}
