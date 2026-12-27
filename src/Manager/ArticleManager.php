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
 * Article properties (`article:*`).
 *
 * Keys: author, section, published-time, modified-time.
 */
class ArticleManager extends Manager
{
    /**
     * `article:author`.
     */
    public function setAuthor(string $author): static
    {
        $this->container->setMetaProperty('article:author', $author);
        return $this;
    }

    /**
     * `article:section`.
     */
    public function setSection(string $section): static
    {
        $this->container->setMetaProperty('article:section', $section);
        return $this;
    }

    /**
     * `article:published_time` (ISO 8601).
     */
    public function setPublishedTime(string $publishedTime): static
    {
        $this->container->setMetaProperty('article:published_time', $publishedTime);
        return $this;
    }

    /**
     * `article:modified_time` (ISO 8601).
     */
    public function setModifiedTime(string $modifiedTime): static
    {
        $this->container->setMetaProperty('article:modified_time', $modifiedTime);
        return $this;
    }
}
