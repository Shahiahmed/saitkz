<?php

namespace Database\Seeders;

use App\Models\Addon;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Project;
use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\SiteType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Стартовый контент сайта.
 *
 * Две части:
 *  1. Блоки главной (типы сайтов, опции, кейсы, отзывы) — тексты нового
 *     дизайна, сразу на четырёх языках.
 *  2. Внутренние страницы старого sait.kz (услуги, блог, старое портфолио) —
 *     выгружены со старого сайта в database/seeders/content/content.json
 *     вместе с картинками (content/img). Слаги те же, что были, поэтому
 *     адреса страниц не меняются и поисковик не теряет набранные позиции.
 *
 * После первого запуска всё правится в админке, а сидер больше не нужен.
 * Он идемпотентный (updateOrCreate по «естественному» ключу): повторный
 * `db:seed` не плодит дубли, но ВЕРНЁТ исходные тексты у тех же записей.
 * На проде после наполнения его не запускают.
 */
class ContentSeeder extends Seeder
{
    /**
     * Короче этого (в символах без тегов) тело страницы считаем заглушкой:
     * на старом сайте у многих языков вместо текста стоял повтор заголовка.
     * Такие тела не сохраняем — тогда страница покажет казахский текст
     * (см. HasTranslations::t), а не одну строчку.
     */
    private const MIN_BODY_LENGTH = 100;

    /**
     * Работы старого портфолио, которые уже есть среди кейсов главной
     * (по имени картинки). Их не импортируем, чтобы не было дублей.
     */
    private const DUPLICATE_PORTFOLIO_IMAGES = [
        'portfolio/1598036750_portfolio.jpeg',
        'portfolio/1598036833_portfolio.jpeg',
        'portfolio/1598036903_portfolio.jpeg',
        'portfolio/1598037117_portfolio.jpeg',
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $content = json_decode(
            file_get_contents(database_path('seeders/content/content.json')),
            true,
            flags: JSON_THROW_ON_ERROR,
        );

        $this->seedSiteTypes();
        $this->seedAddons();
        $this->seedProjects();
        $this->seedLegacyPortfolio($content['portfolio']);
        $this->seedReviews();
        $this->seedServices($content['service_categories'], $content['services']);
        $this->seedPosts($content['post_categories'], $content['posts']);
    }

    private function seedSiteTypes(): void
    {
        $types = [
            [150000, 7,
                ['kk' => 'Landing Page', 'ru' => 'Лендинг', 'en' => 'Landing page', 'zh' => '落地页'],
                [
                    'kk' => 'Бір беттік сатушы сайт: өтінім формасы және кері қоңырау.',
                    'ru' => 'Одностраничный продающий сайт: форма заявки и обратный звонок.',
                    'en' => 'A one-page sales site with a lead form and call-back.',
                    'zh' => '单页销售网站：申请表单和回电功能。',
                ]],
            [180000, 10,
                ['kk' => 'Визитка сайт', 'ru' => 'Сайт-визитка', 'en' => 'Business card site', 'zh' => '名片网站'],
                [
                    'kk' => 'Компанияңыз туралы қысқа әрі нақты: интернеттегі визит картаңыз.',
                    'ru' => 'Коротко и ясно о вашей компании: визитная карточка в интернете.',
                    'en' => 'Your company in brief: a business card on the web.',
                    'zh' => '简明介绍您的公司：您的网上名片。',
                ]],
            [250000, 14,
                ['kk' => 'Каталог сайт', 'ru' => 'Сайт-каталог', 'en' => 'Catalogue site', 'zh' => '产品目录网站'],
                [
                    'kk' => 'Бүкіл өніміңізді клиентке толық көрсетуге арналған шешім.',
                    'ru' => 'Решение, чтобы показать клиенту всю вашу продукцию.',
                    'en' => 'A way to show customers your whole product range.',
                    'zh' => '向客户全面展示您所有产品的方案。',
                ]],
            [280000, 18,
                ['kk' => 'Интернет-дүкен', 'ru' => 'Интернет-магазин', 'en' => 'Online store', 'zh' => '网上商店'],
                [
                    'kk' => 'Төлемі мен жеткізуі бар жеке сауда алаңыңыз.',
                    'ru' => 'Собственная торговая площадка с оплатой и доставкой.',
                    'en' => 'Your own store with online payment and delivery.',
                    'zh' => '拥有支付和配送功能的自有销售平台。',
                ]],
            [350000, 20,
                ['kk' => 'Корпоративтік сайт', 'ru' => 'Корпоративный сайт', 'en' => 'Corporate website', 'zh' => '企业网站'],
                [
                    'kk' => 'Компанияңыз туралы толық ақпараты бар үлкен сайт.',
                    'ru' => 'Большой сайт с полной информацией о компании.',
                    'en' => 'A large site with everything about your company.',
                    'zh' => '包含公司完整信息的大型网站。',
                ]],
            [450000, 25,
                ['kk' => 'Портал / жеке жоба', 'ru' => 'Портал / индивидуальный проект', 'en' => 'Portal / custom project', 'zh' => '门户 / 定制项目'],
                [
                    'kk' => 'Күрделі функционал, жеке кабинет және сыртқы жүйелермен байланыс.',
                    'ru' => 'Сложный функционал, личный кабинет и интеграции с внешними системами.',
                    'en' => 'Complex features, user accounts and third-party integrations.',
                    'zh' => '复杂功能、个人中心以及与外部系统的对接。',
                ]],
        ];

        foreach ($types as $sort => [$price, $days, $name, $description]) {
            SiteType::updateOrCreate(['sort' => $sort], [
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'days' => $days,
                'is_active' => true,
            ]);
        }
    }

