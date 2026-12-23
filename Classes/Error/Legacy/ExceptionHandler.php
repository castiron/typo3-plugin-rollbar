<?php namespace CIC\Rollbar\Error\Legacy;

use Rollbar\Payload\Level;
use Rollbar\Rollbar;
use TYPO3\CMS\Core\Error\DebugExceptionHandler;
use TYPO3\CMS\Core\Error\ExceptionHandlerInterface;

/**
 * Class ExceptionHandler
 * @package CIC\Rollbar\Error
 */
class ExceptionHandler extends DebugExceptionHandler implements ExceptionHandlerInterface {
    /**
     * @param \Throwable $exception
     */
    public function handleException(\Throwable $exception) {
        if ($GLOBALS['TYPO3_CONF_VARS']['EXTCONF']['rollbar']['set_exception_handler']) {
            Rollbar::log(Level::ERROR, $exception);
        }
        parent::handleException($exception);
    }
}
