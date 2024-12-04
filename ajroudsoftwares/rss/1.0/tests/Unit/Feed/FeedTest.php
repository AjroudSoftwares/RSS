<?php

namespace AjroudSoftwares\RSSBundle\Tests\Unit\Feed;


use AjroudSoftwares\RSSBundle\FeedException;
use AjroudSoftwares\RSSBundle\Models\Channel;
use AjroudSoftwares\RSSBundle\Models\Enclosure;
use AjroudSoftwares\RSSBundle\Models\Item;
use AjroudSoftwares\RSSBundle\RSSFeed;
use DateInterval;
use DateTime;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;
use SimpleXMLElement;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

class FeedTest extends TestCase
{
    private LoggerInterface $logger;


    public function testLoadRssWithInvalidUrl(): void
    {
        $url = 'https://invalid-url.com/rss';
        $feed = new RSSFeed($this->mockHttpRequest(' '), '/tmp/rss_cache', 3600, 'TestUserAgent', $this->logger);
        $this->expectException(FeedException::class);
        $feed->loadRss($url);
    }


    public function testLoadRssWithValidUrl(): void
    {
        $url = 'https://example.com/rss';
        $rssContent = <<<XML
        <rss version="2.0">
            <channel>
                <title>Example RSS Feed</title>
                <link>https://example.com</link>
                <description>This is an example RSS feed</description>
                <item>
                    <title>Example Item</title>
                    <link>https://example.com/item</link>
                    <description>This is an example item</description>
                    <pubDate>Wed, 27 Nov 2024 13:00:00 GMT</pubDate>
                </item>
            </channel>
        </rss>
        XML;

        $feed = new RSSFeed($this->mockHttpRequest($rssContent), '/tmp/rss_cache', 3600, 'TestUserAgent', $this->logger);
        $result = $feed->loadRss($url);
        $this->assertInstanceOf(SimpleXMLElement::class,$result);
        $this->assertNotEmpty($result);
        $this->assertNotEmpty($result->item);
    }
    protected function tearDown(): void
    {
        $fileSystem=new Filesystem();
        $fileSystem->remove('/tmp/rss_cache');
    }

    public function testClearCache(): void
    {
        $feed = new RSSFeed($this->mockHttpRequest(' '), '/tmp/rss_cache', 3600, 'TestUserAgent', $this->logger);
        $cacheDir = $feed->cacheDir;
        if (!is_dir($cacheDir)) {
            mkdir($cacheDir, 0777, true);
        }
        touch($cacheDir . '/feed.test.xml');

        $clearedFiles = $feed->clearCache();
        $this->assertGreaterThan(0, $clearedFiles);
    }

    public function testToArray(): void
    {
        $xmlString = '<root><child>value</child></root>';
        $xml = new SimpleXMLElement($xmlString);

        $feed = new RSSFeed($this->mockHttpRequest($xmlString), '/tmp/rss_cache', 3600, 'TestUserAgent', $this->logger);
        $result = $feed->toArray($xml);
        $this->assertIsArray($result);
        $this->assertArrayHasKey('child', $result);
        $this->assertEquals('value', $result['child']);
    }


    public function testLoadRssResultsWithModels(): void
    {
        //init

        $url = 'https://example.com/rss';
        $rssContent = <<<XML
    <rss version="2.0">
        <channel>
            <title>Example RSS Feed</title>
            <link>https://example.com</link>
            <description>This is an example RSS feed</description>
            <item>
                <title>Example Item</title>
                <link>https://example.com/item</link>
                <description>This is an example item</description>
                <pubDate>Wed, 27 Nov 2024 08:00:00 EST</pubDate>
                <enclosure url="https://example.com/media.mp3" length="12345" type="audio/mpeg"/>
            </item>
        </channel>
    </rss>
    XML;


        $dateFilter = new DateTime('Wed, 25 Nov 2024 08:00:00 EST');

        $feed = new RSSFeed($this->mockHttpRequest($rssContent), '/tmp/rss_cache', 3600, 'TestUserAgent', $this->logger);

        //act
        $channel = $feed->loadChannel($url, $dateFilter);
        $items = $channel->getItems();
        $channelEmpty = $feed->loadChannel($url, $dateFilter->add(DateInterval::createFromDateString('+5 days')));


        // verify

        $this->assertInstanceOf(Channel::class,$channel);
        $this->assertInstanceOf(Channel::class,$channelEmpty);
        $this->assertNotEmpty($items);
        $this->assertEmpty($channelEmpty->getItems());
        $this->assertInstanceOf(Item::class, $items[0]);

        $enclosure = $items[0]->getEnclosure();
        $this->assertInstanceOf(Enclosure::class, $enclosure);
    }

    protected function setUp(): void
    {
        $this->logger = $this->createMock(LoggerInterface::class);
    }
    private function mockHttpRequest(string $response): MockHttpClient
    {
        $response = new MockResponse($response);
        $client = new MockHttpClient($response);
        return $client;
    }
}