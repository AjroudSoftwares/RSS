<?php

namespace AjroudSoftwares\RSSBundle;

use SimpleXMLElement;

class AtomFeed extends AbstractFeed
{
    /**
     * @throws FeedException
     */
    private function fromAtom(SimpleXMLElement $xml): SimpleXMLElement
    {
        if (!in_array('http://www.w3.org/2005/Atom', $xml->getDocNamespaces(), true)
            && !in_array('http://purl.org/atom/ns#', $xml->getDocNamespaces(), true)
        ) {
            throw new FeedException('Invalid feed.');
        }

        // generate 'url' & 'timestamp' tags
        foreach ($xml->entry as $entry) {
            $entry->url = (string)$entry->link['href'];
            $entry->timestamp = strtotime($entry->updated);
        }
        return $xml;
    }
}