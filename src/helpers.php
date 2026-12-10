<?php

/**
 * Framework-level view helpers for Neuron MVC.
 *
 * These are declared in the global namespace and guarded with function_exists()
 * so they coexist with the equivalent CMS helpers when both packages are loaded.
 */

if( !function_exists( 'csrf_token' ) )
{
	/**
	 * Get the current CSRF token, created on first use.
	 *
	 * @return string
	 */
	function csrf_token(): string
	{
		return \Neuron\Mvc\Security\CsrfToken::current();
	}
}

if( !function_exists( 'csrf_field' ) )
{
	/**
	 * Render a hidden CSRF token input for use in HTML forms.
	 *
	 * @return string
	 */
	function csrf_field(): string
	{
		$token = csrf_token();

		return '<input type="hidden" name="csrf_token" value="'
			. htmlspecialchars( $token, ENT_QUOTES )
			. '">';
	}
}
