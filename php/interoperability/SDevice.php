<?php

namespace ship\interoperability;

/**
 * Enumeration SDevice.
 *
 * <p>Defines constants for several device types.</p>
 *
 * @package ship
 * @subpackge php/interoperability
 *
 * @author Dr. Dipl.-Inf. Thomas M. Prinz
 * @version 1.0.0
 */
class SDevice extends SEnumeration {

    public const DESKTOP          = 0;
    public const SMARTPHONE       = 1;
    public const TABLET           = 2;
    public const ARBITRARY        = 99;

    public const DEVICE_ID = [
        self::DESKTOP,
        self::SMARTPHONE,
        self::TABLET,
        self::ARBITRARY
    ];

    public const TITLES = [
        self::DESKTOP          => 'Desktop PC',
        self::SMARTPHONE       => 'Smartphone',
        self::TABLET           => 'Tablet',
        self::ARBITRARY        => 'Arbitrary'
    ];

    /**
     * @inheritDoc
     */
    public static function getValues() : array {
        return self::DEVICE_ID;
    }

    /**
     * @inheritDoc
     */
    public static function getNames() : array {
        return self::TITLES;
    }
}
?>