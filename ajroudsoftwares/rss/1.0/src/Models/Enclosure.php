<?php

namespace AjroudSoftwares\RSSBundle\Models;

class Enclosure
{
    private ?string $url=null;
    private ?string $length=null;
    private ?string $type=null;

    public function __construct(
        \SimpleXMLElement $enclosure
    ) {
        if ($enclosure) {
            $this->url = $enclosure->attributes()->url;
            $this->length = $enclosure->attributes()->length;
            $this->type = $enclosure->attributes()->type;
        }
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(?string $url): Enclosure
    {
        $this->url = $url;
        return $this;
    }

    public function getLength(): ?string
    {
        return $this->length;
    }

    public function setLength(?string $length): Enclosure
    {
        $this->length = $length;
        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): Enclosure
    {
        $this->type = $type;
        return $this;
    }
}