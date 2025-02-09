<?php
/**
 * The Rest Response Error
 * @author Dayan Bravo <dayan3847@gmail.com>
 */

declare(strict_types=1);

namespace Dayan3847\WordPress\Utils\Rest;

use WP_REST_Request;

class RestResponseError extends RestResponse {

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
		array            $data = [],
		int              $start_time = -1,
		?WP_REST_Request $request = null,
		int              $status = 400,
		array            $headers = [],
		bool             $success = false,
		string           $message = ''
	) {

		parent::__construct(
			$data,
			$start_time,
			$request,
			$status,
			$headers,
			$success,
			'' !== $message ? $message : __('Error', 'dayan3847'),
		);
	}
}
