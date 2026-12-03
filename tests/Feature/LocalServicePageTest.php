<?php

namespace Tests\Feature;

use App\Models\LocalService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalServicePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_local_service_page_is_conversion_focused_and_has_complete_local_seo(): void
    {
        $service = $this->createLocalService();
        $this->createLocalService([
            'city' => 'burnaby',
            'slug' => 'mold-remediation',
            'title_en' => 'Mold Remediation Burnaby',
            'title_zh' => '本拿比霉菌修复',
            'address_locality' => 'Burnaby',
        ]);

        foreach (['en', 'zh'] as $locale) {
            $response = $this->get('/'.$locale.'/'.$service->city.'/'.$service->slug)->assertOk();
            $html = $response->getContent();
            $document = new \DOMDocument;
            @$document->loadHTML('<?xml encoding="UTF-8">'.$html);
            $xpath = new \DOMXPath($document);

            $this->assertSame(1, $xpath->query('//h1')->length);
            $this->assertSame(
                'https://vrrestoration.ca/'.$locale.'/west-vancouver/water-damage-restoration',
                $xpath->evaluate('string(//link[@rel="canonical"]/@href)')
            );
            $this->assertSame(3, $xpath->query('//link[@rel="alternate" and @hreflang]')->length);
            $this->assertNotEmpty($xpath->evaluate('string(//meta[@name="description"]/@content)'));
            $this->assertStringNotContainsString('noindex', $xpath->evaluate('string(//meta[@name="robots"]/@content)'));
            $this->assertSame(1, $xpath->query('//form[contains(@class,"js-contact-form")]')->length);
            $this->assertGreaterThanOrEqual(3, $xpath->query('//a[starts-with(@href,"tel:")]')->length);
            $this->assertSame(1, $xpath->query('//*[@id="local-service-answer-title"]')->length);
            $this->assertSame('eager', $xpath->evaluate('string(//figure[contains(@class,"ls-hero-visual")]/img/@loading)'));
            $this->assertSame('high', $xpath->evaluate('string(//figure[contains(@class,"ls-hero-visual")]/img/@fetchpriority)'));
            $this->assertStringContainsString('local-service-detail.css', $html);
            $this->assertStringNotContainsString('blog-single gray-bg', $html);

            $schemaTypes = [];
            foreach ($xpath->query('//script[@type="application/ld+json"]') as $script) {
                $schema = json_decode($script->textContent, true, 512, JSON_THROW_ON_ERROR);
                $schemaTypes[] = $schema['@type'] ?? null;

                if (($schema['@type'] ?? null) === 'FAQPage') {
                    $this->assertSame(
                        $locale === 'zh' ? '修复工作应该多快开始？' : 'How quickly should restoration begin?',
                        $schema['mainEntity'][0]['name']
                    );
                    $this->assertSame(
                        $locale === 'zh' ? '在确保安全后，应尽快开始修复。' : 'Restoration should begin as soon as it is safe to do so.',
                        $schema['mainEntity'][0]['acceptedAnswer']['text']
                    );
                }

                if (($schema['@type'] ?? null) === 'HomeAndConstructionBusiness') {
                    $this->assertSame('West Vancouver', $schema['address']['addressLocality']);
                    $this->assertSame(49.3252, $schema['geo']['latitude']);
                }
            }

            $this->assertContains('HomeAndConstructionBusiness', $schemaTypes);
            $this->assertContains('Service', $schemaTypes);
            $this->assertContains('BreadcrumbList', $schemaTypes);
            $this->assertContains('FAQPage', $schemaTypes);
        }
    }

    public function test_inactive_local_service_is_not_publicly_accessible(): void
    {
        $service = $this->createLocalService(['is_active' => false]);

        $this->get('/en/'.$service->city.'/'.$service->slug)->assertNotFound();
    }

    public function test_legacy_west_vancouver_url_redirects_permanently_and_preserves_query_parameters(): void
    {
        $service = $this->createLocalService();
        $service->update(['slug' => 'water-damage-restoration']);

        $response = $this->get('/en/west-vancouver/water-damage-restoration-west-vancouver?utm_source=google&utm_medium=organic&campaign=winter');

        $response->assertStatus(301);
        $location = $response->headers->get('Location');

        $this->assertSame(
            'https://vrrestoration.ca/en/west-vancouver/water-damage-restoration',
            strtok($location, '?')
        );

        parse_str((string) parse_url($location, PHP_URL_QUERY), $queryParameters);
        $this->assertSame([
            'campaign' => 'winter',
            'utm_medium' => 'organic',
            'utm_source' => 'google',
        ], $queryParameters);

        $this->get($location)->assertOk();
    }

    public function test_sitemap_uses_current_west_vancouver_url_and_omits_legacy_url(): void
    {
        $service = $this->createLocalService();
        $service->update(['slug' => 'water-damage-restoration']);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('https://vrrestoration.ca/en/west-vancouver/water-damage-restoration', false)
            ->assertDontSee('water-damage-restoration-west-vancouver', false);
    }

    private function createLocalService(array $overrides = []): LocalService
    {
        static $sequence = 0;
        $sequence++;

        return LocalService::create(array_merge([
            'title_en' => 'Water Damage Restoration West Vancouver | 24/7 Emergency',
            'title_zh' => '西温哥华水损修复 | 24/7 紧急服务',
            'subtitle_en' => 'Fast extraction, structural drying, cleanup, and insurance support for West Vancouver properties.',
            'subtitle_zh' => '为西温哥华物业提供快速抽水、结构干燥、清理和保险协助。',
            'desc_en' => '<p>Local restoration help for homes and businesses.</p><h2>Frequently Asked Questions</h2><h3>How quickly should restoration begin?</h3><p>Restoration should begin as soon as it is safe to do so.</p><h2>More local guidance</h2><p>Every property is different.</p>',
            'desc_zh' => '<p>为住宅和商业物业提供本地修复服务。</p><h2>常见问题</h2><h3>修复工作应该多快开始？</h3><p>在确保安全后，应尽快开始修复。</p><h2>更多本地指南</h2><p>每处物业的情况都不同。</p>',
            'image' => '/img/water-damage.jpeg',
            'city' => 'west-vancouver',
            'slug' => 'water-damage-restoration',
            'street_address' => '636 Clyde Ave',
            'address_locality' => 'West Vancouver',
            'address_region' => 'BC',
            'postal_code' => 'V7T 1E1',
            'area_served' => 'West Vancouver, North Shore',
            'latitude' => '49.3252',
            'longitude' => '-123.1595',
            'is_active' => true,
        ], $overrides, [
            'slug' => ($overrides['slug'] ?? 'water-damage-restoration').($sequence > 2 ? '-'.$sequence : ''),
        ]));
    }
}
