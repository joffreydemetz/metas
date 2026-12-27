<?php

declare(strict_types=1);

/**
 * (c) Joffrey Demetz <joffrey.demetz@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace JDZ\Metas\Manager;

/**
 * Product properties (`product:*`).
 *
 * Keys: plural-title, price-amount, price-currency.
 */
class ProductManager extends Manager
{
    /**
     * `product:plural_title`.
     */
    public function setPluralTitle(string $plural_title): static
    {
        $this->container->setMetaProperty('product:plural_title', $plural_title);
        return $this;
    }

    /**
     * `product:price:amount`, formatted with two decimals (29.9 -> 29.90).
     * Written `product:price.amount` up to 1.0.4.
     */
    public function setPriceAmount(string $price): static
    {
        $price = number_format((float) $price, 2, '.', '');
        $this->container->setMetaProperty('product:price:amount', $price);
        return $this;
    }

    /**
     * `product:price:currency` (ISO 4217: EUR). Written `product:price.currency` up to 1.0.4.
     */
    public function setPriceCurrency(string $currency): static
    {
        $this->container->setMetaProperty('product:price:currency', $currency);
        return $this;
    }
}
