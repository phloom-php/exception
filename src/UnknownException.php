<?php
namespace Phploom\Exception;

/**
 * (eJinn Generated File, do not edit directly)
 * eJinn The Exception Genie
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
class UnknownException extends \Exception implements \Phploom\Exception\PhploomExceptionInterface
{

    /**
     * For easier access to the error code
     * @var int
     */
    const int ERROR_CODE = 0;

    /**
     *
     * @see \Exception::__construct()
     */
    public function __construct($message = "", $code = 0, \Throwable $previous = null)
    {
        parent::__construct(...func_get_args());
    }
}