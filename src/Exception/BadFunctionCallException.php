<?php
namespace Phloom\Exception;

/**
 * (eJinn Generated File, do not edit directly)
 * Exception thrown if a callback refers to an undefined function or if some arguments are
 * missing.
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
class BadFunctionCallException extends \BadFunctionCallException implements \Phloom\Exception\PhloomExceptionInterface
{

    /**
     * For easier access to the error code
     * @var int
     */
    const int ERROR_CODE = 1011;

    /**
     *
     * @see \BadFunctionCallException::__construct()
     */
    public function __construct($message = "", $code = 1011, \Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}