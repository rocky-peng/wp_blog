<?php

namespace core_next;
class Config {
	static $theme_dir;
	static $theme_url;
	static $theme_name;
	static $theme_version;
	static $theme_version_name;
	static $static_url;
	static $js_url;
	static $css_url;
	static $img_url;
	static $lib_url;
	static $set_name;
	static $expand_set_name;
	static $new_set_name;
	static $auth_url;
	static $theme_info_url;
	static $theme_info_url0;
	static $theme_info_url1;
	static $is_development;
	static $child_theme_url;
	static $child_theme_path;
	static $avatar_path;
	static $avatar_url;

	static function init() {
		self::$theme_name = 'core_next';
		self::$theme_dir  = get_template_directory();
		self::$theme_url  = get_template_directory_uri();
		if ( is_ssl() ) {
			self::$theme_url = str_replace( 'http://', 'https://', get_template_directory_uri() );
		}
		self::$static_url         = self::$theme_url . '/static';
		self::$js_url             = self::$static_url . '/js';
		self::$css_url            = self::$static_url . '/css';
		self::$lib_url            = self::$static_url . '/lib';
		self::$img_url            = self::$static_url . '/img';
		self::$theme_version      = 114;
		self::$theme_version_name = '1.7.9.2';
		self::$set_name           = 'core_next_set';
		self::$expand_set_name    = 'core_next_set_expand';
		self::$new_set_name       = 'core_next_new_set';
		self::$auth_url           = 'https://proxy.lovestu.justdopay.top/th/core-next/set.php';
		self::$auth_url           = 'https://proxy.lovestu.justdopay.top/th/core-next/set.php';
		self::$theme_info_url     = 'https://proxy.lovestu.justdopay.top/theme/corenext';
		self::$child_theme_url    = get_stylesheet_directory_uri();
		self::$child_theme_path   = get_stylesheet_directory();
		self::$is_development = false;
		$root_dir                 = wp_normalize_path( ABSPATH );
		$root_url                 = get_bloginfo( 'url' );
		self::$avatar_path        = $root_dir . '/wp-content/uploads/core_next_avatar';
		self::$avatar_url         = $root_url . '/wp-content/uploads/core_next_avatar';
		ini_set( 'display_errors', 0 );
	}
}

Config::init();
