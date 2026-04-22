<?php
namespace Phploom\Exception;

/**
 * (eJinn Generated File, do not edit directly)
 * Exception thrown if a value does not adhere to a defined valid data domain. This
 * represents errors that should be detected at compile time.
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
class DomainException extends \DomainException implements \Phploom\Exception\PhploomExceptionInterface
{

    /**
     * For easier access to the error code
     * @var int
     */
    const int ERROR_CODE = 1021;

    /**
     *
     * @see \DomainException::__construct()
     */
    public function __construct($message = "", $code = 1021, \Throwable $previous = null)
    {
        parent::__construct(...func_get_args());
    }
}