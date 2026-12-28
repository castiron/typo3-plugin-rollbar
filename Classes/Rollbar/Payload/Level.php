<?php namespace CIC\Rollbar\Rollbar\Payload;

/**
 * Class Level
 * @package CIC\Rollbar\Rollbar\Payload
 */
class Level extends \Rollbar\Payload\Level {

    /**
     * Maps a PHP error level to a Rollbar level name. rollbar/rollbar 4 refuses a
     * null level, so a PHP level without a mapping is reported as an error.
     *
     * @param int $phpErrorLevelNumber
     * @return string
     */
    public static function fromPhpErrorLevel($phpErrorLevelNumber) {
        return static::levelMappings()[$phpErrorLevelNumber] ?? static::ERROR;
    }

    /**
     * Whether a PHP error of this level is sent to Rollbar. Deprecations and notices
     * are not: TYPO3 9.5 on PHP 8 raises them on every request, and each report is
     * an HTTP request to Rollbar. TYPO3 still logs them.
     *
     * @param int $phpErrorLevelNumber
     * @return bool
     */
    public static function isReported($phpErrorLevelNumber, $errorMessage = '') {
        if (in_array($phpErrorLevelNumber, [E_DEPRECATED, E_USER_DEPRECATED, E_NOTICE, E_USER_NOTICE], true)) {
            return false;
        }
        return !($phpErrorLevelNumber === E_WARNING && static::wasNoticeBeforePhp8($errorMessage));
    }

    /**
     * PHP 8 raised these from E_NOTICE to E_WARNING. TYPO3 9.5 core triggers them
     * thousands of times per page (menus, typolinks), and building a Rollbar report
     * for each one, backtrace included, costs most of a page's render time.
     *
     * @param string $errorMessage
     * @return bool
     */
    protected static function wasNoticeBeforePhp8($errorMessage) {
        foreach ([
            'Undefined array key ',
            'Undefined variable $',
            'Undefined property: ',
            'Uninitialized string offset ',
            'Trying to access array offset on ',
            'Attempt to read property ',
        ] as $prefix) {
            if (strncmp($errorMessage, $prefix, strlen($prefix)) === 0) {
                return true;
            }
        }
        return false;
    }

    /**
     * E_STRICT is not listed: PHP 8 never raises it, and PHP 8.4 deprecates the constant.
     *
     * @return array<int, string>
     */
    protected static function levelMappings() {
        return [
            E_WARNING => static::WARNING,
            E_NOTICE => static::INFO,
            E_USER_ERROR => static::ERROR,
            E_USER_WARNING => static::WARNING,
            E_USER_NOTICE => static::INFO,
            E_RECOVERABLE_ERROR => static::ERROR,
            E_DEPRECATED => static::NOTICE,
            E_USER_DEPRECATED => static::NOTICE,
        ];
    }
}
