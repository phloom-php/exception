<?php
namespace Phploom\Exception;

/**
 * (eJinn Generated File, do not edit directly)
 * Exception thrown when performing an invalid operation on an empty container, such as
 * removing an element.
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
class UnderflowException extends \UnderflowException implements \Phploom\Exception\PhploomExceptionInterface
{

    /**
     * For easier access to the error code
     * @var int
     */
    const int ERROR_CODE = 1042;

    /**
     *
     * @see \UnderflowException::__construct()
     */
    public function __construct($message = "", $code = 1042, \Throwable $previous = null)
    {
        parent::__construct(...func_get_args());
    }
}