    private function seedAddons(): void
    {
        $addons = [
            [40000, 2,
                ['kk' => 'SEO оңтайландыру', 'ru' => 'SEO-оптимизация', 'en' => 'SEO optimisation', 'zh' => 'SEO 优化'],
                ['kk' => 'Google және Yandex', 'ru' => 'Google и Яндекс', 'en' => 'Google and Yandex', 'zh' => 'Google 和 Yandex']],
            [35000, 2,
                ['kk' => 'Онлайн төлем', 'ru' => 'Онлайн-оплата', 'en' => 'Online payments', 'zh' => '在线支付'],
                ['kk' => 'Kaspi Pay, банк карталары', 'ru' => 'Kaspi Pay, банковские карты', 'en' => 'Kaspi Pay, bank cards', 'zh' => 'Kaspi Pay、银行卡']],
            [50000, 4,
                ['kk' => 'Бірегей UX/UI дизайн', 'ru' => 'Уникальный UX/UI-дизайн', 'en' => 'Custom UX/UI design', 'zh' => '独特的 UX/UI 设计'],
                ['kk' => 'Шаблонсыз, фирмалық стильде', 'ru' => 'Без шаблонов, в фирменном стиле', 'en' => 'No templates, in your brand style', 'zh' => '不用模板，符合品牌风格']],
            [30000, 2,
                ['kk' => 'Көп тілді интерфейс', 'ru' => 'Мультиязычность', 'en' => 'Multilingual interface', 'zh' => '多语言界面'],
                ['kk' => 'Қазақша, орысша, ағылшынша', 'ru' => 'Казахский, русский, английский', 'en' => 'Kazakh, Russian, English', 'zh' => '哈萨克语、俄语、英语']],
            [25000, 1,
                ['kk' => 'Сервер, домен және SSL', 'ru' => 'Сервер, домен и SSL', 'en' => 'Server, domain and SSL', 'zh' => '服务器、域名和 SSL'],
                ['kk' => 'Жылдам хостинг, қорғалған байланыс', 'ru' => 'Быстрый хостинг, защищённое соединение', 'en' => 'Fast hosting, secure connection', 'zh' => '快速主机，安全连接']],
        ];

        foreach ($addons as $sort => [$price, $days, $name, $hint]) {
            Addon::updateOrCreate(['sort' => $sort], [
                'name' => $name,
                'hint' => $hint,
                'price' => $price,
                'days' => $days,
                'is_active' => true,
            ]);
        }
    }

