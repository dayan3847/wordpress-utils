<?php
/**
* The Exception Response
* This class is used to show error messages in the API response
* @author Dayan Bravo <dayan3847@gmail.com>
*/

declare(strict_types=1);

namespace Dayan3847\WordPress\Utils\Exceptions;

use Exception;
use Dayan3847\WordPress\Utils\Execution\Execution;

class ExceptionResponse extends Exception {
	
	public function __construct(string $message) {
		parent::__construct($message);
		Execution::add_log([
			'type' => 'error',
			'class' => ExceptionResponse::class,
			'message' => $message
		]);
	}
}
