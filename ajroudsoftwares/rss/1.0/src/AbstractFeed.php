<?php

namespace AjroudSoftwares\RSSBundle;

use DateInterval;
use DateTime;
use SimpleXMLElement;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Contracts\HttpClient\HttpClientInterface;

abstract class AbstractFeed
{
    public function __construct(
        protected HttpClientInterface $client,
        protected string              $cacheDir,
        protected int                 $cacheExpire,
        protected string              $userAgent,
    )
    {
    }


    /**
     * @throws FeedException
     */
    protected function loadXml(?string $url, ?string $user = null, ?string $pass = null): ?SimpleXMLElement
    {
        $cacheExpire = $this->cacheExpire;
        $cacheDir = $this->cacheDir;
        $fileSystem = new Filesystem();
        $fileSystem->mkdir($cacheDir);

        $cacheFile = $this->getCacheXmlFilePath($url);

        if ($fileSystem->exists($cacheFile)) {
            $cacheFileModifiedTime = new DateTime('@' . filemtime($cacheFile));
            $expiryInterval = new DateInterval('PT' . $cacheExpire . 'S');
            $currentTime = new DateTime();

            if ($currentTime->getTimestamp() - $cacheFileModifiedTime->getTimestamp() <= $expiryInterval->s) {
                $cachedData = $fileSystem->readFile($cacheFile);
                if ($cachedData) {
                    return new SimpleXMLElement($cachedData, LIBXML_NOWARNING | LIBXML_NOERROR | LIBXML_NOCDATA);
                }
            }
        }

        $data = trim($this->httpRequest($url, $user, $pass));
        if (!$data) {
            throw new FeedException('Cannot load feed for URL ' . $url . '.');
        }

        $fileSystem->dumpFile($cacheFile, $data);
        return new SimpleXMLElement($data, LIBXML_NOWARNING | LIBXML_NOERROR | LIBXML_NOCDATA);
    }


    private function httpRequest(?string $url, ?string $user, ?string $pass): false|string
    {
        $client = $this->client; // Prepare headers if username and password are provided
        $headers = [];
        $headers['User-Agent'] = $this->userAgent;
        if ($user !== null && $pass !== null) {
            $headers['Authorization'] = 'Basic ' . base64_encode("$user:$pass");
        } // Make the request
        try {
            $response = $client->request('GET', $url, [
                'headers' => $headers,
                'timeout' => 20,
                'verify_peer' => false, // to ignore SSL verification if needed
                'verify_host' => false, // to ignore SSL verification if needed
            ]);
            // Check if the response status code is 200
            if ($response->getStatusCode() === 200) {
                // Return the response content
                return $response->getContent();
            } else {
                return false;
            }
        } catch (\Exception $e) {
            // Handle the exception
            return false;
        }
    }

    public function clearCache()
    {
        $files = glob($this->getCacheXmlFilePath('*'));
        $i = 0;
        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
                $i++;
            }
        }
        return $i;
    }

    protected function getCacheXmlFilePath(string $value): string
    {
        $value == '*' ?: $value = md5($value);
        return $this->cacheDir . "/feed.$value.xml";
    }

    protected function adjustNamespaces(SimpleXMLElement $el): void
    {
        foreach ($el->getNamespaces(true) as $prefix => $ns) {
            if ($prefix === '') {
                continue;
            }
            $children = $el->children($ns);
            foreach ($children as $tag => $content) {
                $el->{$prefix . ':' . $tag} = $content;
            }
        }
    }
}