    /**
     * Кейсы главной — отмечены is_featured, на /portfolio идут первыми.
     */
    private function seedProjects(): void
    {
        $projects = [
            [
                'title' => ['kk' => '«National Geographic Қазақстан»', 'ru' => '«National Geographic Казахстан»', 'en' => 'National Geographic Kazakhstan', 'zh' => '《国家地理·哈萨克斯坦》'],
                'tag' => ['kk' => '2 тілді ғылыми портал', 'ru' => 'Научный портал на 2 языках', 'en' => 'Bilingual science portal', 'zh' => '双语科普门户'],
                'description' => [
                    'kk' => 'Журналдың қазақстандық редакциясының ресми сайты: мақалалар архиві, фотогалереялар және екі тілді интерфейс.',
                    'ru' => 'Официальный сайт казахстанской редакции журнала: архив статей, фотогалереи и двуязычный интерфейс.',
                    'en' => 'Official site of the magazine’s Kazakhstan edition: article archive, photo galleries and a bilingual interface.',
                    'zh' => '该杂志哈萨克斯坦编辑部官方网站：文章档案、图片库和双语界面。',
                ],
                'category' => 'website',
                'url' => 'https://nationalgeographic.kz/',
                'image' => 'case-natgeo.jpeg',
                'image_alt' => ['kk' => 'National Geographic Қазақстан сайтының скриншоты', 'ru' => 'Скриншот сайта National Geographic Казахстан', 'en' => 'Screenshot of the National Geographic Kazakhstan website', 'zh' => '《国家地理·哈萨克斯坦》网站截图'],
            ],
            [
                'title' => ['kk' => 'DimashNews', 'ru' => 'DimashNews', 'en' => 'DimashNews', 'zh' => 'DimashNews'],
                'tag' => ['kk' => '+120 000 айлық оқырман', 'ru' => '+120 000 читателей в месяц', 'en' => '120,000+ monthly readers', 'zh' => '每月 12 万+ 读者'],
                'description' => [
                    'kk' => 'Үлкен аудиториясы бар ақпараттық портал: жаңалықтар легі, галереялар және жоғары жүктемеге есептелген беттер.',
                    'ru' => 'Информационный портал с большой аудиторией: лента новостей, галереи и страницы, рассчитанные на высокую нагрузку.',
                    'en' => 'A news portal with a large audience: news feed, galleries and pages built for heavy traffic.',
                    'zh' => '拥有庞大受众的资讯门户：新闻流、图库以及可承受高负载的页面。',
                ],
                'category' => 'website',
                'url' => 'https://dimashnews.com/',
                'image' => 'case-dimashnews.jpeg',
                'image_alt' => ['kk' => 'DimashNews сайтының скриншоты', 'ru' => 'Скриншот сайта DimashNews', 'en' => 'Screenshot of the DimashNews website', 'zh' => 'DimashNews 网站截图'],
            ],
            [
                'title' => ['kk' => '«Қазақ үні»', 'ru' => '«Қазақ үні»', 'en' => 'Qazaq Uni', 'zh' => '《哈萨克之声》'],
                'tag' => ['kk' => 'Республикалық БАҚ', 'ru' => 'Республиканское СМИ', 'en' => 'National media outlet', 'zh' => '全国性媒体'],
                'description' => [
                    'kk' => 'Республикалық газеттің ресми сайты: редакцияның күнделікті жұмысына арналған жеңіл әрі жылдам басқару панелі.',
                    'ru' => 'Официальный сайт республиканской газеты: лёгкая и быстрая панель управления для ежедневной работы редакции.',
                    'en' => 'Official site of a national newspaper, with a light, fast admin panel for the newsroom’s daily work.',
                    'zh' => '全国性报纸官方网站：为编辑部日常工作打造的轻量快速后台。',
                ],
                'category' => 'website',
                'url' => 'https://qazaquni.kz',
                'image' => 'case-qazaquni.jpeg',
                'image_alt' => ['kk' => '«Қазақ үні» сайтының скриншоты', 'ru' => 'Скриншот сайта «Қазақ үні»', 'en' => 'Screenshot of the Qazaq Uni website', 'zh' => '《哈萨克之声》网站截图'],
            ],
            [
                'title' => ['kk' => 'MYD.kz', 'ru' => 'MYD.kz', 'en' => 'MYD.kz', 'zh' => 'MYD.kz'],
                'tag' => ['kk' => 'Брендинг & Фирмалық стиль', 'ru' => 'Брендинг и фирменный стиль', 'en' => 'Branding & identity', 'zh' => '品牌与企业形象'],
                'description' => [
                    'kk' => 'Дизайн жобасы және фирмалық стиль: логотиптен бастап жарнамалық материалдарға дейін.',
                    'ru' => 'Дизайн-проект и фирменный стиль: от логотипа до рекламных материалов.',
                    'en' => 'A design project and brand identity, from the logo to advertising materials.',
                    'zh' => '设计项目与企业形象：从标志到广告物料。',
                ],
                'category' => 'design',
                'url' => null,
                'address_label' => 'myd.kz / branding',
                'image' => 'case-myd.jpeg',
                'image_alt' => ['kk' => 'MYD.kz дизайн жобасы', 'ru' => 'Дизайн-проект MYD.kz', 'en' => 'MYD.kz design project', 'zh' => 'MYD.kz 设计项目'],
                'image_centered' => true,
            ],
        ];

        foreach ($projects as $sort => $project) {
            $project['image'] = $this->publishImage(public_path('assets/img/'.$project['image']), 'projects/'.$project['image']);

            Project::updateOrCreate(['image' => $project['image']], $project + [
                'sort' => $sort,
                'is_featured' => true,
                'is_published' => true,
            ]);
        }
    }

