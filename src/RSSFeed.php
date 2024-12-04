<?php

namespace AjroudSoftwares\RSSBundle;

use AjroudSoftwares\RSSBundle\Models\Channel;
use DateTime;
use Psr\Log\LoggerInterface;
use SimpleXMLElement;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class RSSFeed extends AbstractFeed
{
    public function __construct(
        protected  HttpClientInterface $client,
        public  string              $cacheDir ,
        public  int                 $cacheExpire ,
        protected  string              $userAgent,
        protected  LoggerInterface     $logger
    )
    {
        parent::__construct($this->client, $this->cacheDir, $this->cacheExpire, $this->userAgent);
    }


    /**
     * @throws FeedException
     */
    public function loadRss(?string $url, ?string $user = null, ?string $pass = null): ?SimpleXMLElement
    {
        return $this->fromRss($this->loadXml($url, $user, $pass));
    }



    private function fromRss(?SimpleXMLElement $xml): ?SimpleXMLElement
    {
        if ($xml === null) {
            return null;
        }

        $this->adjustNamespaces($xml);

        foreach ($xml->channel->item as $item) {
            // converts namespaces to dotted tags
            $this->adjustNamespaces($item);

            // generate 'url' & 'timestamp' tags
            $item->url = (string)$item->link;
            if (isset($item->{'dc:date'})) {
                $item->timestamp = strtotime($item->{'dc:date'});
            } elseif (isset($item->pubDate)) {
                $item->timestamp = strtotime($item->pubDate);
            }
        }
        return $xml->channel;
    }


    public function loadChannel(string $url, DateTime $datefilter=new DateTime('-3 days')) : ?Channel
    {

        try {
            $f = $this->fromRss($this->loadXml($url));
            if (!$f) {
                throw new FeedException('Cannot load feed for URL ' . $url . '.');
            }
            $ch = new Channel($f, $datefilter);

        } catch (FeedException $e) {
            $this->logger->error($e->getMessage() . " for feed " . $url . "\n");
            return null;
        }
        return $ch;
    }


    public function toArray(SimpleXMLElement $xml ): array|string
    {

        if (!$xml->children()) {
            return (string)$xml;
        }

        $arr = [];
        foreach ($xml->children() as $tag => $child) {
            if (count($xml->$tag) === 1) {
                $arr[$tag] = $this->toArray($child);
            } else {
                $arr[$tag][] = $this->toArray($child);
            }
        }

        return $arr;
    }
}