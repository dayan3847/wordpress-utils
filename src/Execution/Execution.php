<?php
/**
* The Application Execution
* @author Dayan Bravo <dayan3847@gmail.com>
*/

declare(strict_types=1);

namespace Dayan3847\WordPress\Utils\Execution;

abstract class Execution {
	
	/**
	* Execution ID
	*/
	private static string $id = '';
	
	/**
	* Extra Data
	* @var array[] extra data json array
	*/
	private static array $extra_data = [];
	
	/**
	* Execution Logs
	* @var array[] log json array
	*/
	private static array $logs = [];
	
	/**
	* Get the Execution ID
	*/
	public static function get_id(): string {
		if (empty(self::$id)) self::$id = self::generateUuid4();
		
		return self::$id;
	}
	
	/**
	* Generate a random UUID (version 4).
	* @return string UUID.
	* @see   wp_generate_uuid4() https://developer.wordpress.org/reference/functions/wp_generate_uuid4/
	*/
	public static function generateUuid4(string $prefix = 'yomiclick_exe_'): string {
		$uuid4 = sprintf(
			'%04x%04x_%04x_%04x_%04x_%04x%04x%04x',
			mt_rand(0, 0xffff),
			mt_rand(0, 0xffff),
			mt_rand(0, 0xffff),
			mt_rand(0, 0x0fff) | 0x4000,
			mt_rand(0, 0x3fff) | 0x8000,
			mt_rand(0, 0xffff),
			mt_rand(0, 0xffff),
			mt_rand(0, 0xffff)
		);
		
		return "$prefix$uuid4";
	}
	
	/**
	* Get the Execution Logs
	* @return array[] log json array
	*/
	public static function get_logs(): array {
		return self::$logs;
	}
	
	/**
	* Add an Execution Log
	*
	* @param array $log The log to add.
	*/
	public static function add_log(array $log): void {
		$full_log = [
			'exe'  => self::get_id(),
			'log'  => $log,
			'time' => time(),
		];
		if (!empty($log)) self::$logs[] = $full_log;
	}
	
	/**
	* Get the Extra Data
	* @return array[] extra data json array
	*/
	public static function get_extra_data(): array {
		return self::$extra_data;
	}
	
	/**
	* Add Extra Data
	*
	* @param array $data The data to add.
	*/
	public static function add_extra_data(array $data): void {
		if (!empty($data)) self::$extra_data[] = $data;
	}
}
