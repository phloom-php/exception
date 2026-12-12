<?php
namespace Phloom\Exception;

/**
 * (eJinn Generated File, do not edit directly)
 * Error is thrown when the type argument is correct, but the value of it is incorrect. For
 * example, passing a negative integer when the function expects a positive one, or passing
 * an empty string/array when the function expects it to not be empty.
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
class ValueError extends \ValueError implements \Phloom\Exception\PhloomExceptionInterface
{

    /**
     * For easier access to the error code
     * @var int
     */
    const int ERROR_CODE = 905;

    /**
     *
     * @see \ValueError::__construct()
     */
    public function __construct($message = "", $code = 905, \Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}