<?php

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
     *
     * @return $this
     */
    public function setAuthor(string $author)
    {
        $this->container->setMetaProperty('article:author', $author);
        return $this;
    }

    /**
     * `article:section`.
     *
     * @return $this
     */
    public function setSection(string $section)
    {
        $this->container->setMetaProperty('article:section', $section);
        return $this;
    }

    /**
     * `article:published_time` (ISO 8601).
     *
     * @return $this
     */
    public function setPublishedTime(string $publishedTime)
    {
        $this->container->setMetaProperty('article:published_time', $publishedTime);
        return $this;
    }

    /**
     * `article:modified_time` (ISO 8601).
     *
     * @return $this
     */
    public function setModifiedTime(string $modifiedTime)
    {
        $this->container->setMetaProperty('article:modified_time', $modifiedTime);
        return $this;
    }
}
