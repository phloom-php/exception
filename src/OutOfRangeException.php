<?php
namespace Phploom\Exception;

/**
 * (eJinn Generated File, do not edit directly)
 * Exception thrown when an illegal index was requested. This represents errors that should
 * be detected at run time. This is the runtime version of DomainException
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
class OutOfRangeException extends \OutOfRangeException implements \Phploom\Exception\PhploomExceptionInterface
{

    /**
     * For easier access to the error code
     * @var int
     */
    const int ERROR_CODE = 1051;

    /**
     *
     * @see \OutOfRangeException::__construct()
     */
    public function __construct($message = "", $code = 1051, \Throwable $previous = null)
    {
        parent::__construct(...func_get_args());
    }
}