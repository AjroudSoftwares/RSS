<?php

namespace AjroudSoftwares\RSSBundle\Models;

class Item
{
    private ?string $title;
    private ?string $chTitle;


    private ?string $description;
    private ?string $link;
    private ?string $author;
    private ?string $category;
    private ?string $comments;
    private ?Enclosure $enclosure;
    private array $media;
    private ?string $guid;
    private ?string $pubDate;
    private ?string $source;

    public function __construct(
        ?string $title,
        ?string $chTitle,
        ?string $description,
        ?string $link,
        ?string $author,
        ?string $category,
        ?string $comments,
        ?\SimpleXMLElement $enclosure,
        ?\SimpleXMLElement $media,
        ?string $guid,
        ?string $pubDate,
        ?string $source
    ) {
        $this->title = $title;
        $this->chTitle = $chTitle;
        $this->description = $description;
        $this->link = $link;
        $this->author = $author;
        $this->category = $category;
        $this->comments = $comments;
        $this->setEnclosure($enclosure);
        $this->setMedia($media);
        $this->guid = $guid;
        $this->pubDate = $pubDate;
        $this->source = $source;
    }
    public function getChTitle(): ?string
    {
        return $this->chTitle;
    }

    public function setChTitle(?string $chTitle): void
    {
        $this->chTitle = $chTitle;
    }
    public function getMedia(): array
    {
        return $this->media;
    }

    public function setMedia(?\SimpleXMLElement $media): void
    {
        if(!$media){
            $this->media=[];
            return;
        }
        $medias=[];
        $url = 'url';
        foreach ($media as $v) {
            $attributes = $v->attributes();
            if (count($attributes) == 0) {
                continue;
            } else {
                $medias[] =(string) $attributes->$url;
            }
        }
        $this->media = $medias;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): Item
    {
        $this->title = $title;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): Item
    {
        $this->description = $description;
        return $this;
    }

    public function getLink(): ?string
    {
        return $this->link;
    }

    public function setLink(?string $link): Item
    {
        $this->link = $link;
        return $this;
    }

    public function getAuthor(): ?string
    {
        return $this->author;
    }

    public function setAuthor(?string $author): Item
    {
        $this->author = $author;
        return $this;
    }

    public function getCategory(): ?string
    {
        return $this->category;
    }

    public function setCategory(?string $category): Item
    {
        $this->category = $category;
        return $this;
    }

    public function getComments(): ?string
    {
        return $this->comments;
    }

    public function getEnclosure(): ?Enclosure
    {
        return $this->enclosure;
    }

    public function setEnclosure(?\SimpleXMLElement $enclosure): void
    {
        $this->enclosure =$enclosure?new Enclosure($enclosure):null;
    }

    public function getGuid(): ?string
    {
        return $this->guid;
    }

    public function setGuid(?string $guid): void
    {
        $this->guid = $guid;
    }

    public function getPubDate(): ?string
    {
        return $this->pubDate;
    }

    public function setPubDate(?string $pubDate): void
    {
        $this->pubDate = $pubDate;
    }

    public function getSource(): ?string
    {
        return $this->source;
    }

    public function setSource(?string $source): void
    {
        $this->source = $source;
    }

}