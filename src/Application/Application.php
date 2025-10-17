<?php
/**
 * The Application
 * @author Dayan Bravo <dayan3847@gmail.com>
 */

namespace Dayan3847\WordPress\Utils\Application;

use DI\Container;
use DI\ContainerBuilder;
use Error;
use Exception;

class Application {

	private static ?Container $container = null;

	/**
	 * @throws Exception
	 */
	public static function get_container(): Container {
		if (null === self::$container) self::$container = (new ContainerBuilder())->build();

		return self::$container;
	}

	public static function run(string $class, string $admin_notices = ''): void {
		if (!class_exists($class)) throw new Error('Invalid Initializer');
		try {
			self::get_container()->get($class);
		} catch (Exception $e) {
			error_log($e->getMessage());
			if (!empty($admin_notices)) add_action('admin_notices', function () use ($admin_notices): void { echo "<div class=\"notice notice-error\"><p>$admin_notices</p></div>"; });
		}
	}
}