    /**
     * Работы со старого /portfolio, которых нет среди кейсов главной.
     *
     * @param  list<array{title: array<string, string>, category: string, url: ?string, image: string}>  $items
     */
    private function seedLegacyPortfolio(array $items): void
    {
        foreach ($items as $sort => $item) {
            if (in_array($item['image'], self::DUPLICATE_PORTFOLIO_IMAGES, true)) {
                continue;
            }

            $image = $this->publishLegacyImage($item['image']);

            Project::updateOrCreate(['image' => $image], [
                'title' => $item['title'],
                'category' => $item['category'],
                'url' => $item['url'] ?: null,
                'image' => $image,
                'image_alt' => $item['title'],
                'sort' => 100 + $sort,
                'is_featured' => false,
                'is_published' => true,
            ]);
        }
    }

    private function seedReviews(): void
    {
        $reviews = [
            ['Серікқазы Көкенай', 'review-kokenay.jpeg',
                ['kk' => 'ҰИА президенті, журналист-блогер', 'ru' => 'Президент НИА, журналист-блогер', 'en' => 'President of NIA, journalist and blogger', 'zh' => 'NIA 主席，记者、博主'],
                [
                    'kk' => 'Мен Sait.kz компаниясына сайт жасауға тапсырыс берген едім, өте тез уақытта мен ойлағаннан да мықты сайт жасап берді, сіздерге алғысым шексіз!',
                    'ru' => 'Я заказал сайт в Sait.kz — очень быстро сделали сайт даже лучше, чем я ожидал. Огромное вам спасибо!',
                    'en' => 'I ordered a website from Sait.kz and they built it very quickly — even better than I imagined. Thank you so much!',
                    'zh' => '我在 Sait.kz 订制了网站，他们很快就做好了，比我想象的还要好，非常感谢！',
                ]],
            ['Қайсар Сенбек', 'review-senbek.jpeg',
                ['kk' => 'Lagman-shah.kz', 'ru' => 'Lagman-shah.kz', 'en' => 'Lagman-shah.kz', 'zh' => 'Lagman-shah.kz'],
                [
                    'kk' => 'Sait.kz компаниясының QR-MENU платформасымен дәмханамызға сайт жасатқан едік, клиенттерімізге ыңғайлы болды, табысымыз артты!',
                    'ru' => 'Сделали сайт для нашего кафе на платформе QR-MENU от Sait.kz — клиентам удобно, а выручка выросла!',
                    'en' => 'We built our café’s site on Sait.kz’s QR-MENU platform — our guests love it and revenue went up!',
                    'zh' => '我们用 Sait.kz 的 QR-MENU 平台为餐厅建了网站，顾客很方便，收入也增加了！',
                ]],
            ['Ержан Жаубай', 'review-zhaubay.jpeg',
                ['kk' => 'argymaq.kz', 'ru' => 'argymaq.kz', 'en' => 'argymaq.kz', 'zh' => 'argymaq.kz'],
                [
                    'kk' => 'Sait Converter сәйкестіргішін қолданып сайтымызға төте жазу мен латын жазуын қостық, оқырмандарға қолайлы болды, шетелдегі қандастарымыз да көп кіретін болды.',
                    'ru' => 'С конвертером Sait Converter добавили на сайт арабскую графику и латиницу — читателям удобно, стало больше посетителей из соотечественников за рубежом.',
                    'en' => 'With Sait Converter we added Arabic-script and Latin versions of our site — readers love it, and more Kazakhs abroad now visit.',
                    'zh' => '借助 Sait Converter，我们为网站增加了老文字和拉丁文版本，读者更方便，海外同胞的访问量也增加了。',
                ]],
        ];

        foreach ($reviews as $sort => [$author, $photo, $role, $quote]) {
            Review::updateOrCreate(['author' => $author], [
                'role' => $role,
                'quote' => $quote,
                'photo' => $this->publishImage(public_path('assets/img/'.$photo), 'reviews/'.$photo),
                'sort' => $sort,
                'is_published' => true,
            ]);
        }
    }

