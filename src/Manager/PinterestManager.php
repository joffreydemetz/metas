<?php

/**
 * (c) Joffrey Demetz <joffrey.demetz@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace JDZ\Metas\Manager;

/**
 * Pinterest metas.
 *
 * Keys: pinterest, pinterest-domain-verify, pinterest-block-rich-pins.
 */
class PinterestManager extends Manager
{
    /**
     * `<meta name="pinterest">` (nopin), with the message shown to whoever tries to pin.
     *
     * @return $this
     */
    public function setPinterest(string $pinterest, string $message = '')
    {
        $attrs = [];

        if ('' !== $message) {
            $attrs['description'] = $message;
        }

        $this->container->setMetaName('pinterest', $pinterest, $attrs);
        return $this;
    }

    /**
     * `p:domain_verify`.
     *
     * @return $this
     */
    public function setPinterestDomainVerify(string $domainVerify)
    {
        $this->container->setMetaName('p:domain_verify', $domainVerify);
        return $this;
    }

    /**
     * Block rich pins: `<meta name="pinterest-rich-pin" content="false">`.
     * A no, off, false or 0 value blocks nothing (1.1.0; any value blocked before).
     *
     * @return $this
     */
    public function setPinterestBlockRichPins(string $blockRichPins)
    {
        if (\in_array(\strtolower(\trim($blockRichPins)), ['', '0', 'false', 'no', 'off'], true)) {
            return $this;
        }

        $this->container->setMetaName('pinterest-rich-pin', 'false');
        return $this;
    }
}
