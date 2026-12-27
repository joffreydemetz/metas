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
 * A base for managers: holds the Metas container. Its public set<Key>(string) methods are the
 * keys Metas::set() dispatches to.
 */
abstract class Manager implements ManagerInterface
{
    protected Metas $container;

    /**
     * Called by Metas::register().
     */
    public function setContainer(Metas $container): static
    {
        $this->container = $container;
        return $this;
    }
}