    /**
     * Разделы и страницы услуг старого сайта (/services/{раздел}, /service/{слаг}).
     *
     * @param  list<array{slug: string, position: int, name: array<string, string>, description: array<string, string>}>  $categories
     * @param  list<array{slug: string, category: string, position: int, name: array<string, string>, description: array<string, string>, body: array<string, string>, image: ?string, thumb: ?string}>  $services
     */
    private function seedServices(array $categories, array $services): void
    {
        $categoryIds = [];

        foreach ($categories as $category) {
            $categoryIds[$category['slug']] = ServiceCategory::updateOrCreate(['slug' => $category['slug']], [
                'name' => $this->clean($category['name']),
                'description' => $this->clean($category['description']),
                'sort' => $category['position'],
            ])->id;
        }

        foreach ($services as $service) {
            Service::updateOrCreate(['slug' => $service['slug']], [
                'service_category_id' => $categoryIds[$service['category']] ?? null,
                'name' => $this->clean($service['name']),
                'description' => $this->clean($service['description']),
                'body' => $this->cleanBody($service['body']),
                'image' => $service['image'] ? $this->publishLegacyImage($service['image']) : null,
                'thumb' => $service['thumb'] ? $this->publishLegacyImage($service['thumb']) : null,
                'sort' => $service['position'],
                'is_published' => true,
            ]);
        }
    }

    /**
     * Рубрики и статьи блога старого сайта (/blogs/{рубрика}, /blog/{слаг}).
     *
     * @param  list<array{slug: string, position: int, name: array<string, string>, description: array<string, string>}>  $categories
     * @param  list<array{slug: string, category: string, title: array<string, string>, description: array<string, string>, excerpt: array<string, string>, body: array<string, string>, cover: ?string, published_at: string}>  $posts
     */
    private function seedPosts(array $categories, array $posts): void
    {
        $categoryIds = [];

        foreach ($categories as $category) {
            $categoryIds[$category['slug']] = PostCategory::updateOrCreate(['slug' => $category['slug']], [
                'name' => $this->clean($category['name']),
                'description' => $this->clean($category['description']),
                'sort' => $category['position'],
            ])->id;
        }

        foreach ($posts as $post) {
            $body = $this->cleanBody($post['body']) ?? $this->fallbackBody($post['slug']);

            Post::updateOrCreate(['slug' => $post['slug']], [
                'post_category_id' => $categoryIds[$post['category']] ?? null,
                'title' => $this->clean($post['title']),
                'excerpt' => $this->clean($post['excerpt']) ?? $this->clean($post['description']),
                'body' => $body,
                'cover' => $post['cover'] ? $this->publishLegacyImage($post['cover']) : null,
                'published_at' => substr($post['published_at'], 0, 10),
                'is_published' => true,
            ]);
        }

        $this->publishInnerPostImages();
    }

