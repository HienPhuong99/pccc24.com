<?php

use App\Filters\PathTraversalFilter;
use App\Filters\SpamQueryStringFilter;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class SeoHelperTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        helper(['custom', 'seo']);
    }

    public function testPlainKeepsWordsApartAndDecodesEntities(): void
    {
        $this->assertSame('Bình "4kg" & van', plain("<p>Bình</p><p>&quot;4kg&quot; &amp;&nbsp;\n van</p>"));
        $this->assertSame('&lt;b&gt; &quot;x&quot;', plainEsc('&lt;b&gt; "x"'));
        $this->assertSame('', plain(null));
        $this->assertSame('Nhà xưởng <300m2: chi phí', plain('Nhà xưởng <300m2: <b>chi phí</b>'));
    }

    public function testJsonLdCannotCloseTheScriptTag(): void
    {
        $html = jsonLd(['name' => '</script><script>alert(1)</script>']);
        $this->assertSame(1, substr_count($html, '</script>'));
        $this->assertSame(1, substr_count($html, '<script'));
    }

    public function testPhoneLinksKeepVisibleText(): void
    {
        $html = phoneLinks('0982 765 114 - 028.6656.6422');
        $this->assertSame('<a href="tel:0982765114">0982 765 114</a> - <a href="tel:02866566422">028.6656.6422</a>', $html);
        $this->assertSame('Liên hệ', phoneLinks('Liên hệ'));
    }

    public function testProductSchemaNeedsAPrice(): void
    {
        $product  = (object) ['name' => 'Bình', 'description' => '', 'content' => '<p>Mô tả</p>', 'image_url' => 'a.png', 'price' => 0];
        $category = (object) ['name' => 'Bình chữa cháy'];
        $this->assertNull(productLd($product, $category, []));

        $product->price = '450000.00';
        $ld = productLd($product, $category, [(object) ['name' => 'Nặng', 'content' => '4 kg']]);
        $this->assertSame('450000', $ld['offers']['price']);
        $this->assertSame('Mô tả', $ld['description']);
        $this->assertArrayNotHasKey('aggregateRating', $ld);
    }

    public function testListTextBecomesTheDescriptionOnlyWhenNoneIsSet(): void
    {
        $text = listText('Tin tức', [(object) ['name' => 'Bài &amp; một'], (object) ['name' => 'Bài hai']]);
        $this->assertSame('Tin tức: Bài & một, Bài hai', $text);
        $this->assertSame('', listText('Tin tức', []));
    }

    public function testSpamFilterLetsAdParametersThrough(): void
    {
        $this->assertFalse($this->blocked(new SpamQueryStringFilter(), '/', 'gad_source=1&gbraid=x&utm_id=3&page=2'));
        $this->assertTrue($this->blocked(new SpamQueryStringFilter(), '/', 'prize/123'));
        $this->assertTrue($this->blocked(new SpamQueryStringFilter(), '/', 'casino=1'));
        $this->assertTrue($this->blocked(new PathTraversalFilter(), '/a/.env', ''));
    }

    private function blocked($filter, string $path, string $query): bool
    {
        $_SERVER['QUERY_STRING'] = $query;
        $request = service('incomingrequest', null, false);
        $request = $request->withUri(new \CodeIgniter\HTTP\SiteURI(config('App'), ltrim($path, '/') . ($query !== '' ? '?' . $query : '')));

        try {
            $filter->before($request);
        } catch (PageNotFoundException) {
            return true;
        }

        return false;
    }
}
