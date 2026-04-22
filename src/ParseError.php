<?php
namespace Phploom\Exception;

/**
 * (eJinn Generated File, do not edit directly)
 * Error is thrown when an error occurs while parsing.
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
class ParseError extends \ParseError implements \Phploom\Exception\PhploomExceptionInterface
{

    /**
     * For easier access to the error code
     * @var int
     */
    const int ERROR_CODE = 913;

    /**
     *
     * @see \ParseError::__construct()
     */
    public function __construct($message = "", $code = 913, \Throwable $previous = null)
    {
        parent::__construct(...func_get_args());
    }
}