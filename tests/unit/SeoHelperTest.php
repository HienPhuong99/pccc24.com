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
        $this->assertFalse($this->blocked(new SpamQueryStringFilter(), '/', 'gclid=x&hsa_kw=1'));
        $this->assertFalse($this->blocked(new SpamQueryStringFilter(), '/', 'gtm_debug=1'));
        $this->assertFalse($this->blocked(new SpamQueryStringFilter(), '/', 'keyword=a&device=m'));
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

    public function testOnlyOwnPhonesInContentBecomeLinks(): void
    {
        $link = '<a class="tel-text" href="tel:0888357114">0888.357.114</a>';
        $this->assertSame("<p>Gọi {$link}, nơi khác 0911222333.</p>", linkOwnPhones('<p>Gọi 0888.357.114, nơi khác 0911222333.</p>', ['0888357114']));
        foreach (['<img src="/a-0888357114.png" alt="0888357114">', '<a href="tel:0888357114"><b>0888357114</b></a>', '<script>{"telephone":"0888357114"}</script>', 'mã 10888357114', 'mã 08883571145'] as $same) {
            $this->assertSame($same, linkOwnPhones($same, ['0888357114']));
        }
    }

    public function testBrokenPhoneLinksInContentAreRepaired(): void
    {
        $this->assertSame('<a class="x" href="tel:0982765114" rel="a">0982.765.114</a>', fixPhoneLinks('<a class="x" href="tel:%200982765114" rel="a">0982.765.114</a>'));
        $this->assertSame('<a href="tel:0982765114" aria-label="Gọi 0982765114"><img src="g.png" alt=""></a>', fixPhoneLinks('<a href="tel: 0982765114"><img src="g.png" alt=""></a>'));
        foreach (['<a href="tel:0982765114">Gọi</a>', '<a href="/x">tel: 098</a>', '<a href="tel:">Gọi</a>'] as $same) {
            $this->assertSame($same, fixPhoneLinks($same));
        }
    }

    public function testContentImagesGetSizeWebpAndLazyLoading(): void
    {
        $dir = FCPATH . 'uploads/';
        $name = 'thử, ảnh ' . getmypid() . '.png';
        is_dir($dir) || mkdir($dir, 0755, true);
        $image = imagecreatetruecolor(500, 250);
        for ($i = 0; $i < 9000; $i++) {
            imagesetpixel($image, random_int(0, 499), random_int(0, 249), random_int(0, 0xFFFFFF));
        }
        imagepng($image, $dir . $name);
        try {
            $this->assertGreaterThan(1, \App\Libraries\WebpImage::make($name));
            $html = contentHtml('<img src="/uploads/' . $name . '"><img width="100" src="/uploads/' . $name . '"><img src="https://noi-khac.vn/a.png">');
            [$one, $two, $three] = explode('<img', substr($html, 4));
            $this->assertStringContainsString(' width="500" height="250"', $one);
            $this->assertStringContainsString('/uploads/_w/400/' . rawurlencode($name) . '.webp 400w', $one);
            $this->assertStringNotContainsString('lazy', $one);
            $this->assertStringContainsString('src="/uploads/' . $name . '"', $one);
            $this->assertStringContainsString('height="50"', $two);
            $this->assertStringContainsString('loading="lazy"', $two);
            $this->assertStringNotContainsString('srcset', $three);
        } finally {
            \App\Libraries\WebpImage::delete($name);
            unlink($dir . $name);
        }
        $this->assertSame([], glob($dir . '_w/*/' . $name . '.webp'));
    }
}
