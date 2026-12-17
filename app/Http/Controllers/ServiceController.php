<?php

namespace App\Http\Controllers;

use App\Models\FormSubmission;
use App\Models\LocalService;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use RalphJSmit\Laravel\SEO\SchemaCollection;
use RalphJSmit\Laravel\SEO\Support\AlternateTag;
use RalphJSmit\Laravel\SEO\Support\SEOData;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use Throwable;

class ServiceController extends Controller
{
    public function index()
    {
        $locale = app()->getLocale(); // Get the current locale

        // Define SEO data for English

        // Define SEO data for English
        $seoDataEn = new SEOData(
            title: 'Water Damage, Mold Restoration Vancouver BC | VR Restoration',
            description: 'Emergency Services and Restoration. 24/7 Water Damage Restoration, Mold Remediation and more. CALL 604-800-3900. Our Vancouver branch is ready to assist you.',
            image: asset('img/water-damage.jpeg'), // Example image path
            schema: SchemaCollection::make()
                ->add(
                    fn(SEOData $SEOData) => [
                        '@context' => 'https://schema.org',
                        '@type' => 'FAQPage',
                        'mainEntity' => array_map(static fn ($number) => [
                            '@type' => 'Question',
                            'name' => __('HP FAQ '.$number.' Q', [], 'en'),
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => __('HP FAQ '.$number.' A', [], 'en'),
                            ],
                        ], [1, 2]),
                    ]
                )
                ->add(
                    fn(SEOData $SEOData) => [
                        '@context' => 'https://schema.org',
                        '@type' => 'LocalBusiness',
                        'name' => 'VR Restoration',
                        'image' => asset('img/hero-bg3.jpeg'),
                        'telephone' => '+1 604-800-3900',
                        'email' => 'info@vrrestoration.ca',
                        'address' => [
                            '@type' => 'PostalAddress',
                            'streetAddress' => '636 Clyde Ave Suite 7',
                            'addressLocality' => 'West Vancouver',
                            'addressRegion' => 'BC',
                            'postalCode' => 'V7T 1E1',
                            'addressCountry' => 'CA',
                        ],
                        'geo' => [
                            '@type' => 'GeoCoordinates',
                            'latitude' => 49.3252,
                            'longitude' => -123.1595,
                        ],
                        'url' => 'https://vrrestoration.ca',
                        'sameAs' => ['https://www.linkedin.com/company/vr-plus-construction-and-restoration'],
                        'hasMap' => 'https://share.google/r4scdAGmnOKdOX6NW',
                        'contactPoint' => [
                            '@type' => 'ContactPoint',
                            'contactType' => 'emergency restoration service',
                            'telephone' => '+1-604-800-3900',
                            'availableLanguage' => ['English', 'Chinese'],
                        ],
                        'areaServed' => ['Vancouver', 'Burnaby', 'Coquitlam', 'Chilliwack', 'Abbotsford', 'Richmond', 'Surrey', 'Langley', 'North Vancouver', 'West Vancouver', 'Maple Ridge', 'Mission', 'Hope', 'Fraser Valley', 'Lower Mainland', 'BC'],
                        'openingHoursSpecification' => [
                            [
                                '@type' => 'OpeningHoursSpecification',
                                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                                'opens' => '00:00',
                                'closes' => '23:59',
                            ],
                        ],
                    ]
                ),
            tags: ['restoration services', 'water damage', 'fire damage', 'mold remediation', 'Vancouver restoration'],
            canonical_url: 'https://vrrestoration.ca/en',
            alternates: [
                new AlternateTag(hreflang: 'en', href: 'https://vrrestoration.ca/en'),
                new AlternateTag(hreflang: 'zh', href: 'https://vrrestoration.ca/zh'),
            ],
        );

