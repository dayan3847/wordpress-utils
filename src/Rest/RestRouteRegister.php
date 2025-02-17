<?php
/**
* The Rest Route Register
* @author Dayan Bravo <dayan3847@gmail.com>
*/

declare(strict_types=1);

namespace Dayan3847\WordPress\Utils\Rest;

use Exception;
use Dayan3847\WordPress\Utils\Exceptions\ExceptionResponse;
use WP_REST_Request;
use WP_REST_Response;

abstract class RestRouteRegister {
	
	/**
	* @param callable|string $permission_callback
	*/
	public static function register_rest_route(
		string   $route_namespace,
		string   $route,
		string   $methods,
		callable $callback,
		array    $body = [],
		$permission_callback = '',
		bool     $override = false
		): void {
			$args = [
				'methods'  => $methods,
				'callback' => static function (WP_REST_Request $request) use ($callback): WP_REST_Response {
					$st = time();
					if (!is_callable($callback)) {
						return new RestResponseError([], $st, $request, 500, [], false, __('Internal Server Error', 'dayan3847'));
					}
					try {
						$headers = [];
						$message = '';
						// $data    = call_user_func($callback, $request, $headers, $message);
						$data    = call_user_func_array($callback, [$request, &$headers, &$message]);
						// $data = call_user_func_array($callback, ['request' => $request, 'headers' => &$headers, 'message' => &$message]); // phpcs:ignore
						
						if (!is_array($data)) {
							return new RestResponseError([], $st, $request, 500, [], false, __('Internal Server Error', 'dayan3847'));
						}
						
						return new RestResponse(
							$data,
							$st,
							$request,
							200,
							$headers,
							true,
							$message
						);
					} catch (Exception $e) {
						$msg = $e instanceof ExceptionResponse ? $e->getMessage() : __('Internal Server Error', 'dayan3847');
						
						return new RestResponseError(
							[],
							$st,
							$request,
							400,
							[],
							false,
							$msg
						);
					}
				},
			];
			
			if (empty($permission_callback)) {
				$args['permission_callback'] = '__return_true';
			} elseif (is_string($permission_callback)) {
				$args['permission_callback'] = match ($permission_callback) {
					'is_super_admin'    => static fn(): bool => boolval(is_super_admin()),
					'is_admin'          => static fn(): bool => boolval(current_user_can('administrator')),
					'is_user_logged_in' => static fn(): bool => boolval(is_user_logged_in()),
					default             => static fn(): bool => boolval(current_user_can($permission_callback)),
				};
			} elseif (is_callable($permission_callback)) {
				$args['permission_callback'] = $permission_callback;
			} else {
				$args['permission_callback'] = '__return_false';
			}
			
			if (!empty($body)) $args['args'] = $body;
			register_rest_route(
				$route_namespace,
				$route,
				$args,
				$override
			);
		}
	}
	