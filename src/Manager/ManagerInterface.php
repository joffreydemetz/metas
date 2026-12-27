<?php

declare(strict_types=1);

/**
 * (c) Joffrey Demetz <joffrey.demetz@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace JDZ\Metas\Manager;

use JDZ\Metas\Metas;

/**
 * A set of keys for Metas::set(): each public set<Key>(string $value) method takes one
 * (`site-name` -> setSiteName()).
 */
interface ManagerInterface
{
    /**
     * Called by Metas::register(): the manager writes its elements to this container.
     */
    public function setContainer(Metas $container): static;
}
