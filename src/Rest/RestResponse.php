<?php
/**
 * The Rest Response
 * @author Dayan Bravo <dayan3847@gmail.com>
 */

declare(strict_types=1);

namespace Dayan3847\WordPress\Utils\Rest;

use Dayan3847\WordPress\Utils\Execution\Execution;
use WP_REST_Request;
use WP_REST_Response;

class RestResponse extends WP_REST_Response {

	/**
	 * Constructor
	 *
	 * @param array                $data
	 * @param int                  $start_time The start time in milliseconds.
	 * @param WP_REST_Request|null $request    The request object.
	 * @param int                  $status     The response status code (Default 200).
	 * @param array                $headers    The response headers (Default empty array).
	 * @param bool                 $success    The response success (Default true).
	 * @param string               $message    The response message (Default empty string).
	 */
	public function __construct(
		array            $data,
		int              $start_time = -1,
		?WP_REST_Request $request = null,
		int              $status = 200,
		array            $headers = [],
		bool             $success = true,
		string           $message = ''
	) {
		$response_data = ['success' => $success];
		if (!empty($data)) $response_data['data'] = $data;
		$response_data['message'] = '' !== $message ? $message : __('Success', 'dayan3847');
		if (boolval(current_user_can('administrator')) || boolval(current_user_can('dayan3847_cap_see_technical'))) {
			$technical  = ['exe' => Execution::get_id()];
			$extra_data = Execution::get_extra_data();
			if (!empty($extra_data)) $technical['extra_data'] = $extra_data;
			$technical['user'] = wp_get_current_user()->user_login;
			$logs              = Execution::get_logs();
			if (!empty($logs)) $technical['logs'] = $logs;
			$technical['blog'] = get_current_blog_id();
			if (null !== $request) {
				$technical['request'] = [
					'method' => $request->get_method(),
					'path'   => $request->get_route(),
					'params' => $request->get_params(),
				];
			}
			if (-1 !== $start_time) {
				$end_time           = time();
				$technical['times'] = [
					'start' => $start_time,
					'end'   => $end_time,
					'delay' => $end_time - $start_time,
				];
			}
			$response_data['technical'] = $technical;
		}

		parent::__construct(
			$response_data,
			$status,
			$headers
		);
	}

	/**
	 * Set Message
	 *
	 * @param string $message The message.
	 *
	 * @return self
	 */
	public function updateMessage(string $message): self {
		$this->data['message'] = $message;

		return $this;
	}
}
