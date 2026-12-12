<?php
namespace Phloom\Exception;

/**
 * (eJinn Generated File, do not edit directly)
 * Exception thrown if a value is not a valid key. This represents errors that should be
 * detected at run time.
 * 
 * @author ArtisticPhoenix
 * @package phloom
 * @subpackage phloom/exception
 * @link https://github.com/ArtisticPhoenix/eJinn/issues
 * @version 3.0.0
 * @license For license information please view the LICENSE file included with this source code.
 * @eJinn:buildVersion 2.1.0
 * @eJinn:buildTime 1797098817.0227
 */
class OutOfBoundsException extends \OutOfBoundsException implements \Phloom\Exception\PhloomExceptionInterface
{

    /**
     * For easier access to the error code
     * @var int
     */
    const int ERROR_CODE = 1012;

    /**
     *
     * @see \OutOfBoundsException::__construct()
     */
    public function __construct($message = "", $code = 1012, \Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}