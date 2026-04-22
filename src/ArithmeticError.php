<?php
namespace Phploom\Exception;

/**
 * (eJinn Generated File, do not edit directly)
 * Error is thrown when an error occurs while performing mathematical operations. These
 * errors include attempting to perform a bitshift by a negative amount, and any call to
 * intdiv() that would result in a value outside the possible bounds of an int.
 * 
 * @author ArtisticPhoenix
 * @package phploom
 * @subpackage phploom/exception
 * @link https://github.com/ArtisticPhoenix/eJinn/issues
 * @version 3.0.0
 * @license For license information please view the LICENSE file included with this source code.
 * @eJinn:buildVersion 2.1.0
 * @eJinn:buildTime 1776827378.7868
 */
class ArithmeticError extends \ArithmeticError implements \Phploom\Exception\PhploomExceptionInterface
{

    /**
     * For easier access to the error code
     * @var int
     */
    const int ERROR_CODE = 901;

    /**
     *
     * @see \ArithmeticError::__construct()
     */
    public function __construct($message = "", $code = 901, \Throwable $previous = null)
    {
        parent::__construct(...func_get_args());
    }
}