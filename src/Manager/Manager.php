<?php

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
class Manager implements ManagerInterface
{
    /** @var Metas */
    protected $container;

    /**
     * Called by Metas::register().
     *
     * @return $this
     */
    public function setContainer(Metas $container)
    {
        $this->container = $container;
        return $this;
    }
}
