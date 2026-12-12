<?php
namespace Phloom\Exception;

/**
 * (eJinn Generated File, do not edit directly)
 * Error is thrown when the value being set for a class property does not match the
 * property's corresponding declared type Or the argument type being passed to a function
 * does not match its corresponding declared parameter type Or a value being returned from a
 * function does not match the declared function return type.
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
class TypeError extends \TypeError implements \Phloom\Exception\PhloomExceptionInterface
{

    /**
     * For easier access to the error code
     * @var int
     */
    const int ERROR_CODE = 904;

    /**
     *
     * @see \TypeError::__construct()
     */
    public function __construct($message = "", $code = 904, \Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}