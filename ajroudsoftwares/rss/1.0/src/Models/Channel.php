<?php

namespace AjroudSoftwares\RSSBundle\Models;

use AjroudSoftwares\RSSBundle\RSSFeed;
use DateTime;
use SimpleXMLElement;

class Channel
{
    private ?string $title;
    private ?string $description;
    private ?string $link;
    private ?string $language;
    private ?string $pubDate;
    private ?string $lastBuildDate;
    private ?string $generator;
    private ?string $docs;
    private ?string $managingEditor;
    private ?string $webMaster;
    private ?string $ttl;
    private ?string $image;
    private ?string $rating;
    private ?string $textInput;
    private ?string $skipHours;
    private ?string $skipDays;
    /**
     * @var Item[]
     */
    private array $items;


    public function __construct(
        SimpleXMLElement $feed, DateTime $lastDate
    )
    {
        $this->title = $feed->title;
        $this->description = $feed->description;
        $this->link = $feed->link;
        $this->language = $feed->language;
        $this->pubDate = $feed->pubDate;
        $this->lastBuildDate = $feed->lastBuildDate;
        $this->generator = $feed->generator;
        $this->docs = $feed->docs;
        $this->managingEditor = $feed->managingEditor;
        $this->webMaster = $feed->webMaster;
        $this->ttl = $feed->ttl;
        $this->image = $feed->image?->url;
        $this->rating = $feed->rating;
        $this->textInput = $feed->textInput;
        $this->skipHours = $feed->skipHours;
        $this->skipDays = $feed->skipDays;
        $this->items = [];
        foreach ($feed->item as $item) {

            if ($item->pubDate && new DateTime((string)$item->pubDate) < $lastDate) {
                continue;
            }
            $media = null;
            ($media = $item->children('media', true)->group->content) ||
            ($media = $item->children('media', true)->thumbnail) ||
            ($media = $item->children('media', true)->content);
            $this->addItem(new Item(
                $item->title,
                $this->title,
                $item->description,
                $item->link,
                $item->author,
                $item->category,
                $item->comments,
                $item->enclosure,
                $media,
                $item->guid,
                $item->pubDate,
                $item->source
            ));
        }
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): Channel
    {
        $this->title = $title;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): Channel
    {
        $this->description = $description;
        return $this;
    }

    public function getLink(): ?string
    {
        return $this->link;
    }

    public function setLink(?string $link): Channel
    {
        $this->link = $link;
        return $this;
    }

    public function getLanguage(): ?string
    {
        return $this->language;
    }

    public function setLanguage(?string $language): void
    {
        $this->language = $language;
    }

    public function getPubDate(): ?string
    {
        return $this->pubDate;
    }

    public function setPubDate(?string $pubDate): void
    {
        $this->pubDate = $pubDate;
    }

    public function getLastBuildDate(): ?string
    {
        return $this->lastBuildDate;
    }

    public function setLastBuildDate(?string $lastBuildDate): void
    {
        $this->lastBuildDate = $lastBuildDate;
    }

    public function getGenerator(): ?string
    {
        return $this->generator;
    }

    public function setGenerator(?string $generator): void
    {
        $this->generator = $generator;
    }

    public function getDocs(): ?string
    {
        return $this->docs;
    }

    public function setDocs(?string $docs): void
    {
        $this->docs = $docs;
    }

    public function getManagingEditor(): ?string
    {
        return $this->managingEditor;
    }

    public function setManagingEditor(?string $managingEditor): void
    {
        $this->managingEditor = $managingEditor;
    }

    public function getWebMaster(): ?string
    {
        return $this->webMaster;
    }

    public function setWebMaster(?string $webMaster): void
    {
        $this->webMaster = $webMaster;
    }

    public function getTtl(): ?string
    {
        return $this->ttl;
    }

    public function setTtl(?string $ttl): void
    {
        $this->ttl = $ttl;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(?string $image): void
    {
        $this->image = $image;
    }

    public function getRating(): ?string
    {
        return $this->rating;
    }

    public function setRating(?string $rating): void
    {
        $this->rating = $rating;
    }

    public function getTextInput(): ?string
    {
        return $this->textInput;
    }

    public function setTextInput(?string $textInput): void
    {
        $this->textInput = $textInput;
    }

    public function getSkipHours(): ?string
    {
        return $this->skipHours;
    }

    public function setSkipHours(?string $skipHours): void
    {
        $this->skipHours = $skipHours;
    }

    public function getSkipDays(): ?string
    {
        return $this->skipDays;
    }

    public function setSkipDays(?string $skipDays): void
    {
        $this->skipDays = $skipDays;
    }

    public function getItems(): array
    {
        return $this->items;
    }

    public function setItems(array $items): void
    {
        $this->items = $items;
    }

    public function addItem(Item $item): void
    {
        $this->items[] = $item;
    }

}