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
