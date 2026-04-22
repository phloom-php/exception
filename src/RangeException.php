<?php
namespace Phploom\Exception;

/**
 * (eJinn Generated File, do not edit directly)
 * Exception thrown to indicate range errors during program execution. Normally this means
 * there was an arithmetic error other than under/overflow. This represents errors that
 * should be detected at run time. This is the runtime version of DomainException.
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
class RangeException extends \RangeException implements \Phploom\Exception\PhploomExceptionInterface
{

    /**
     * For easier access to the error code
     * @var int
     */
    const int ERROR_CODE = 1032;

    /**
     *
     * @see \RangeException::__construct()
     */
    public function __construct($message = "", $code = 1032, \Throwable $previous = null)
    {
        parent::__construct(...func_get_args());
    }
}