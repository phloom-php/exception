<?php
namespace Phloom\Exception;

/**
 * (eJinn Generated File, do not edit directly)
 * Exception thrown if a value does not match with a set of values. Typically, this happens
 * when a function calls another function and expects the return value to be of a certain
 * type or value, not including arithmetic or buffer related errors.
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
class UnexpectedValueException extends \UnexpectedValueException implements \Phloom\Exception\PhloomExceptionInterface
{

    /**
     * For easier access to the error code
     * @var int
     */
    const int ERROR_CODE = 1052;

    /**
     *
     * @see \UnexpectedValueException::__construct()
     */
    public function __construct($message = "", $code = 1052, \Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}