        // Define SEO data for Chinese
        $seoDataZh = new SEOData(
            title: '我们是恢复公司 - 所有恢复服务',
            description: '紧急服务和恢复。24/7水损恢复、火灾修复、霉菌治理等。请拨打604-800-3900。我们的温哥华分部随时为您提供帮助。',
            image: asset('img/water-damage.jpeg'), // Example image path
            schema: SchemaCollection::make()
                ->add(
                    fn(SEOData $SEOData) => [
                        '@context' => 'https://schema.org',
                        '@type' => 'FAQPage',
                        'mainEntity' => array_map(static fn ($number) => [
                            '@type' => 'Question',
                            'name' => __('HP FAQ '.$number.' Q', [], 'zh'),
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => __('HP FAQ '.$number.' A', [], 'zh'),
                            ],
                        ], [1, 2]),
                    ]
                )
                ->add(
                    fn(SEOData $SEOData) => [
                        '@context' => 'https://schema.org',
                        '@type' => 'LocalBusiness',
                        'name' => 'VR Restoration',
                        'image' => asset('img/hero-bg3.jpeg'),
                        'telephone' => '+1 604-800-3900',
                        'email' => 'info@vrrestoration.ca',
                        'address' => [
                            '@type' => 'PostalAddress',
                            'streetAddress' => '636 Clyde Ave Suite 7',
                            'addressLocality' => 'West Vancouver',
                            'addressRegion' => 'BC',
                            'postalCode' => 'V7T 1E1',
                            'addressCountry' => 'CA',
                        ],
                        'geo' => [
                            '@type' => 'GeoCoordinates',
                            'latitude' => 49.3252,
                            'longitude' => -123.1595,
                        ],
                        'url' => 'https://vrrestoration.ca/zh',
                        'sameAs' => ['https://www.linkedin.com/company/vr-plus-construction-and-restoration'],
                        'hasMap' => 'https://share.google/r4scdAGmnOKdOX6NW',
                        'contactPoint' => [
                            '@type' => 'ContactPoint',
                            'contactType' => 'emergency restoration service',
                            'telephone' => '+1-604-800-3900',
                            'availableLanguage' => ['English', 'Chinese'],
                        ],
                        'areaServed' => ['温哥华', '本拿比', '高贵林', '奇利瓦克', '阿伯茨福德', '列治文', '素里', '兰里', '北温哥华', '西温哥华', '枫树岭', '米逊', '霍普', '弗雷泽河谷', '低陆平原', '卑诗省'],
                        'openingHoursSpecification' => [
                            [
                                '@type' => 'OpeningHoursSpecification',
                                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                                'opens' => '00:00',
                                'closes' => '23:59',
                            ],
                        ],
                    ]
                ),
            tags: ['恢复服务', '水损', '火灾损害', '霉菌治理', '温哥华恢复'],
            canonical_url: 'https://vrrestoration.ca/zh',
            alternates: [
                new AlternateTag(hreflang: 'en', href: 'https://vrrestoration.ca/en'),
                new AlternateTag(hreflang: 'zh', href: 'https://vrrestoration.ca/zh'),
            ],
        );
        // Choose SEO data based on locale
        $SEOData = $locale === 'zh' ? $seoDataZh : $seoDataEn;

        $blog = Post::activePostsForLocale($locale, false, 5); // Fetch recent blog posts

        return view('welcome', [
            'SEOData' => $SEOData,
            'blog' => $blog,
        ]);
    }

    public function about()
    {
        $locale = app()->getLocale(); // Get the current locale

        // Define SEO data for English
        $seoDataEn = new SEOData(
            title: 'About VR Plus Restoration',
            description: 'At VR Plus Restoration, we provide 24/7 emergency property damage services and restoration. Our licensed and trained technicians handle all aspects of restoration.',
            image: asset('images/about-us-banner.jpg'), // Example image path
            schema: SchemaCollection::make()->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'Organization',
                    'name' => 'VR Plus Restoration',
                    'url' => url('/'),
                    'logo' => asset('android-chrome-192x192.png'),
                    'contactPoint' => [
                        '@type' => 'ContactPoint',
                        'contactType' => 'Customer Service',
                        'telephone' => '+1-604-800-3900',
                        'areaServed' => 'CA',
                        'availableLanguage' => 'English',
                    ],
                    'sameAs' => ['https://www.facebook.com/VRPlusRestoration', 'https://twitter.com/VRPlusRestoration', 'https://www.linkedin.com/company/vr-plus-construction-and-restoration'],
                ],
            ),
            tags: ['property damage restoration', 'emergency services', 'flood restoration', 'fire damage repair', 'mold remediation', 'asbestos removal', 'Vancouver restoration'],
            alternates: [new AlternateTag(hreflang: 'zh', href: 'https://vrrestoration.ca/zh/about')],
        );

        // Define SEO data for Chinese
        $seoDataZh = new SEOData(
            title: '关于VR+恢复',
            description: '在VR+恢复，我们提供24/7紧急财产损害服务和恢复。我们的认证和训练有素的技术人员专注于水灾、火灾、风灾、霉菌和石棉恢复。我们在大温哥华地区提供及时和高效的服务。',
            image: asset('images/about-us-banner.jpg'), // Example image path
            schema: SchemaCollection::make()->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'Organization',
                    'name' => 'VR+恢复',
                    'url' => url('/'),
                    'logo' => asset('android-chrome-192x192.png'),
                    'contactPoint' => [
                        '@type' => 'ContactPoint',
                        'contactType' => '客户服务',
                        'telephone' => '+1-604-800-3900',
                        'areaServed' => 'CA',
                        'availableLanguage' => '中文',
                    ],
                    'sameAs' => ['https://www.facebook.com/VRPlusRestoration', 'https://twitter.com/VRPlusRestoration', 'https://www.linkedin.com/company/vr-plus-construction-and-restoration'],
                ],
            ),
            tags: ['财产损害恢复', '紧急服务', '水灾恢复', '火灾修复', '霉菌治理', '石棉去除', '温哥华恢复'],
            alternates: [new AlternateTag(hreflang: 'en', href: 'https://vrrestoration.ca/en/about')],
        );

        // Choose SEO data based on locale
        $SEOData = $locale === 'zh' ? $seoDataZh : $seoDataEn;

        return view('about', [
            'SEOData' => $SEOData,
        ]);
    }
    public function contact()
    {
        $locale = app()->getLocale();

        $seoDataEn = new SEOData(
            title: 'Contact VR Plus Restoration',
            description: 'Reach out to VR Plus Restoration for 24/7 emergency services. Call us now at +1-604-800-3900 for immediate assistance with water, fire, mold, and asbestos restoration.',
            image: asset('img/water-damage/emergency-water-damage-drying-vancouver.webp'),
            schema: SchemaCollection::make()->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'Organization',
                    'name' => 'VR Plus Restoration',
                    'url' => route('contact', ['lang' => 'en']),
                    'contactPoint' => [
                        '@type' => 'ContactPoint',
                        'contactType' => 'Customer Service',
                        'telephone' => '+1-604-800-3900',
                        'areaServed' => 'CA',
                        'availableLanguage' => 'English',
                    ],
                ],
            ),
            tags: ['contact VR Plus Restoration', 'emergency services contact', 'restoration services contact'],
            alternates: [new AlternateTag(hreflang: 'zh', href: 'https://vrrestoration.ca/zh/contact-us')],
        );

        $seoDataZh = new SEOData(
            title: '联系VR+恢复',
            description: '联系VR+恢复，获得24/7紧急服务。立即致电+1-604-800-3900，获取水灾、火灾、霉菌和石棉恢复的紧急帮助。',
            image: asset('img/water-damage/emergency-water-damage-drying-vancouver.webp'),
            schema: SchemaCollection::make()->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'Organization',
                    'name' => 'VR+恢复',
                    'url' => route('contact', ['lang' => 'zh']),
                    'contactPoint' => [
                        '@type' => 'ContactPoint',
                        'contactType' => '客户服务',
                        'telephone' => '+1-604-800-3900',
                        'areaServed' => 'CA',
                        'availableLanguage' => '中文',
                    ],
                ],
            ),
            tags: ['联系VR+恢复', '紧急服务联系', '恢复服务联系'],
            alternates: [new AlternateTag(hreflang: 'en', href: 'https://vrrestoration.ca/en/contact-us')],
        );

        $SEOData = $locale === 'zh' ? $seoDataZh : $seoDataEn;

        return view('contact', compact('SEOData'));
    }

    public function submitContactForm(Request $request)
    {
        $redirectUrl = rtrim($request->input('page_url', url()->previous()), '#') . '#contact-form-section';

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', 'string', 'max:40'],
            'message' => ['required', 'string', 'max:3000'],
            'source' => ['nullable', 'string', 'max:120'],
            'page_url' => ['nullable', 'url', 'max:500'],
            'website' => ['nullable', 'size:0'],
            'g-recaptcha-response' => ['required', 'string'],
            'recaptcha_action' => ['required', 'string', 'in:contact_form'],
        ]);

        if ($validator->fails()) {
            return redirect($redirectUrl)
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();

        try {
            $recaptchaResponse = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => config('services.recaptcha.secret_key'),
                'response' => $validated['g-recaptcha-response'],
                'remoteip' => $request->ip(),
            ]);
        } catch (Throwable $exception) {
            Log::error('Contact form reCAPTCHA verification failed', [
                'message' => $exception->getMessage(),
                'source' => $validated['source'] ?? null,
                'email' => $validated['email'] ?? null,
            ]);

            return redirect($redirectUrl)
                ->withInput()
                ->with('contact_error', __('Contact Form Recaptcha Error'));
        }

        $recaptchaPassed = $recaptchaResponse->json('success')
            && $recaptchaResponse->json('action') === $validated['recaptcha_action']
            && (float) $recaptchaResponse->json('score', 0) >= 0.5;

        if (!$recaptchaPassed) {
            return redirect($redirectUrl)
                ->withInput()
                ->with('contact_error', __('Contact Form Recaptcha Error'));
        }

        try {
            $submission = FormSubmission::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'message' => $validated['message'],
                'source' => $validated['source'] ?? null,
                'page_url' => $validated['page_url'] ?? null,
                'locale' => app()->getLocale(),
                'email_status' => 'pending',
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return redirect($redirectUrl)->withInput()
                ->with('contact_error', __('Contact Form Error'));
        }

        $to = config('services.contact.to');
        $cc = config('services.contact.cc');
        $from = config('services.contact.from') ?: config('mail.from.address');
        $emailStatus = 'sent';

        try {
            Mail::send('emails.contact-form', ['data' => $validated], function ($mail) use ($validated, $to, $cc, $from) {
                $mail->from($from, 'VR PLUS Website');
                $mail->replyTo($validated['email'], $validated['name']);
                $mail->to($to);

                if (!empty($cc)) {
                    $mail->cc($cc);
                }

                $source = $validated['source'] ?? 'Website';
                $mail->subject('New website contact form submission - ' . $source);
            });
        } catch (Throwable $exception) {
            $emailStatus = 'failed';
            Log::error('Contact form email failed', [
                'submission_id' => $submission->id,
                'message' => $exception->getMessage(),
            ]);
        }

        // The message is already saved, even if notification or status tracking fails.
        try {
            $submission->update([
                'email_status' => $emailStatus,
                'email_sent_at' => $emailStatus === 'sent' ? now() : null,
            ]);
        } catch (Throwable $exception) {
            report($exception);
        }

        return redirect($redirectUrl)->with([
            'contact_success' => __('Contact Form Success'),
            'google_ads_lead_id' => 'lead_' . $submission->id,
        ]);
    }

    public function team()
    {
        $locale = app()->getLocale();

        $seoDataEn = new SEOData(
            title: 'Meet the VR Plus Restoration Team',
            description: 'Our expert team at VR Plus Restoration is dedicated to providing top-notch restoration services. Meet our specialists who are ready to help you 24/7.',
            image: asset('img/team/sasan-ghanbari.webp'),
            schema: SchemaCollection::make()->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'Organization',
                    'name' => 'VR Plus Restoration',
                    'url' => route('team', ['lang' => 'en']),
                    'logo' => asset('android-chrome-192x192.png'),
                    'employee' => [
                        ['@type' => 'Person', 'name' => 'Sasan Ghanbari', 'jobTitle' => 'Founder and CEO'],
                        ['@type' => 'Person', 'name' => 'Saman Ghanbari', 'jobTitle' => 'Restoration and Logistics Manager'],
                        ['@type' => 'Person', 'name' => 'Milad Mohammadi', 'jobTitle' => 'Construction Department Manager'],
                        ['@type' => 'Person', 'name' => 'Moe Ghanbari', 'jobTitle' => 'Structural Engineer, P.Eng., M.Sc.'],
                        ['@type' => 'Person', 'name' => 'Moe Mortezaei', 'jobTitle' => 'IT and Web Developer'],
                        ['@type' => 'Person', 'name' => 'Nirvana Asadi', 'jobTitle' => 'Project Coordinator'],
                    ],
                ],
            ),
            tags: ['VR Plus Restoration team', 'restoration specialists', 'emergency restoration team'],
            alternates: [new AlternateTag(hreflang: 'zh', href: 'https://vrrestoration.ca/zh/our-team')],
        );

        $seoDataZh = new SEOData(
            title: '认识VR+恢复团队',
            description: 'VR+恢复的专家团队致力于提供一流的恢复服务。认识我们的专家，他们随时准备帮助您解决水灾、火灾、霉菌和石棉问题。',
            image: asset('img/team/sasan-ghanbari.webp'),
            schema: SchemaCollection::make()->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'Organization',
                    'name' => 'VR+恢复',
                    'url' => route('team', ['lang' => 'zh']),
                    'logo' => asset('android-chrome-192x192.png'),
                    'employee' => [
                        ['@type' => 'Person', 'name' => 'Sasan Ghanbari', 'jobTitle' => '创始人兼首席执行官'],
                        ['@type' => 'Person', 'name' => 'Saman Ghanbari', 'jobTitle' => '修复与物流经理'],
                        ['@type' => 'Person', 'name' => 'Milad Mohammadi', 'jobTitle' => '建筑部门经理'],
                        ['@type' => 'Person', 'name' => 'Moe Ghanbari', 'jobTitle' => '结构工程师'],
                        ['@type' => 'Person', 'name' => 'Moe Mortezaei', 'jobTitle' => 'IT 与网页开发人员'],
                        ['@type' => 'Person', 'name' => 'Nirvana Asadi', 'jobTitle' => '项目协调员'],
                    ],
                ],
            ),
            tags: ['VR+恢复团队', '恢复专家', '紧急恢复团队'],
            alternates: [new AlternateTag(hreflang: 'en', href: 'https://vrrestoration.ca/en/our-team')],
        );

        $SEOData = $locale === 'zh' ? $seoDataZh : $seoDataEn;

        return view('team', [
            'SEOData' => $SEOData,
        ]);
    }
    public function career()
    {
        $locale = app()->getLocale();

        $seoDataEn = new SEOData(
            title: 'Careers at VR Plus Restoration',
            description: 'Join the VR Plus Restoration team! We are always looking for skilled professionals to help us deliver exceptional restoration services.',
            image: asset('img/career.jpeg'),
            schema: SchemaCollection::make()->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'Organization',
                    'name' => 'VR Plus Restoration',
                    'url' => url('/career'),
                    'logo' => asset('android-chrome-192x192.png'),
                ],
            ),
            tags: ['VR Plus Restoration careers', 'restoration jobs', 'employment opportunities'],
            alternates: [new AlternateTag(hreflang: 'zh', href: 'https://vrrestoration.ca/zh/career')],
        );

        $seoDataZh = new SEOData(
            title: '加入VR+恢复',
            description: '加入VR+恢复团队！我们始终在寻找有才能的专业人员，帮助我们提供卓越的恢复服务。探索我们的职业机会并立即申请。',
            image: asset('img/career.jpeg'),
            schema: SchemaCollection::make()->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'Organization',
                    'name' => 'VR+恢复',
                    'url' => url('/career'),
                    'logo' => asset('android-chrome-192x192.png'),
                ],
            ),
            tags: ['VR+恢复职业', '恢复工作', '就业机会'],
            alternates: [new AlternateTag(hreflang: 'en', href: 'https://vrrestoration.ca/en/career')],
        );

        $SEOData = $locale === 'zh' ? $seoDataZh : $seoDataEn;

        return view('career', [
            'SEOData' => $SEOData,
        ]);
    }

    // services
    public function waterdamage()
    {
        $locale = app()->getLocale();

        $pageEnUrl = 'https://vrrestoration.ca/en/water-damage';
        $pageZhUrl = 'https://vrrestoration.ca/zh/water-damage';
        $googleReviewUrl = config('google_reviews.profile_url');
        $aggregateRating = [
            '@type' => 'AggregateRating',
            'ratingValue' => '5.0',
            'reviewCount' => (string) config('google_reviews.review_count'),
            'bestRating' => '5',
            'worstRating' => '1',
        ];
        $areaServedEn = [
            'Vancouver',
            'Burnaby',
            'Surrey',
            'North Vancouver',
            'West Vancouver',
            'Coquitlam',
            'New Westminster',
            'Metro Vancouver',
            'Richmond',
            'Langley',
            'Lower Mainland',
            'BC',
        ];
        $areaServedZh = ['温哥华', '本拿比', '高贵林', '奇利瓦克', '阿伯茨福德', '列治文', '素里', '兰里', '北温哥华', '西温哥华', '枫树岭', '米逊', '霍普', '菲沙河谷', '大温地区', '卑诗省'];

        $waterSchemaEn = SchemaCollection::make()
            ->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'Service',
                    'name' => 'Water Damage Restoration Vancouver',
                    'serviceType' => [
                        'Water damage restoration',
                        'Emergency water extraction',
                        'Structural drying',
                        'Flood cleanup',
                    ],
                    'description' => '24/7 water damage restoration in Vancouver with emergency water extraction, structural drying, moisture mapping, mold prevention, insurance documentation, and repair coordination.',
                    'provider' => [
                        '@type' => 'LocalBusiness',
                        'name' => 'VR PLUS Restoration',
                        'telephone' => '+1 604-800-3900',
                        'url' => $pageEnUrl,
                        'image' => asset('img/water-damage.jpeg'),
                        'sameAs' => [$googleReviewUrl],
                    ],
                    'areaServed' => $areaServedEn,
                    'serviceOutput' => 'A dried, cleaned, documented, and repair-ready property after water damage.',
                    'audience' => [
                        ['@type' => 'Audience', 'audienceType' => 'Homeowners'],
                        ['@type' => 'Audience', 'audienceType' => 'Property managers'],
                        ['@type' => 'Audience', 'audienceType' => 'Commercial property owners'],
                    ],
                    'hasOfferCatalog' => [
                        '@type' => 'OfferCatalog',
                        'name' => 'Water Damage Restoration Services',
                        'itemListElement' => [
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Emergency water extraction']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Structural drying and dehumidification']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Moisture mapping and leak detection']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Basement flood cleanup']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Sewage cleanup and sanitizing']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Contents protection and pack-out coordination']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Water damage repair and rebuild coordination']],
                        ],
                    ],
                    'offers' => [
                        '@type' => 'Offer',
                        'availability' => 'https://schema.org/InStock',
                        'priceCurrency' => 'CAD',
                    ],
                ],
            )
            ->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => [
                        [
                            '@type' => 'Question',
                            'name' => 'What should I do first after water damage?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'If it is safe, stop the water source, avoid electrical hazards, move valuables out of wet areas, and call an emergency water damage restoration company. VR PLUS can inspect, extract water, document the damage, and start drying.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'How fast can you arrive in Vancouver?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'We provide 24/7 response across Vancouver and Metro Vancouver. Arrival time depends on traffic and crew availability, but we prioritize active leaks, flooding, sewage backup, and safety risks.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Do you provide emergency water extraction?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Yes. We provide emergency water extraction for basements, condos, houses, commercial spaces, crawl spaces, kitchens, bathrooms, and flooded suites using pumps, extractors, and wet-vac equipment.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Does insurance cover water damage restoration?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Coverage depends on the cause of loss and your policy. Sudden events such as burst pipes or appliance failures may be covered, while long-term leaks may not be. We provide photos, moisture readings, and itemized documentation for your claim.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'How long does structural drying take?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Most structural drying projects take several days, depending on the amount of water, affected materials, humidity, and how quickly extraction begins. We monitor moisture and verify dry goals before repair work starts.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Can water damage cause mold?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Yes. Mold can begin growing when wet materials stay damp, especially behind walls, under floors, and in poorly ventilated spaces. Fast extraction, dehumidification, and moisture monitoring reduce the risk.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Do you repair walls, floors, and ceilings after drying?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Yes. After extraction and structural drying are complete, we can coordinate repairs for drywall, ceilings, flooring, trim, insulation, cabinets, and other affected finishes.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Do you serve Burnaby, Surrey, Coquitlam, North Vancouver, and West Vancouver?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Yes. VR PLUS Restoration serves Vancouver, Burnaby, Surrey, Coquitlam, North Vancouver, West Vancouver, New Westminster, and the wider Metro Vancouver area.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'How much does water damage restoration cost in Vancouver?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Cost depends on the water category, affected area, materials, extraction and drying time, contents handling, and repairs. An on-site inspection is the reliable way to define the scope. VR PLUS provides a clear estimate and documentation before approved work proceeds.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'What are Category 1, 2, and 3 water losses?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Category 1 begins with a sanitary water source, Category 2 contains a meaningful level of contamination, and Category 3 is highly contaminated water such as sewage. Conditions can worsen over time, so a technician should assess the source, materials, and safety risks.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Do you handle condo and strata water damage?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Yes. We work on condo and strata losses that may affect multiple suites, ceilings, walls, flooring, or common property. We can coordinate moisture assessment, drying, documentation, and repair planning with owners, property managers, and strata representatives.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Can water-damaged furniture and belongings be saved?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Many items can be saved when they are addressed quickly, but the answer depends on the material, contamination level, and time exposed. We can help separate, document, move, clean, store, and return contents as the project requires.',
                            ],
                        ],
                    ],
                ],
            )
            ->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        [
                            '@type' => 'ListItem',
                            'position' => 1,
                            'name' => 'Home',
                            'item' => 'https://vrrestoration.ca/en',
                        ],
                        [
                            '@type' => 'ListItem',
                            'position' => 2,
                            'name' => 'Water Damage Restoration',
                            'item' => $pageEnUrl,
                        ],
                    ],
                ],
            )
            ->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'HomeAndConstructionBusiness',
                    'name' => 'VR PLUS Restoration',
                    'url' => $pageEnUrl,
                    'image' => asset('img/water-damage.jpeg'),
                    'telephone' => '+1 604-800-3900',
                    'serviceType' => [
                        'Water damage restoration',
                        'Emergency water extraction',
                        'Structural drying',
                        'Flood cleanup',
                    ],
                    'sameAs' => [$googleReviewUrl],
                    'aggregateRating' => $aggregateRating,
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => '636 Clyde Ave Suite 7',
                        'addressLocality' => 'West Vancouver',
                        'addressRegion' => 'BC',
                        'postalCode' => 'V7T 1E1',
                        'addressCountry' => 'CA',
                    ],
                    'geo' => [
                        '@type' => 'GeoCoordinates',
                        'latitude' => 49.3252,
                        'longitude' => -123.1595,
                    ],
                    'areaServed' => $areaServedEn,
                    'openingHoursSpecification' => [
                        [
                            '@type' => 'OpeningHoursSpecification',
                            'dayOfWeek' => [
                                'https://schema.org/Monday',
                                'https://schema.org/Tuesday',
                                'https://schema.org/Wednesday',
                                'https://schema.org/Thursday',
                                'https://schema.org/Friday',
                                'https://schema.org/Saturday',
                                'https://schema.org/Sunday',
                            ],
                            'opens' => '00:00',
                            'closes' => '23:59',
                        ],
                    ],
                ],
            );

        $waterSchemaZh = SchemaCollection::make()
            ->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'Service',
                    'name' => '温哥华水损修复服务',
                    'serviceType' => '水损修复服务',
                    'description' => '温哥华 24/7 水损紧急修复服务，涵盖抽水、结构干燥、湿度检测、清理、保险文件与修复协调。',
                    'provider' => [
                        '@type' => 'LocalBusiness',
                        'name' => 'VR PLUS Restoration',
                        'telephone' => '+1 604-800-3900',
                        'url' => $pageZhUrl,
                        'image' => asset('img/water-damage.jpeg'),
                        'sameAs' => [$googleReviewUrl],
                    ],
                    'areaServed' => $areaServedZh,
                    'serviceOutput' => '水灾后完成干燥、清洁、记录并可进入维修阶段的物业。',
                    'audience' => [
                        ['@type' => 'Audience', 'audienceType' => '业主'],
                        ['@type' => 'Audience', 'audienceType' => '物业经理'],
                        ['@type' => 'Audience', 'audienceType' => '商业物业业主'],
                    ],
                    'hasOfferCatalog' => [
                        '@type' => 'OfferCatalog',
                        'name' => '水灾修复服务',
                        'itemListElement' => [
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => '紧急抽水']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => '结构干燥和除湿']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => '湿度测绘和漏水检测']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => '污水清理和消毒']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => '物品保护与打包搬出协调']],
                            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => '水损维修和重建协调']],
                        ],
                    ],
                    'offers' => [
                        '@type' => 'Offer',
                        'availability' => 'https://schema.org/InStock',
                        'priceCurrency' => 'CAD',
                    ],
                ],
            )
            ->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => [
                        [
                            '@type' => 'Question',
                            'name' => '什么是水损害修复？',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => '水损害修复是指在您的财产受到水损害后进行清洁、干燥和修复的过程。这可能包括水去除、损害评估和修复，以恢复您的财产到其损害前的状态。',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => '水损害应该多快处理？',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => '水损害应尽快处理，以防止进一步损害和霉菌生长。迅速行动有助于将损害程度降到最低，并减少修复成本。',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => '在水损害修复中使用了哪些设备？',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => '我们的水损害修复专家使用先进的设备，如红外摄像机、湿度计、强力泵、抽水设备和工业级除湿机，有效地干燥和修复您的财产。',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => '水损害的材料能修复还是需要更换？',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => '如果及时正确处理，许多受水损害的材料可以修复。我们的专家将评估损害情况，确定材料是否可以挽救或需要移除和更换。',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'VR +是否协助处理水损害修复的保险索赔？',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => '是的，VR +会帮助处理必要的文件，并协助处理保险索赔过程。我们与您的保险公司紧密合作，确保顺利和无忧的索赔体验。',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => '您的水损害修复专家有哪些认证？',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => '我们的专家受过高度培训，拥有IICRC水修复认证。这一认证确保他们具备有效处理水损害修复的专业知识和技能。',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => '温哥华水灾修复费用是多少？',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => '费用取决于水质类别、受影响面积和材料、抽水及干燥时间、物品处理和维修需求。上门检查是确定施工范围的可靠方式。VR PLUS 会在获批施工前提供清晰报价和相关记录。',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => '第 1、2、3 类水灾分别是什么？',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => '第 1 类来自卫生水源；第 2 类含有一定程度的污染；第 3 类为高度污染水，例如污水。情况会随时间恶化，因此应由技师评估水源、材料和安全风险。',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => '你们处理公寓和分层物业的水灾吗？',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => '可以。我们处理可能影响多个单位、天花板、墙体、地板或公共区域的公寓和分层物业水灾，并可与业主、物业经理和分层物业代表协调湿度评估、干燥、记录和维修规划。',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => '受水损的家具和个人物品还能保留吗？',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => '若及时处理，许多物品可以修复，但需视材料、污染程度和受潮时间而定。我们可根据项目需要协助分类、记录、搬运、清洁、存放和归还物品。',
                            ],
                        ],
                    ],
                ],
            )
            ->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        [
                            '@type' => 'ListItem',
                            'position' => 1,
                            'name' => '首页',
                            'item' => 'https://vrrestoration.ca/zh',
                        ],
                        [
                            '@type' => 'ListItem',
                            'position' => 2,
                            'name' => '水灾修复',
                            'item' => $pageZhUrl,
                        ],
                    ],
                ],
            )
            ->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'LocalBusiness',
                    'name' => 'VR PLUS Restoration',
                    'url' => $pageZhUrl,
                    'image' => asset('img/water-damage.jpeg'),
                    'telephone' => '+1 604-800-3900',
                    'sameAs' => [$googleReviewUrl],
                    'aggregateRating' => $aggregateRating,
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => '636 Clyde Ave Suite 7',
                        'addressLocality' => 'West Vancouver',
                        'addressRegion' => 'BC',
                        'postalCode' => 'V7T 1E1',
                        'addressCountry' => 'CA',
                    ],
                    'geo' => [
                        '@type' => 'GeoCoordinates',
                        'latitude' => 49.3252,
                        'longitude' => -123.1595,
                    ],
                    'areaServed' => $areaServedZh,
                    'openingHoursSpecification' => [
                        [
                            '@type' => 'OpeningHoursSpecification',
                            'dayOfWeek' => [
                                'https://schema.org/Monday',
                                'https://schema.org/Tuesday',
                                'https://schema.org/Wednesday',
                                'https://schema.org/Thursday',
                                'https://schema.org/Friday',
                                'https://schema.org/Saturday',
                                'https://schema.org/Sunday',
                            ],
                            'opens' => '00:00',
                            'closes' => '23:59',
                        ],
                    ],
                ],
            );

        $seoDataEn = new SEOData(
            title: 'Water Damage Restoration Vancouver | 24/7 Emergency Repair',
            url: $pageEnUrl,
            canonical_url: $pageEnUrl,
            description: '24/7 water damage restoration in Vancouver. Emergency extraction, drying, mold prevention, IICRC-certified technicians, free inspection & insurance help.',
            image: asset('img/water-damage.jpeg'),
            schema: $waterSchemaEn,
            tags: ['water damage restoration', 'water damage restoration Vancouver', 'emergency water extraction', 'flooded basement repair', 'Vancouver water damage services'],
            alternates: [
                new AlternateTag(hreflang: 'en', href: $pageEnUrl),
                new AlternateTag(hreflang: 'zh', href: $pageZhUrl),
            ],
        );

        $seoDataZh = new SEOData(
            title: '温哥华水灾修复服务 | 24/7 紧急响应',
            url: $pageZhUrl,
            canonical_url: $pageZhUrl,
            description: '温哥华 24/7 水灾修复服务，处理洪水、漏水、爆管、污水倒灌、干燥、维修和保险文件。请拨打 604-800-3900。',
            image: asset('img/water-damage.jpeg'),
            schema: $waterSchemaZh,
            tags: ['水损恢复', '温哥华水灾修复', '紧急水提取', '地下室修复', '温哥华水损服务'],
            alternates: [
                new AlternateTag(hreflang: 'en', href: $pageEnUrl),
                new AlternateTag(hreflang: 'zh', href: $pageZhUrl),
            ],
        );

        $SEOData = $locale === 'zh' ? $seoDataZh : $seoDataEn;

        return view('services.waterdamage', compact('SEOData'));
    }

    public function seismicRetrofitPlanSingleFamily()
    {
        $locale = app()->getLocale();

        $pageEnUrl = 'https://vrrestoration.ca/en/seismic-retrofit-plan-single-family';
        $pageZhUrl = 'https://vrrestoration.ca/zh/seismic-retrofit-plan-single-family';
        $heroImage = asset('img/seismic-retrofit-plan-hero.jpeg');
        $areaServedEn = ['British Columbia', 'Vancouver', 'Burnaby', 'Richmond', 'Surrey', 'Coquitlam', 'North Vancouver', 'West Vancouver', 'Lower Mainland'];
        $areaServedZh = ['卑诗省', '温哥华', '本拿比', '列治文', '素里', '高贵林', '北温哥华', '西温哥华', '大温地区'];

        $faqEntities = collect(range(1, 8))->map(fn($i) => [
            '@type' => 'Question',
            'name' => __('seismic_faq_question_' . $i),
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => __('seismic_faq_answer_' . $i),
            ],
        ])->values()->all();

        $schema = SchemaCollection::make()
            ->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'Service',
                    'name' => __('seismic_title'),
                    'serviceType' => __('seismic_schema_service_type'),
                    'description' => __('seismic_meta_description'),
                    'provider' => [
                        '@type' => 'LocalBusiness',
                        'name' => 'VR PLUS Restoration',
                        'telephone' => '+1 604-800-3900',
                        'url' => $locale === 'zh' ? $pageZhUrl : $pageEnUrl,
                    ],
                    'areaServed' => $locale === 'zh' ? $areaServedZh : $areaServedEn,
                    'offers' => [
                        '@type' => 'Offer',
                        'availability' => 'https://schema.org/InStock',
                        'priceCurrency' => 'CAD',
                    ],
                ],
            )
            ->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => $faqEntities,
                ],
            )
            ->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        [
                            '@type' => 'ListItem',
                            'position' => 1,
                            'name' => __('Home'),
                            'item' => route('home2', ['lang' => app()->getLocale()]),
                        ],
                        [
                            '@type' => 'ListItem',
                            'position' => 2,
                            'name' => __('Services'),
                            'item' => route('home2', ['lang' => app()->getLocale()]) . '#services',
                        ],
                        [
                            '@type' => 'ListItem',
                            'position' => 3,
                            'name' => __('seismic_title'),
                            'item' => route('seismicRetrofitPlanSingleFamily', ['lang' => app()->getLocale()]),
                        ],
                    ],
                ],
            );

        $SEOData = new SEOData(
            title: __('seismic_seo_title'),
            description: __('seismic_meta_description'),
            image: $heroImage,
            schema: $schema,
            tags: ['seismic retrofit plan', 'single family home retrofit', 'structural engineering BC', 'permit-ready drawings'],
            alternates: [
                new AlternateTag(hreflang: 'en', href: $pageEnUrl),
                new AlternateTag(hreflang: 'zh', href: $pageZhUrl),
            ],
        );

        return view('services.seismicRetrofitPlanSingleFamily', [
            'SEOData' => $SEOData,
        ]);
    }

    public function commercialServices()
    {
        $locale = app()->getLocale();

        $pageEnUrl = 'https://vrrestoration.ca/en/commercial-services';
        $pageZhUrl = 'https://vrrestoration.ca/zh/commercial-services';
        $googleReviewUrl = 'https://share.google/6qvSbfJtu8MKHNalD';
        $aggregateRating = [
            '@type' => 'AggregateRating',
            'ratingValue' => '5.0',
            'reviewCount' => '33',
            'bestRating' => '5',
            'worstRating' => '1',
        ];

        $commercialSchemaEn = SchemaCollection::make()
            ->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'Service',
                    'name' => 'Commercial Restoration Services in Vancouver',
                    'serviceType' => 'Commercial restoration services',
                    'description' => '24/7 emergency commercial restoration in Vancouver including water damage, fire damage, mold remediation, specialty cleaning, and reconstruction support.',
                    'provider' => [
                        '@type' => 'LocalBusiness',
                        'name' => 'VR PLUS Restoration',
                        'telephone' => '+1 604-800-3900',
                        'url' => $pageEnUrl,
                        'sameAs' => [$googleReviewUrl],
                    ],
                    'areaServed' => ['Vancouver', 'Burnaby', 'Richmond', 'Surrey', 'Coquitlam', 'North Vancouver', 'West Vancouver', 'New Westminster'],
                ],
            )
            ->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => [
                        [
                            '@type' => 'Question',
                            'name' => 'What types of commercial properties do you restore?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'We restore offices, retail stores, restaurants, warehouses, strata properties, healthcare clinics, and mixed-use buildings.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'How fast can your team respond to a commercial emergency?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Our emergency crews are available 24/7 with priority dispatch across Metro Vancouver to start stabilization as quickly as possible.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Can you work after hours to reduce business interruption?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Yes. We can schedule evening, overnight, and phased work plans to minimize operational downtime whenever feasible.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Do you help with insurance documentation and adjuster communication?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Yes. We provide organized photos, scope notes, moisture logs, and project updates to support smoother claim handling.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Which commercial restoration services can be combined in one project?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Projects often combine mitigation, specialty cleaning, mold control, repairs, and reconstruction under one coordinated plan.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'How do you reduce downtime during commercial restoration?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'We use rapid mobilization, clear phase planning, and direct stakeholder coordination so critical areas reopen sooner.',
                            ],
                        ],
                    ],
                ],
            )
            ->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'LocalBusiness',
                    'name' => 'VR PLUS Restoration',
                    'url' => $pageEnUrl,
                    'image' => asset('img/commercial.jpeg'),
                    'telephone' => '+1 604-800-3900',
                    'sameAs' => [$googleReviewUrl],
                    'aggregateRating' => $aggregateRating,
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => '636 Clyde Ave Suite 7',
                        'addressLocality' => 'West Vancouver',
                        'addressRegion' => 'BC',
                        'postalCode' => 'V7T 1E1',
                        'addressCountry' => 'CA',
                    ],
                    'openingHoursSpecification' => [
                        [
                            '@type' => 'OpeningHoursSpecification',
                            'dayOfWeek' => [
                                'https://schema.org/Monday',
                                'https://schema.org/Tuesday',
                                'https://schema.org/Wednesday',
                                'https://schema.org/Thursday',
                                'https://schema.org/Friday',
                                'https://schema.org/Saturday',
                                'https://schema.org/Sunday',
                            ],
                            'opens' => '00:00',
                            'closes' => '23:59',
                        ],
                    ],
                ],
            );

        $commercialSchemaZh = SchemaCollection::make()
            ->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'Service',
                    'name' => '温哥华商业修复服务',
                    'serviceType' => '商业修复服务',
                    'description' => '提供温哥华 24/7 商业紧急修复服务，涵盖水损、火损、霉菌治理、专业清洁与重建支持。',
                    'provider' => [
                        '@type' => 'LocalBusiness',
                        'name' => 'VR PLUS Restoration',
                        'telephone' => '+1 604-800-3900',
                        'url' => $pageZhUrl,
                        'sameAs' => [$googleReviewUrl],
                    ],
                    'areaServed' => ['温哥华', '本拿比', '列治文', '素里', '高贵林', '北温哥华', '西温哥华', '新西敏'],
                ],
            )
            ->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => [
                        [
                            '@type' => 'Question',
                            'name' => '你们可修复哪些类型的商业物业？',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => '我们服务办公楼、零售门店、餐饮空间、仓储设施、分层物业、医疗诊所和混合用途建筑。',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => '商业紧急事件多久可以到场？',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => '我们 24/7 待命，在大温地区优先派工，尽快启动现场稳定与止损。',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => '可以安排夜间施工以减少停业吗？',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => '可以。我们可根据现场条件安排夜间、分区或分阶段施工，尽量降低运营影响。',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => '你们会协助保险资料与理算沟通吗？',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => '会。我们提供完整照片、工程记录、含水率数据和阶段更新，支持理赔流程更顺畅。',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => '一个项目里可以组合哪些商业修复服务？',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => '通常可组合止损、专业清洁、霉菌控制、修复和重建，由同一团队统一管理。',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => '你们如何在修复过程中降低停工时间？',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => '我们通过快速派工、清晰分阶段计划和多方协同，让关键区域更早恢复使用。',
                            ],
                        ],
                    ],
                ],
            )
            ->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'LocalBusiness',
                    'name' => 'VR PLUS Restoration',
                    'url' => $pageZhUrl,
                    'image' => asset('img/commercial.jpeg'),
                    'telephone' => '+1 604-800-3900',
                    'sameAs' => [$googleReviewUrl],
                    'aggregateRating' => $aggregateRating,
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => '636 Clyde Ave Suite 7',
                        'addressLocality' => 'West Vancouver',
                        'addressRegion' => 'BC',
                        'postalCode' => 'V7T 1E1',
                        'addressCountry' => 'CA',
                    ],
                    'openingHoursSpecification' => [
                        [
                            '@type' => 'OpeningHoursSpecification',
                            'dayOfWeek' => [
                                'https://schema.org/Monday',
                                'https://schema.org/Tuesday',
                                'https://schema.org/Wednesday',
                                'https://schema.org/Thursday',
                                'https://schema.org/Friday',
                                'https://schema.org/Saturday',
                                'https://schema.org/Sunday',
                            ],
                            'opens' => '00:00',
                            'closes' => '23:59',
                        ],
                    ],
                ],
            );

        $seoDataEn = new SEOData(
            title: 'Commercial Restoration Services Vancouver | 24/7 Emergency Response',
            description: 'Commercial restoration services in Vancouver for water, fire, and mold damage. 24/7 emergency response, business continuity planning, and insurance-ready documentation.',
            image: asset('img/commercial.jpeg'),
            schema: $commercialSchemaEn,
            tags: [
                'commercial restoration Vancouver',
                'commercial water damage restoration',
                'commercial mold remediation',
                'commercial fire damage cleanup',
                '24/7 emergency restoration',
            ],
            alternates: [
                new AlternateTag(hreflang: 'en', href: $pageEnUrl),
                new AlternateTag(hreflang: 'zh', href: $pageZhUrl),
            ],
        );

        $seoDataZh = new SEOData(
            title: '温哥华商业修复服务 | 24/7 紧急响应',
            description: '提供温哥华商业修复服务，涵盖水损、火损与霉菌治理。24/7 紧急响应，配合业务连续性与保险理赔文档。',
            image: asset('img/commercial.jpeg'),
            schema: $commercialSchemaZh,
            tags: [
                '温哥华商业修复',
                '商业水损修复',
                '商业霉菌治理',
                '商业火灾清理',
                '24/7 紧急修复',
            ],
            alternates: [
                new AlternateTag(hreflang: 'en', href: $pageEnUrl),
                new AlternateTag(hreflang: 'zh', href: $pageZhUrl),
            ],
        );

        $SEOData = $locale === 'zh' ? $seoDataZh : $seoDataEn;

        return view('services.commercialServices', compact('SEOData'));
    }
    public function residentialServices()
    {
        $locale = app()->getLocale();

        $pageEnUrl = 'https://vrrestoration.ca/en/residential-services';
        $pageZhUrl = 'https://vrrestoration.ca/zh/residential-services';

        $residentialSchemaEn = SchemaCollection::make()
            ->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'Service',
                    'name' => 'Residential Restoration Services in Vancouver',
                    'serviceType' => 'Residential restoration services',
                    'description' => '24/7 emergency residential restoration in Vancouver including water damage, fire damage, mold remediation, cleaning, and reconstruction.',
                    'provider' => [
                        '@type' => 'LocalBusiness',
                        'name' => 'VR PLUS Restoration',
                        'telephone' => '+1 604-800-3900',
                        'url' => $pageEnUrl,
                    ],
                    'areaServed' => ['Vancouver', 'Burnaby', 'Richmond', 'Surrey', 'Coquitlam', 'North Vancouver', 'West Vancouver', 'New Westminster'],
                ],
            )
            ->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => [
                        [
                            '@type' => 'Question',
                            'name' => 'What residential restoration services do you provide?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'We provide water damage restoration, fire and smoke cleanup, mold remediation, specialty cleaning, and reconstruction for homes and multi-unit properties.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'How quickly can you respond to a home emergency?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Our teams are available 24/7 with priority dispatch across Metro Vancouver to begin emergency stabilization as fast as possible.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Can you help with insurance paperwork and adjuster communication?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Yes. We support homeowners with documentation, damage records, and clear updates to help streamline the claim process.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Do you provide both mitigation and reconstruction?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Yes. We coordinate mitigation, cleanup, repairs, and reconstruction under one residential restoration plan.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'How do you reduce disruption for families during restoration?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'We use phased work zones, daily progress updates, and safety-first protocols to keep your household informed and protected.',
                            ],
                        ],
                    ],
                ],
            )
            ->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'LocalBusiness',
                    'name' => 'VR PLUS Restoration',
                    'url' => $pageEnUrl,
                    'image' => asset('img/residential.jpeg'),
                    'telephone' => '+1 604-800-3900',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => '636 Clyde Ave Suite 7',
                        'addressLocality' => 'West Vancouver',
                        'addressRegion' => 'BC',
                        'postalCode' => 'V7T 1E1',
                        'addressCountry' => 'CA',
                    ],
                    'openingHoursSpecification' => [
                        [
                            '@type' => 'OpeningHoursSpecification',
                            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                            'opens' => '00:00',
                            'closes' => '23:59',
                        ],
                    ],
                ],
            );

        $residentialSchemaZh = SchemaCollection::make()
            ->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'Service',
                    'name' => '温哥华住宅修复服务',
                    'serviceType' => '住宅修复服务',
                    'description' => '提供温哥华 24/7 住宅紧急修复服务，涵盖水损、火损、霉菌治理、深度清洁与重建支持。',
                    'provider' => [
                        '@type' => 'LocalBusiness',
                        'name' => 'VR PLUS Restoration',
                        'telephone' => '+1 604-800-3900',
                        'url' => $pageZhUrl,
                    ],
                    'areaServed' => ['温哥华', '本拿比', '列治文', '素里', '高贵林', '北温哥华', '西温哥华', '新西敏'],
                ],
            )
            ->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => [
                        [
                            '@type' => 'Question',
                            'name' => '你们提供哪些住宅修复服务？',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => '我们提供住宅水损修复、火灾与烟熏清理、霉菌治理、专业清洁，以及受损区域重建服务。',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => '家庭紧急事件可以多快到场？',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => '我们 24/7 待命，在大温地区优先派工，尽快启动现场应急稳定与止损。',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => '你们会协助保险资料和理算沟通吗？',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => '会。我们帮助业主整理损害记录、文档和阶段更新，配合理赔流程更顺畅。',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => '你们可以同时做止损和重建吗？',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => '可以。我们可在同一住宅修复计划中统筹止损、清理、维修和重建。',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => '你们如何降低施工对家庭生活的影响？',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => '我们采用分区分阶段作业、每日进度沟通和安全优先流程，尽量减少家庭干扰。',
                            ],
                        ],
                    ],
                ],
            )
            ->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'LocalBusiness',
                    'name' => 'VR PLUS Restoration',
                    'url' => $pageZhUrl,
                    'image' => asset('img/residential.jpeg'),
                    'telephone' => '+1 604-800-3900',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => '636 Clyde Ave Suite 7',
                        'addressLocality' => 'West Vancouver',
                        'addressRegion' => 'BC',
                        'postalCode' => 'V7T 1E1',
                        'addressCountry' => 'CA',
                    ],
                    'openingHoursSpecification' => [
                        [
                            '@type' => 'OpeningHoursSpecification',
                            'dayOfWeek' => ['星期一', '星期二', '星期三', '星期四', '星期五', '星期六', '星期日'],
                            'opens' => '00:00',
                            'closes' => '23:59',
                        ],
                    ],
                ],
            );

        $seoDataEn = new SEOData(
            title: 'Residential Restoration Services Vancouver | 24/7 Emergency Response',
            description: 'Residential restoration services in Vancouver for water, fire, and mold damage. 24/7 emergency response, insurance support, and complete home recovery.',
            image: asset('img/residential.jpeg'),
            schema: $residentialSchemaEn,
            tags: [
                'residential restoration Vancouver',
                'home water damage restoration',
                'residential mold remediation',
                'fire damage cleanup for homes',
                '24/7 emergency restoration',
            ],
            alternates: [
                new AlternateTag(hreflang: 'en', href: $pageEnUrl),
                new AlternateTag(hreflang: 'zh', href: $pageZhUrl),
            ],
        );

        $seoDataZh = new SEOData(
            title: '温哥华住宅修复服务 | 24/7 紧急响应',
            description: '提供温哥华住宅修复服务，涵盖水损、火损与霉菌治理。24/7 紧急响应，含保险协作与完整修复支持。',
            image: asset('img/residential.jpeg'),
            schema: $residentialSchemaZh,
            tags: [
                '温哥华住宅修复',
                '家庭水损修复',
                '住宅霉菌治理',
                '住宅火灾清理',
                '24/7 紧急修复',
            ],
            alternates: [
                new AlternateTag(hreflang: 'en', href: $pageEnUrl),
                new AlternateTag(hreflang: 'zh', href: $pageZhUrl),
            ],
        );

        $SEOData = $locale === 'zh' ? $seoDataZh : $seoDataEn;

        return view('services.residentialServices', compact('SEOData'));
    }
    public function construction()
    {
        $locale = app()->getLocale();
        $pageUrl = 'https://vrrestoration.ca/'.$locale.'/construction';
        $pageEnUrl = 'https://vrrestoration.ca/en/construction';
        $pageZhUrl = 'https://vrrestoration.ca/zh/construction';
        $schemaLocale = $locale === 'zh' ? 'zh' : 'en';
        $title = $locale === 'zh'
            ? '温哥华施工与重建服务 | VR Plus Restoration'
            : 'Construction and Reconstruction Vancouver | VR Plus';
        $description = $locale === 'zh'
            ? 'VR Plus 为大温哥华住宅与商业物业提供施工、损坏重建、翻新、许可证及工种协调服务。立即申请清晰的项目估价。'
            : 'Construction and reconstruction in Metro Vancouver for homes and businesses. Damage repairs, renovations, permit coordination and clear project estimates.';
        $faqEntities = array_map(static fn ($number) => [
            '@type' => 'Question',
            'name' => __('Construction FAQ '.$number.' Question', [], $schemaLocale),
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => __('Construction FAQ '.$number.' Answer', [], $schemaLocale),
            ],
        ], range(1, 6));

        $schema = SchemaCollection::make()
            ->add(fn (SEOData $SEOData) => [
                '@context' => 'https://schema.org',
                '@type' => 'Service',
                '@id' => $pageUrl.'#service',
                'name' => $locale === 'zh' ? '施工与重建服务' : 'Construction and Reconstruction Services',
                'description' => $description,
                'url' => $pageUrl,
                'image' => asset('img/construction/vancouver-reconstruction-framing.webp'),
                'serviceType' => $locale === 'zh' ? '物业施工与重建' : 'Property construction and reconstruction',
                'provider' => [
                    '@type' => 'LocalBusiness',
                    '@id' => 'https://vrrestoration.ca/#business',
                    'name' => 'VR Plus Restoration',
                    'url' => 'https://vrrestoration.ca',
                    'telephone' => '+1-604-800-3900',
                    'email' => 'info@vrrestoration.ca',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => '636 Clyde Ave Suite 7',
                        'addressLocality' => 'West Vancouver',
                        'addressRegion' => 'BC',
                        'postalCode' => 'V7T 1E1',
                        'addressCountry' => 'CA',
                    ],
                    'sameAs' => ['https://www.linkedin.com/company/vr-plus-construction-and-restoration'],
                ],
                'areaServed' => array_map(static fn ($area) => ['@type' => 'City', 'name' => $area], [
                    'Vancouver', 'West Vancouver', 'North Vancouver', 'Burnaby', 'Coquitlam', 'Richmond', 'Surrey', 'New Westminster',
                ]),
            ])
            ->add(fn (SEOData $SEOData) => [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $faqEntities,
            ])
            ->add(fn (SEOData $SEOData) => [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => $locale === 'zh' ? '首页' : 'Home', 'item' => 'https://vrrestoration.ca/'.$locale],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $locale === 'zh' ? '施工与重建' : 'Construction and Reconstruction', 'item' => $pageUrl],
                ],
            ]);

        $SEOData = new SEOData(
            title: $title,
            description: $description,
            image: asset('img/construction/vancouver-reconstruction-framing.webp'),
            url: $pageUrl,
            canonical_url: $pageUrl,
            schema: $schema,
            tags: $locale === 'zh'
                ? ['温哥华施工', '温哥华重建', '物业损坏维修', '住宅翻新', '大温哥华施工服务']
                : ['Vancouver construction', 'Vancouver reconstruction', 'property damage repair', 'home renovation', 'Metro Vancouver contractor'],
            alternates: [
                new AlternateTag(hreflang: 'en', href: $pageEnUrl),
                new AlternateTag(hreflang: 'zh', href: $pageZhUrl),
            ],
        );

        return view('services.construction', compact('SEOData'));
    }
    public function fireDamage()
    {
        $locale = app()->getLocale();
        $SEOData = new SEOData(
            title: $locale === 'zh' ? '火灾损害恢复服务' : 'Fire Damage Restoration Services',
            description: $locale === 'zh'
                ? '专业火灾损害恢复服务：立即响应火灾和烟雾损害、结构修复和清理。请拨打604-800-3900，以获取温哥华快速有效的恢复服务。'
                : 'Professional fire damage restoration services Immediate response to fire and smoke damage, structural repairs, and cleanup. Contact us at 604-800-3900.',
            image: asset('img/fire-damage.jpeg'),
            url: 'https://vrrestoration.ca/'.$locale.'/fire-damage',
            canonical_url: 'https://vrrestoration.ca/'.$locale.'/fire-damage',
            schema: SchemaCollection::make()->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'LocalBusiness',
                    'name' => 'VR PLUS Restoration',
                    'url' => 'https://vrrestoration.ca',
                    'image' => asset('img/fire-damage.jpeg'),
                    'telephone' => '+1 604-800-3900',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => '636 Clyde Ave Suite 7',
                        'addressLocality' => 'West Vancouver',
                        'addressRegion' => 'BC',
                        'postalCode' => 'V7T 1E1',
                        'addressCountry' => 'CA',
                    ],
                    'geo' => [
                        '@type' => 'GeoCoordinates',
                        'latitude' => 49.3252,
                        'longitude' => -123.1595,
                    ],
                    'areaServed' => [
                        'Vancouver', 'Burnaby', 'Coquitlam', 'Chilliwack', 'Abbotsford', 'Richmond', 'Surrey', 'Langley', 'North Vancouver', 'West Vancouver', 'Maple Ridge', 'Mission', 'Hope', 'Fraser Valley', 'Lower Mainland', 'BC'
                    ],
                    'openingHoursSpecification' => [
                        [
                            '@type' => 'OpeningHoursSpecification',
                            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                            'opens' => '00:00',
                            'closes' => '23:59',
                        ],
                    ],
                ]
            ),
            tags: $locale === 'zh'
                ? ['火灾损害恢复', '烟雾损害修复', '结构修复', '气味去除', '温哥华火灾服务']
                : ['fire damage restoration', 'smoke damage repair', 'structural repair', 'odor removal', 'Vancouver fire damage services'],
            alternates: [
                new AlternateTag(hreflang: 'en', href: 'https://vrrestoration.ca/en/fire-damage'),
                new AlternateTag(hreflang: 'zh', href: 'https://vrrestoration.ca/zh/fire-damage'),
            ],
        );

        return view('services.fireDamage', compact('SEOData'));
    }

    public function generalCleaning()
    {
        $locale = app()->getLocale(); // Get the current locale

        // Define SEO data for English
      // Define SEO data for English
      $seoDataEn = new SEOData(
        title: 'General Cleaning Services',
        description: 'Professional general cleaning services: Residential and commercial cleaning, deep cleaning, and more. Call 604-800-3900 to schedule your cleaning in Vancouver.',
        image: asset('img/generalCleaning.jpeg'), // Corrected image path
        schema: SchemaCollection::make()->add(
            fn(SEOData $SEOData) => [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => [
                    [
                        '@type' => 'Question',
                        'name' => 'What does general cleaning include?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'General cleaning includes dusting, vacuuming, mopping floors, cleaning bathrooms and kitchens, and other basic cleaning tasks to maintain a clean and tidy environment.',
                        ],
                    ],
                ],
            ],
        )->add(
            fn(SEOData $SEOData) => [
                '@context' => 'https://schema.org',
                '@type' => 'LocalBusiness',
                'telephone' => '+1 604-800-3900',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => '636 Clyde Ave Suite 7',
                    'addressLocality' => 'West Vancouver',
                    'addressRegion' => 'BC',
                    'postalCode' => 'V7T 1E1',
                    'addressCountry' => 'CA',
                ],
                'geo' => [
                    '@type' => 'GeoCoordinates',
                    'latitude' => 49.3252,
                    'longitude' => -123.1595,
                ],
                'areaServed' => [
                    'Vancouver', 'Burnaby', 'Coquitlam', 'Chilliwack', 'Abbotsford', 'Richmond', 'Surrey', 'Langley',
                    'North Vancouver', 'West Vancouver', 'Maple Ridge', 'Mission', 'Hope', 'Fraser Valley', 'Lower Mainland', 'BC'
                ],
                'openingHoursSpecification' => [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                    'opens' => '00:00',
                    'closes' => '23:59',
                ],
            ]
        ),
        tags: ['general cleaning', 'residential cleaning', 'commercial cleaning', 'deep cleaning', 'Vancouver cleaning services'],
        alternates: [new AlternateTag(hreflang: 'zh', href: 'https://vrrestoration.ca/zh/general-cleaning')],
    );

    // Define SEO data for Chinese
    $seoDataZh = new SEOData(
        title: '一般清洁服务',
        description: '专业的一般清洁服务：住宅和商业清洁，深度清洁等。请拨打604-800-3900预约您的温哥华清洁服务。',
        image: asset('img/generalCleaning.jpeg'), // Corrected image path
        schema: SchemaCollection::make()->add(
            fn(SEOData $SEOData) => [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => [
                    [
                        '@type' => 'Question',
                        'name' => '一般清洁包括什么？',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => '一般清洁包括除尘、吸尘、拖地、清洁浴室和厨房，以及其他基本的清洁任务，以保持环境的清洁和整洁。',
                        ],
                    ],
                ],
            ],
        )->add(
            fn(SEOData $SEOData) => [
                '@context' => 'https://schema.org',
                '@type' => 'LocalBusiness',
                'telephone' => '+1 604-800-3900',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => '636 Clyde Ave Suite 7',
                    'addressLocality' => 'West Vancouver',
                    'addressRegion' => 'BC',
                    'postalCode' => 'V7T 1E1',
                    'addressCountry' => 'CA',
                ],
                'geo' => [
                    '@type' => 'GeoCoordinates',
                    'latitude' => 49.3252,
                    'longitude' => -123.1595,
                ],
                'areaServed' => [
                    'Vancouver', 'Burnaby', 'Coquitlam', 'Chilliwack', 'Abbotsford', 'Richmond', 'Surrey', 'Langley',
                    'North Vancouver', 'West Vancouver', 'Maple Ridge', 'Mission', 'Hope', 'Fraser Valley', 'Lower Mainland', 'BC'
                ],
                'openingHoursSpecification' => [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                    'opens' => '00:00',
                    'closes' => '23:59',
                ],
            ]
        ),
        tags: ['一般清洁', '住宅清洁', '商业清洁', '深度清洁', '温哥华清洁服务'],
        alternates: [new AlternateTag(hreflang: 'en', href: 'https://vrrestoration.ca/en/general-cleaning')],
    );

        // Choose SEO data based on locale
        $SEOData = $locale === 'zh' ? $seoDataZh : $seoDataEn;

        return view('services.generalCleaning', compact('SEOData'));
    }
    public function moldRemediation()
    {
        $locale = app()->getLocale(); // Get the current locale

        // Define SEO data for English
        $seoDataEn = new SEOData(
            title: 'Mold Remediation Vancouver | 24/7 Mold Removal | VR PLUS',
            description: 'Certified mold remediation in Vancouver for homes, condos, strata and commercial properties. 24/7 black mold removal, HEPA containment, drying and insurance-ready reports. Call 604-800-3900.',
            image: asset('img/mold.jpeg'), // Example image path
            tags: ['mold remediation Vancouver', 'mold removal Vancouver', 'black mold removal Vancouver', 'mold inspection Vancouver', 'Vancouver mold services'],
            url: 'https://vrrestoration.ca/en/mold-remediation',
            canonical_url: 'https://vrrestoration.ca/en/mold-remediation',
            alternates: [
                new AlternateTag(hreflang: 'en', href: 'https://vrrestoration.ca/en/mold-remediation'),
                new AlternateTag(hreflang: 'zh', href: 'https://vrrestoration.ca/zh/mold-remediation'),
            ],
        );

        // Define SEO data for Chinese
        $seoDataZh = new SEOData(
            title: '霉菌修复服务',
            description: '专业霉菌修复服务：处理因水损或高湿度引起的霉菌问题。我们处理住宅和商业物业。请拨打604-800-3900以获取在温哥华的即时帮助。',
            image: asset('img/mold.jpeg'), // Example image path
            tags: ['霉菌修复', '霉菌去除', '水损', '湿度控制', '温哥华霉菌服务'],
            url: 'https://vrrestoration.ca/zh/mold-remediation',
            canonical_url: 'https://vrrestoration.ca/zh/mold-remediation',
            alternates: [
                new AlternateTag(hreflang: 'en', href: 'https://vrrestoration.ca/en/mold-remediation'),
                new AlternateTag(hreflang: 'zh', href: 'https://vrrestoration.ca/zh/mold-remediation'),
            ],
        );
        // Choose SEO data based on locale
        $SEOData = $locale === 'zh' ? $seoDataZh : $seoDataEn;

        return view('services.moldRemediation', compact('SEOData'));
    }
    public function specialtyCleaning()
{
    $locale = app()->getLocale(); // Get the current locale

    // Define SEO data for English
    $seoDataEn = new SEOData(
        title: 'Specialty Cleaning Services',
        description: 'Comprehensive specialty cleaning services including residential, commercial, post-construction, and move-in/move-out cleaning. Contact us at 604-800-3900.',
        image: asset('img/specialCleaning2.jpeg'), // Example image path
        schema: SchemaCollection::make()->add(
            fn(SEOData $SEOData) => [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => [
                    [
                        '@type' => 'Question',
                        'name' => 'What types of specialty cleaning services do you offer?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'We offer a range of specialty cleaning services including residential cleaning, commercial cleaning, post-construction cleaning, and move-in/move-out cleaning. Each service is tailored to meet the specific needs of our clients.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Are your cleaning products eco-friendly?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Yes, we use eco-friendly cleaning products for residential cleaning to ensure a safe and healthy environment for our clients and their families.',
                        ],
                    ],
                ],
                'telephone' => '+1 604-800-3900',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => '636 Clyde Ave Suite 7',
                    'addressLocality' => 'West Vancouver',
                    'addressRegion' => 'BC',
                    'postalCode' => 'V7T 1E1',
                    'addressCountry' => 'CA',
                ],
                'geo' => [
                    '@type' => 'GeoCoordinates',
                    'latitude' => 49.3252,
                    'longitude' => -123.1595,
                ],
                'areaServed' => ['Vancouver', 'Burnaby', 'Coquitlam', 'Chilliwack', 'Abbotsford', 'Richmond', 'Surrey', 'Langley', 'North Vancouver', 'West Vancouver', 'Maple Ridge', 'Mission', 'Hope', 'Fraser Valley', 'Lower Mainland', 'BC'],
                'openingHoursSpecification' => [
                    [
                        '@type' => 'OpeningHoursSpecification',
                        'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                        'opens' => '00:00',
                        'closes' => '23:59',
                    ],
                ],
            ]
        ),
        tags: ['specialty cleaning', 'residential cleaning', 'commercial cleaning', 'post-construction cleaning', 'move-in cleaning', 'move-out cleaning', 'Vancouver cleaning services'],
        alternates: [new AlternateTag(hreflang: 'zh', href: 'https://vrrestoration.ca/zh/specialty-cleaning')],
    );

    // Define SEO data for Chinese
    $seoDataZh = new SEOData(
        title: '专业清洁服务',
        description: '提供全面的专业清洁服务，包括住宅清洁、商业清洁、装修后清洁和搬入/搬出清洁。请拨打604-800-3900联系我们，获取温哥华量身定制的清洁解决方案。',
        image: asset('img/specialCleaning2.jpeg'), // Example image path
        schema: SchemaCollection::make()->add(
            fn(SEOData $SEOData) => [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => [
                    [
                        '@type' => 'Question',
                        'name' => '你们提供哪些专业清洁服务？',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => '我们提供多种专业清洁服务，包括住宅清洁、商业清洁、装修后清洁和搬入/搬出清洁。每项服务都针对客户的具体需求进行量身定制。',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => '你们的清洁产品是否环保？',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => '是的，我们在住宅清洁中使用环保清洁产品，以确保客户及其家人的安全和健康。',
                        ],
                    ],
                ],
                'telephone' => '+1 604-800-3900',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => '636 Clyde Ave Suite 7',
                    'addressLocality' => 'West Vancouver',
                    'addressRegion' => 'BC',
                    'postalCode' => 'V7T 1E1',
                    'addressCountry' => 'CA',
                ],
                'geo' => [
                    '@type' => 'GeoCoordinates',
                    'latitude' => 49.3252,
                    'longitude' => -123.1595,
                ],
                'areaServed' => ['Vancouver', 'Burnaby', 'Coquitlam', 'Chilliwack', 'Abbotsford', 'Richmond', 'Surrey', 'Langley', 'North Vancouver', 'West Vancouver', 'Maple Ridge', 'Mission', 'Hope', 'Fraser Valley', 'Lower Mainland', 'BC'],
                'openingHoursSpecification' => [
                    [
                        '@type' => 'OpeningHoursSpecification',
                        'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                        'opens' => '00:00',
                        'closes' => '23:59',
                    ],
                ],
            ]
        ),
        tags: ['专业清洁', '住宅清洁', '商业清洁', '装修后清洁', '搬入清洁', '搬出清洁', '温哥华清洁服务'],
        alternates: [new AlternateTag(hreflang: 'en', href: 'https://vrrestoration.ca/en/specialty-cleaning')],
    );

    // Choose SEO data based on locale
    $SEOData = $locale === 'zh' ? $seoDataZh : $seoDataEn;

    return view('services.specialtyCleaning', compact('SEOData'));
}
    public function stormDisaster()
    {
        $locale = app()->getLocale(); // Get the current locale

        // Define SEO data for English
        $seoDataEn = new SEOData(
            title: 'Storm and Disaster Cleanup Services',
            description: 'Expert storm and disaster cleanup services. Rapid response to storm damage, flooding, and more. Call 604-800-3900 for immediate Vancouver assistance.',
            // image: asset('images/storm-disaster-cleanup.jpg'), // Example image path
            schema: SchemaCollection::make()->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => [
                        [
                            '@type' => 'Question',
                            'name' => 'What types of storm and disaster cleanup services do you offer?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'We offer comprehensive storm and disaster cleanup services including flood damage restoration, debris removal, and structural repairs. Our team is equipped to handle a variety of disaster scenarios and provide rapid response to minimize damage.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'How quickly can you respond to a storm or disaster?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'We offer 24/7 emergency response services to address storm and disaster situations as quickly as possible. Our team is ready to deploy immediately to help you recover from unexpected events.',
                            ],
                        ],
                    ],
                ],
            ),
            tags: ['storm cleanup', 'disaster cleanup', 'flood restoration', 'debris removal', 'Vancouver disaster services'],
        );

        // Define SEO data for Chinese
        $seoDataZh = new SEOData(
            title: '风暴和灾难清理服务',
            description: '专业风暴和灾难清理服务：快速响应风暴损害、洪水和其他灾难情况。请拨打604-800-3900以获取温哥华的即时帮助。',
            // image: asset('images/storm-disaster-cleanup.jpg'), // Example image path
            schema: SchemaCollection::make()->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => [
                        [
                            '@type' => 'Question',
                            'name' => '你们提供哪些风暴和灾难清理服务？',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => '我们提供全面的风暴和灾难清理服务，包括洪水损害恢复、废料清除和结构修复。我们的团队能够处理各种灾难情况，并提供快速响应以减少损害。',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => '你们可以多快响应风暴或灾难？',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => '我们提供24/7紧急响应服务，以尽快应对风暴和灾难情况。我们的团队随时准备出动，帮助您从意外事件中恢复。',
                            ],
                        ],
                    ],
                ],
            ),
            tags: ['风暴清理', '灾难清理', '洪水恢复', '废料清除', '温哥华灾难服务'],
        );

        // Choose SEO data based on locale
        $SEOData = $locale === 'zh' ? $seoDataZh : $seoDataEn;

        return view('services.stormDisaster', compact('SEOData'));
    }
    public function localServices()
    {

        $locale = app()->getLocale(); // Get the current locale

        // Define SEO data for English
        $seoDataEn = new SEOData(
            title: 'Local Services in BC like Vancouver and Burnaby',
            description: 'We offer expert services across Vancouver, Richmond, Burnaby, and surrounding areas. Contact us at 604-800-3900 for reliable and professional assistance in your area.',
            schema: SchemaCollection::make()->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => [
                        [
                            '@type' => 'Question',
                            'name' => 'What locations do you serve?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'We provide our services in Bc, Vancouver, Richmond, Burnaby, and nearby areas. Whether you need help at home or at work, our team is ready to assist.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'What services do you offer?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'We specialize in providing a wide range of services, including home repairs, maintenance, and more. Contact us for personalized solutions tailored to your needs.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'How can I contact you?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'You can reach us at 604-800-3900. We are available to assist with all your service needs promptly and professionally.',
                            ],
                        ],
                    ],
                ],
            ),
            tags: ['local services', 'Vancouver services', 'Richmond services', 'Burnaby services', 'professional assistance'],
        );

        // Define SEO data for Chinese
        $seoDataZh = new SEOData(
            title: '温哥华、本拿比和列治文的本地服务',
            description: '我们在温哥华、本拿比、列治文及周边地区提供专业服务。请拨打604-800-3900与我们联系，获得可靠和专业的帮助。',
            schema: SchemaCollection::make()->add(
                fn(SEOData $SEOData) => [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => [
                        [
                            '@type' => 'Question',
                            'name' => '你们服务的地点有哪些？',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => '我们提供服务的区域包括温哥华、本拿比、列治文及周边地区。无论是在家还是在工作场所需要帮助，我们的团队随时为您提供服务。',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => '你们提供哪些服务？',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => '我们专注于提供各种服务，包括房屋维修、维护等。联系我们，获得量身定制的解决方案。',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => '我该如何联系你们？',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => '您可以拨打604-800-3900与我们联系。我们随时准备为您的需求提供快速和专业的帮助。',
                            ],
                        ],
                    ],
                ],
            ),
            tags: ['本地服务', '温哥华服务', '列治文服务', '本拿比服务', '专业帮助'],
        );

        // Choose SEO data based on locale
        $SEOData = $locale === 'zh' ? $seoDataZh : $seoDataEn;

        $localService = LocalService::activePosts(true);

        return view('services.localServices', ['SEOData' => $SEOData, 'localService' => $localService]);

    }

    public function localServicesDetail($lang, $city, $slug)
    {
        $localService = LocalService::where([
            'city' => $city,
            'slug' => $slug,
            'is_active' => true,
        ])->firstOrFail();

        $locale = $lang === 'zh' ? 'zh' : 'en';
        $title = $locale === 'zh' ? $localService->title_zh : $localService->title_en;
        $description = $locale === 'zh' ? $localService->subtitle_zh : $localService->subtitle_en;
        $content = $locale === 'zh' ? $localService->desc_zh : $localService->desc_en;
        $locality = $localService->address_locality ?: str($localService->city)->headline()->toString();
        $siteUrl = rtrim(config('seo.site_url'), '/');
        $pageEnUrl = $siteUrl.'/en/'.$localService->city.'/'.$localService->slug;
        $pageZhUrl = $siteUrl.'/zh/'.$localService->city.'/'.$localService->slug;
        $canonicalUrl = $locale === 'zh' ? $pageZhUrl : $pageEnUrl;
        $imagePath = (string) $localService->image;
        $imageUrl = str_starts_with($imagePath, 'http')
            ? $imagePath
            : $siteUrl.'/'.ltrim($imagePath ?: 'img/water-damage/emergency-water-damage-drying-vancouver.webp', '/');
        $areaServed = collect([$locality])
            ->merge(preg_split('/[,;]+/', (string) $localService->area_served) ?: [])
            ->map(static fn ($area) => trim((string) $area))
            ->filter()
            ->unique()
            ->values()
            ->map(static fn ($area) => ['@type' => 'AdministrativeArea', 'name' => $area])
            ->all();
        $faqItems = $this->extractLocalServiceFaqs($content);
        $businessId = $siteUrl.'/#organization';
        $serviceId = $canonicalUrl.'#service';

        $businessSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'HomeAndConstructionBusiness',
            '@id' => $businessId,
            'name' => 'VR Plus Restoration',
            'url' => $siteUrl,
            'image' => $imageUrl,
            'telephone' => '+1-604-800-3900',
            'email' => 'info@vrrestoration.ca',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $localService->street_address,
                'addressLocality' => $locality,
                'addressRegion' => $localService->address_region ?: 'BC',
                'postalCode' => $localService->postal_code,
                'addressCountry' => 'CA',
            ],
            'areaServed' => $areaServed,
            'sameAs' => [
                'https://www.linkedin.com/company/vr-plus-construction-and-restoration',
                config('google_reviews.profile_url'),
            ],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => '+1-604-800-3900',
                'contactType' => 'emergency restoration service',
                'availableLanguage' => ['English', 'Chinese'],
            ],
            'openingHoursSpecification' => [[
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => [
                    'https://schema.org/Monday',
                    'https://schema.org/Tuesday',
                    'https://schema.org/Wednesday',
                    'https://schema.org/Thursday',
                    'https://schema.org/Friday',
                    'https://schema.org/Saturday',
                    'https://schema.org/Sunday',
                ],
                'opens' => '00:00',
                'closes' => '23:59',
            ]],
            'aggregateRating' => [
                '@type' => 'AggregateRating',
                'ratingValue' => '5.0',
                'reviewCount' => (string) config('google_reviews.review_count'),
                'bestRating' => '5',
            ],
        ];

        if (is_numeric($localService->latitude) && is_numeric($localService->longitude)) {
            $businessSchema['geo'] = [
                '@type' => 'GeoCoordinates',
                'latitude' => (float) $localService->latitude,
                'longitude' => (float) $localService->longitude,
            ];
        }

        $schema = SchemaCollection::make()
            ->add(fn (SEOData $SEOData) => $businessSchema)
            ->add(fn (SEOData $SEOData) => [
                '@context' => 'https://schema.org',
                '@type' => 'Service',
                '@id' => $serviceId,
                'name' => $title,
                'serviceType' => $title,
                'description' => $description,
                'url' => $canonicalUrl,
                'image' => $imageUrl,
                'provider' => ['@id' => $businessId],
                'areaServed' => $areaServed,
                'availableChannel' => [
                    '@type' => 'ServiceChannel',
                    'servicePhone' => [
                        '@type' => 'ContactPoint',
                        'telephone' => '+1-604-800-3900',
                        'contactType' => 'emergency restoration service',
                    ],
                ],
            ])
            ->add(fn (SEOData $SEOData) => [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    [
                        '@type' => 'ListItem',
                        'position' => 1,
                        'name' => __('Home'),
                        'item' => $siteUrl.'/'.$locale,
                    ],
                    [
                        '@type' => 'ListItem',
                        'position' => 2,
                        'name' => __('localServices'),
                        'item' => $siteUrl.'/'.$locale.'/local-services',
                    ],
                    [
                        '@type' => 'ListItem',
                        'position' => 3,
                        'name' => $title,
                        'item' => $canonicalUrl,
                    ],
                ],
            ]);

        if ($faqItems !== []) {
            $schema->add(fn (SEOData $SEOData) => [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => array_map(static fn ($faq) => [
                    '@type' => 'Question',
                    'name' => $faq['question'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $faq['answer'],
                    ],
                ], $faqItems),
            ]);
        }

        $SEOData = new SEOData(
            title: $title,
            description: $description,
            image: $imageUrl,
            url: $canonicalUrl,
            canonical_url: $canonicalUrl,
            schema: $schema,
            tags: [$title, $locality.' restoration', '24/7 emergency restoration', 'VR Plus Restoration'],
            alternates: [
                new AlternateTag(hreflang: 'en', href: $pageEnUrl),
                new AlternateTag(hreflang: 'zh', href: $pageZhUrl),
                new AlternateTag(hreflang: 'x-default', href: $pageEnUrl),
            ],
        );

        $latest = LocalService::query()
            ->where('is_active', true)
            ->whereKeyNot($localService->getKey())
            ->latest()
            ->limit(3)
            ->get();

        return view('services.localServicesDetail', [
            'localService' => $localService,
            'latestPost' => $latest,
            'SEOData' => $SEOData,
        ]);
    }

    /**
     * Extract the visible FAQ section from CMS HTML so the schema always matches
     * the questions and answers a visitor can read on the page.
     *
     * @return array<int, array{question: string, answer: string}>
     */
    private function extractLocalServiceFaqs(string $html): array
    {
        if (trim($html) === '' || ! class_exists(\DOMDocument::class)) {
            return [];
        }

        $previousLibxmlState = libxml_use_internal_errors(true);
        $document = new \DOMDocument('1.0', 'UTF-8');
        $loaded = $document->loadHTML(
            '<?xml encoding="UTF-8"><div id="local-service-content">'.$html.'</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previousLibxmlState);

        if (! $loaded) {
            return [];
        }

        $xpath = new \DOMXPath($document);
        $headings = $xpath->query('//*[@id="local-service-content"]//h2 | //*[@id="local-service-content"]//h3');

        if ($headings === false) {
            return [];
        }

        $insideFaqSection = false;
        $faqs = [];

        foreach ($headings as $heading) {
            $level = strtolower($heading->nodeName);
            $headingText = $this->normalizeSchemaText($heading->textContent);

            if ($level === 'h2') {
                $isFaqHeading = preg_match('/frequently\s+asked|common\s+questions|常见问题|常見問題|FAQ/iu', $headingText) === 1;

                if ($insideFaqSection && ! $isFaqHeading) {
                    break;
                }

                $insideFaqSection = $isFaqHeading;

                continue;
            }

            if (! $insideFaqSection || $headingText === '') {
                continue;
            }

            $answerParts = [];
            $sibling = $heading->nextSibling;

            while ($sibling !== null) {
                if ($sibling->nodeType === XML_ELEMENT_NODE && in_array(strtolower($sibling->nodeName), ['h2', 'h3'], true)) {
                    break;
                }

                $text = $this->normalizeSchemaText($sibling->textContent);
                if ($text !== '') {
                    $answerParts[] = $text;
                }

                $sibling = $sibling->nextSibling;
            }

            $answer = trim(implode(' ', $answerParts));

            if ($answer !== '') {
                $faqs[] = [
                    'question' => $headingText,
                    'answer' => $answer,
                ];
            }

            if (count($faqs) === 10) {
                break;
            }
        }

        return $faqs;
    }

    private function normalizeSchemaText(?string $text): string
    {
        return trim((string) preg_replace('/\s+/u', ' ', strip_tags((string) $text)));
    }

    public function roofTarpBoard()
    {
        return view('services.roofTarpBoard');
    }
    public function industriesServiced()
    {
        return view('services.industriesServiced');
    }
    public function sitemap(): Sitemap
    {
        $siteUrl = rtrim(config('seo.site_url'), '/');
        $sitemap = Sitemap::create();
        $localizedPaths = [
            '',
            '/about',
            '/contact-us',
            '/our-team',
            '/career',
            '/water-damage',
            '/seismic-retrofit-plan-single-family',
            '/commercial-services',
            '/residential-services',
            '/construction',
            '/fire-damage',
            '/general-cleaning',
            '/mold-remediation',
            '/specialty-cleaning',
            '/local-services',
        ];

        foreach ($localizedPaths as $path) {
            $englishUrl = $siteUrl.'/en'.$path;
            $chineseUrl = $siteUrl.'/zh'.$path;

            $sitemap
                ->add(Url::create($englishUrl)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                    ->addAlternate($englishUrl, 'en')
                    ->addAlternate($chineseUrl, 'zh')
                    ->addAlternate($englishUrl, 'x-default'))
                ->add(Url::create($chineseUrl)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                    ->addAlternate($englishUrl, 'en')
                    ->addAlternate($chineseUrl, 'zh')
                    ->addAlternate($englishUrl, 'x-default'));
        }

        $posts = Post::query()->active()->latest('updated_at')->get();
        $hasChinesePosts = $posts->contains(fn (Post $post) => $post->locale() === 'zh');
        $englishBlogUrl = $siteUrl.'/en/blog';
        $chineseBlogUrl = $siteUrl.'/zh/blog';
        $englishBlogTag = Url::create($englishBlogUrl)
            ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
            ->addAlternate($englishBlogUrl, 'en')
            ->addAlternate($englishBlogUrl, 'x-default');

        if ($hasChinesePosts) {
            $englishBlogTag->addAlternate($chineseBlogUrl, 'zh');
        }

        $sitemap->add($englishBlogTag);

        if ($hasChinesePosts) {
            $sitemap->add(Url::create($chineseBlogUrl)
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                ->addAlternate($englishBlogUrl, 'en')
                ->addAlternate($chineseBlogUrl, 'zh')
                ->addAlternate($englishBlogUrl, 'x-default'));
        }

        LocalService::query()->where('is_active', true)->each(function (LocalService $localService) use ($sitemap, $siteUrl) {
            $englishUrl = $siteUrl.'/en/'.$localService->city.'/'.$localService->slug;
            $chineseUrl = $siteUrl.'/zh/'.$localService->city.'/'.$localService->slug;

            $sitemap
                ->add(Url::create($englishUrl)
                    ->setLastModificationDate($localService->updated_at)
                    ->addAlternate($englishUrl, 'en')
                    ->addAlternate($chineseUrl, 'zh')
                    ->addAlternate($englishUrl, 'x-default'))
                ->add(Url::create($chineseUrl)
                    ->setLastModificationDate($localService->updated_at)
                    ->addAlternate($englishUrl, 'en')
                    ->addAlternate($chineseUrl, 'zh')
                    ->addAlternate($englishUrl, 'x-default'));
        });

        $posts->each(function (Post $post) use ($sitemap, $siteUrl) {
            $locale = $post->locale();

            if (! $locale) {
                return;
            }

            $url = $siteUrl.'/'.$locale.'/blog/'.$post->id.'/'.$post->slug;
            $tag = Url::create($url)
                ->setLastModificationDate($post->updated_at)
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY);

            if ($post->image) {
                $image = str_starts_with($post->image, 'http')
                    ? $post->image
                    : $siteUrl.'/'.ltrim($post->image, '/');
                $tag->addImage($image, $post->title, '', $post->title);
            }

            $sitemap->add($tag);
        });

        return $sitemap;
    }
}