    /**
     * На старом сайте у статьи про Qrcode.kz текст был только картинкой —
     * в выгрузке тело пустое. Пишем короткий текст, чтобы страница не была
     * пустой для поисковика.
     *
     * @return array<string, string>|null
     */
    private function fallbackBody(string $slug): ?array
    {
        if ($slug !== 'qrcodekz-online-qr-code-generator') {
            return null;
        }

        $image = '<p><img src="/storage/posts/inner/1688572195__1fa20f4c9f1ddbfa9db8dd7d9e69328e.jpg" alt="Qrcode.kz"></p>';
        $link = '<a href="https://qrcode.kz" target="_blank" rel="noopener">qrcode.kz</a>';

        return [
            'kk' => '<p>'.$link.' — Sait.kz командасы жасаған тегін онлайн QR код генераторы. Сілтемені, мәтінді, телефон нөмірін, Wi-Fi деректерін немесе визит карточкасын бірнеше секундта QR кодқа айналдырады.</p>'
                .$image
                .'<p>Кодтың түсін, өлшемін өзгертіп, ортасына логотип қоюға болады. Дайын кодты PNG немесе SVG форматында жүктеп алып, баспаға, мәзірге, визиткаға не сайтқа орналастырасыз. Тіркелу талап етілмейді.</p>',
            'ru' => '<p>'.$link.' — бесплатный онлайн-генератор QR-кодов от команды Sait.kz. За несколько секунд превращает ссылку, текст, номер телефона, данные Wi-Fi или визитку в QR-код.</p>'
                .$image
                .'<p>Можно поменять цвет и размер кода, добавить логотип в центр. Готовый код скачивается в PNG или SVG — для печати, меню, визиток или сайта. Регистрация не нужна.</p>',
            'en' => '<p>'.$link.' is a free online QR code generator built by the Sait.kz team. In a few seconds it turns a link, text, phone number, Wi-Fi details or a business card into a QR code.</p>'
                .$image
                .'<p>You can change the colour and size of the code and put a logo in the middle. Download the finished code as PNG or SVG for print, menus, business cards or your website. No sign-up required.</p>',
            'zh' => '<p>'.$link.' 是 Sait.kz 团队打造的免费在线二维码生成器。几秒钟即可把链接、文本、电话号码、Wi-Fi 信息或电子名片生成为二维码。</p>'
                .$image
                .'<p>可以调整二维码的颜色和尺寸，并在中间加入标志。生成的二维码可下载为 PNG 或 SVG，用于印刷品、菜单、名片或网站，无需注册。</p>',
        ];
    }

    /**
     * Убирает пустые языки: пусть лучше сработает откат на казахский,
     * чем выводится пустая строка.
     *
     * @param  array<string, string>  $values
     * @return array<string, string>|null
     */
    private function clean(array $values): ?array
    {
        $values = array_filter(array_map('trim', $values), 'filled');

        return $values ?: null;
    }

    /**
     * Тело страницы: картинки из «{{storage}}/…» переводим на /storage/…,
     * языки-заглушки (повтор заголовка вместо текста) отбрасываем, если
     * у страницы есть полноценный текст на другом языке.
     *
     * @param  array<string, string>  $bodies
     * @return array<string, string>|null
     */
    private function cleanBody(array $bodies): ?array
    {
        $bodies = $this->clean(array_map(
            fn (string $html): string => str_replace('{{storage}}/', '/storage/', $html),
            $bodies,
        ));

        if ($bodies === null) {
            return null;
        }

        $full = array_filter(
            $bodies,
            fn (string $html): bool => mb_strlen(trim(strip_tags($html))) >= self::MIN_BODY_LENGTH,
        );

        return $full ?: $bodies;
    }

    /**
     * Картинки внутри статей лежат прямо по путям из тела (/storage/posts/inner).
     */
    private function publishInnerPostImages(): void
    {
        foreach (glob(database_path('seeders/content/img/posts/inner/*')) as $file) {
            $this->publishImage($file, 'posts/inner/'.basename($file));
        }
    }

    /**
     * Картинка со старого сайта: content/img/<путь> → диск public/<путь>.
     *
     * @return string путь относительно диска public
     */
    private function publishLegacyImage(string $path): string
    {
        return $this->publishImage(database_path('seeders/content/img/'.$path), $path);
    }

    /**
     * Копирует картинку на диск public — туда же, куда их кладёт админка,
     * чтобы стартовые записи ничем не отличались от созданных вручную.
     *
     * @return string путь относительно диска public
     */
    private function publishImage(string $source, string $path): string
    {
        if (! Storage::disk('public')->exists($path)) {
            Storage::disk('public')->put($path, file_get_contents($source));
        }

        return $path;
    }
}
