<?php
/*
 * This file is part of the pixSortableBehaviorBundle.
 *
 * (c) Nicolas Ricci <nicolas.ricci@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Pix\SortableBehaviorBundle\Util;

/**
 * Resolves the real class name of Doctrine-style proxies ("__CG__" marker).
 *
 * Replacement for Doctrine\Common\Util\ClassUtils, removed with doctrine/common.
 */
final class ClassUtils
{
    public const PROXY_MARKER = '__CG__';

    public static function getRealClass(string $className): string
    {
        $position = strrpos($className, '\\'.self::PROXY_MARKER.'\\');

        if (false === $position) {
            return $className;
        }

        return substr($className, $position + strlen(self::PROXY_MARKER) + 2);
    }

    public static function getClass(object $object): string
    {
        return self::getRealClass($object::class);
    }

    public static function getParentClass(string $className): string|false
    {
        return get_parent_class(self::getRealClass($className));
    }
}
