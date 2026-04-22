<?php
namespace Phploom\Exception;

/**
 * (eJinn Generated File, do not edit directly)
 * Error is thrown when an assertion made via assert() fails.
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
class AssertionError extends \AssertionError implements \Phploom\Exception\PhploomExceptionInterface
{

    /**
     * For easier access to the error code
     * @var int
     */
    const int ERROR_CODE = 902;

    /**
     *
     * @see \AssertionError::__construct()
     */
    public function __construct($message = "", $code = 902, \Throwable $previous = null)
    {
        parent::__construct(...func_get_args());
    }
}