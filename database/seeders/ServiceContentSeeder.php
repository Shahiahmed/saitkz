<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * Новые тексты карточек услуг (/services) и страниц услуг, у которых на
 * старом сайте текста не было.
 *
 * Карточка на /services показывает короткое описание (description) —
 * раньше там стояли обрывки вроде «Разрабатываем ЛОГОТИП высокого уровня
 * на заказ», а английские версии местами повторяли заголовок. Здесь у
 * каждой услуги одно-два предложения: что делаем и что получает клиент.
 *
 * Описания перезаписываются всегда. Тело страницы (body) — только там,
 * где на этом языке его нет или там заглушка короче 100 символов:
 * тексты, написанные в админке, сидер не трогает.
 *
 * Запуск: `php artisan db:seed --class=ServiceContentSeeder`.
 */
class ServiceContentSeeder extends Seeder
{
    private const MIN_BODY_LENGTH = 100;

    public function run(): void
    {
        $bodies = $this->bodies();

        foreach ($this->descriptions() as $slug => $description) {
            $service = Service::query()->where('slug', $slug)->first();

            if ($service === null) {
                continue;
            }

            $service->description = $description;

            if (isset($bodies[$slug])) {
                $body = $service->body ?? [];

                foreach ($bodies[$slug] as $locale => $content) {
                    if (mb_strlen(trim(strip_tags($body[$locale] ?? ''))) < self::MIN_BODY_LENGTH) {
                        $body[$locale] = $this->renderBody($locale, $content);
                    }
                }

                $service->body = $body;
            }

            $service->save();
        }
    }

    /**
     * Тело страницы услуги: вводный абзац, «что входит» и общие для всех
     * услуг шаги работы.
     *
     * @param  array{intro: string, items: list<string>}  $content
     */
    private function renderBody(string $locale, array $content): string
    {
        $labels = [
            'kk' => ['Не кіреді', 'Қалай жұмыс істейміз', ['Өтінім мен қысқа бриф — 15 минут ішінде хабарласамыз', 'Құны мен мерзімін бекітіп, шарт жасаймыз', 'Жұмыс кезеңдерін көрсетіп, түзетулерді енгіземіз', 'Нәтижені тапсырып, кейін де қолдау көрсетеміз']],
            'ru' => ['Что входит', 'Как мы работаем', ['Заявка и короткий бриф — перезвоним за 15 минут', 'Фиксируем стоимость и сроки в договоре', 'Показываем результат по этапам и вносим правки', 'Сдаём работу и остаёмся на связи после запуска']],
            'en' => ['What’s included', 'How we work', ['Request and a short brief — we call back within 15 minutes', 'We fix the price and deadline in a contract', 'We show progress stage by stage and make revisions', 'We hand over the result and stay in touch afterwards']],
            'zh' => ['服务内容', '合作流程', ['提交申请并简要沟通——15 分钟内回电', '在合同中确定价格和工期', '分阶段展示成果并进行修改', '交付成果，并在之后持续提供支持']],
        ];

        [$included, $howWeWork, $steps] = $labels[$locale];

        $list = fn (array $lines, string $tag): string => "<{$tag}>".implode('', array_map(
            fn (string $line): string => '<li>'.e($line).'</li>',
            $lines,
        ))."</{$tag}>";

        return '<p>'.e($content['intro']).'</p>'
            .'<h2>'.e($included).'</h2>'.$list($content['items'], 'ul')
            .'<h2>'.e($howWeWork).'</h2>'.$list($steps, 'ol');
    }

    /**
     * @return array<string, array<string, string>>
     */
    private function descriptions(): array
    {
        return [
            'website-development' => [
                'kk' => 'Визитка, корпоративтік сайт немесе портал — дизайннан бастап іске қосуға дейін. Сайт телефонда жылдам ашылады және өтінім әкеледі.',
                'ru' => 'Сайт-визитка, корпоративный сайт или портал — от дизайна до запуска. Быстро открывается на телефоне и приносит заявки.',
                'en' => 'Business card sites, corporate websites and portals, from design to launch. Fast on mobile and built to bring in leads.',
                'zh' => '名片网站、企业网站或门户——从设计到上线。手机上打开快速，能带来客户询单。',
            ],
            'landing-page' => [
                'kk' => 'Бір өнімге немесе акцияға арналған бір беттік сайт. Жарнамадан келген адамды өтінімге дейін жеткізеді.',
                'ru' => 'Одностраничный сайт под один продукт или акцию. Доводит посетителя из рекламы до заявки.',
                'en' => 'A one-page site for a single product or offer that takes ad visitors all the way to an enquiry.',
                'zh' => '为单一产品或促销打造的单页网站，把广告访客转化为询单。',
            ],
            'creating-an-online-store' => [
                'kk' => 'Себеті, Kaspi Pay төлемі және жеткізуі бар интернет-дүкен. Тауар мен тапсырысты ыңғайлы панельден басқарасыз.',
                'ru' => 'Интернет-магазин с корзиной, оплатой Kaspi Pay и доставкой. Товары и заказы — в удобной панели.',
                'en' => 'An online store with a cart, Kaspi Pay payments and delivery. Manage products and orders from a simple dashboard.',
                'zh' => '带购物车、Kaspi Pay 支付和配送的网上商店，在便捷后台管理商品和订单。',
            ],
            'website-repair-restore' => [
                'kk' => 'Сайт ашылмаса, бұзылса немесе баяу жұмыс істесе — себебін тауып, қалпына келтіреміз және қайталанбауын қамтамасыз етеміз.',
                'ru' => 'Сайт не открывается, взломан или тормозит — найдём причину, восстановим и закроем уязвимость.',
                'en' => 'Site down, hacked or slow? We find the cause, restore it and close the hole so it doesn’t happen again.',
                'zh' => '网站打不开、被入侵或运行缓慢？我们查明原因、恢复网站并修补漏洞。',
            ],
            'design-redesign' => [
                'kk' => 'Ескірген сайт пен материалдарға жаңа келбет: заманауи дизайн, түсінікті құрылым, бренд тұтастығы.',
                'ru' => 'Новый облик для устаревшего сайта и материалов: современный дизайн, понятная структура, единый стиль бренда.',
                'en' => 'A fresh look for an outdated site and materials: modern design, clear structure and a consistent brand.',
                'zh' => '为过时的网站和物料焕新：现代设计、清晰结构、统一的品牌风格。',
            ],
            'rebranding' => [
                'kk' => 'Бизнес өсті, ал бренд ескі күйінде қалды ма? Атауы, логотипі мен стилін жаңартып, танымалдығын сақтаймыз.',
                'ru' => 'Бизнес вырос, а бренд остался прежним? Обновим логотип и стиль, сохранив узнаваемость.',
                'en' => 'Your business has grown but the brand hasn’t? We refresh the logo and style while keeping you recognisable.',
                'zh' => '业务成长了，品牌却停在原地？我们更新标志和风格，同时保留辨识度。',
            ],
            'create-brandbook' => [
                'kk' => 'Логотип, түстер, қаріптер және оларды қолдану ережелері бір құжатта — кез келген дизайнер брендпен дұрыс жұмыс істейді.',
                'ru' => 'Логотип, цвета, шрифты и правила их использования в одном документе — любой дизайнер будет работать с брендом правильно.',
                'en' => 'Logo, colours, typefaces and usage rules in one document, so any designer can work with your brand correctly.',
                'zh' => '把标志、色彩、字体及使用规范汇集成一份文档，任何设计师都能正确使用品牌。',
            ],
            'ux-ui-design' => [
                'kk' => 'Сайт пен қосымшаның интерфейсі: пайдаланушы не іздейтінін бірден табады, ал сіз көбірек өтінім аласыз.',
                'ru' => 'Интерфейсы сайтов и приложений, в которых пользователь сразу находит нужное, а вы получаете больше заявок.',
                'en' => 'Website and app interfaces where users find what they need at once, and you get more enquiries.',
                'zh' => '网站和应用界面设计：用户一眼找到所需，您获得更多询单。',
            ],
            'logo-design' => [
                'kk' => 'Есте қалатын, кез келген өлшемде анық көрінетін логотип. Үш нұсқа ұсынамыз, таңдағанын соңына дейін жетілдіреміз.',
                'ru' => 'Запоминающийся логотип, который хорошо смотрится в любом размере. Предложим три варианта и доведём выбранный до идеала.',
                'en' => 'A memorable logo that works at any size. We offer three concepts and polish the one you pick.',
                'zh' => '令人难忘、任何尺寸下都清晰的标志。提供三个方案，并把选中的方案打磨到位。',
            ],
            'server-optimization' => [
                'kk' => 'Сайт баяу ашыла ма? Сервер мен дерекқорды баптап, беттің жүктелуін бірнеше есе жылдамдатамыз.',
                'ru' => 'Сайт медленно открывается? Настроим сервер и базу данных и ускорим загрузку страниц в разы.',
                'en' => 'Slow website? We tune the server and database to make pages load several times faster.',
                'zh' => '网站打开慢？我们优化服务器和数据库，让页面加载快上数倍。',
            ],
            'server-lease' => [
                'kk' => 'Қазақстандағы және шетелдегі виртуалды және физикалық серверлер. Баптауы мен әкімшілігін өзімізге аламыз.',
                'ru' => 'Виртуальные и выделенные серверы в Казахстане и за рубежом. Настройку и администрирование берём на себя.',
                'en' => 'Virtual and dedicated servers in Kazakhstan and abroad. We handle setup and administration.',
                'zh' => '哈萨克斯坦及海外的虚拟和独立服务器，配置和运维由我们负责。',
            ],
            'installing-linux' => [
                'kk' => 'Ubuntu, Debian немесе CentOS орнатып, веб-сервер, дерекқор, пошта және қауіпсіздікті баптаймыз.',
                'ru' => 'Установим Ubuntu, Debian или CentOS и настроим веб-сервер, базу данных, почту и защиту.',
                'en' => 'We install Ubuntu, Debian or CentOS and set up the web server, database, mail and security.',
                'zh' => '安装 Ubuntu、Debian 或 CentOS，并配置 Web 服务器、数据库、邮件和安全防护。',
            ],
            'cleaning-the-server-from-viruses' => [
                'kk' => 'Сервер мен сайтты вирустан тазалап, жұмысын қалпына келтіреміз және қайта жұқтырмау үшін қорғаймыз.',
                'ru' => 'Очистим сервер и сайт от вирусов, восстановим работу и защитим от повторного заражения.',
                'en' => 'We remove malware from your server and site, restore service and protect against reinfection.',
                'zh' => '清除服务器和网站上的病毒，恢复运行，并防止再次感染。',
            ],
            'server-vulnerability-protection' => [
                'kk' => 'Серверді осал тұстарға тексеріп, кіру құқықтарын, файрволды және жаңартуларды реттейміз.',
                'ru' => 'Проверим сервер на уязвимости, наведём порядок с доступами, файрволом и обновлениями.',
                'en' => 'We audit the server for vulnerabilities and sort out access rights, the firewall and updates.',
                'zh' => '检查服务器漏洞，规范访问权限、防火墙和系统更新。',
            ],
            'ddos-protection' => [
                'kk' => 'Сайт пен қосымшаны DDoS шабуылынан қорғау: трафикті сүзгілеу, шабуыл кезінде де сайт жұмыс істейді.',
                'ru' => 'Защита сайтов и приложений от DDoS: фильтруем трафик, и сайт работает даже во время атаки.',
                'en' => 'DDoS protection for sites and apps: we filter traffic so your site stays up even under attack.',
                'zh' => '为网站和应用提供 DDoS 防护：过滤流量，即使遭受攻击网站也能正常运行。',
            ],
            'contextual-advertising' => [
                'kk' => 'Google Ads және Яндекс Директ: өніміңізді дәл қазір іздеп жүрген адамдарға көрсетеміз. Бюджеттің әр теңгесі есепте.',
                'ru' => 'Google Ads и Яндекс Директ: показываем ваш продукт тем, кто ищет его прямо сейчас. Каждый тенге бюджета — в отчёте.',
                'en' => 'Google Ads and Yandex Direct: we show your product to people searching for it right now, with every tenge reported.',
                'zh' => 'Google Ads 和 Yandex Direct：把您的产品展示给正在搜索的人，每一笔预算都有报告。',
            ],
            'launch-a-business-page-on-a-social-network' => [
                'kk' => 'Instagram, Facebook, TikTok-та бизнес парақша ашып, рәсімдейміз: сипаттама, байланыс, бірінші жарияланымдар.',
                'ru' => 'Создадим и оформим бизнес-страницу в Instagram, Facebook или TikTok: описание, контакты, первые публикации.',
                'en' => 'We create and design your business page on Instagram, Facebook or TikTok: bio, contacts and first posts.',
                'zh' => '在 Instagram、Facebook 或 TikTok 开设并装修商业主页：简介、联系方式和首批内容。',
            ],
            'targeting-retargeting-advertising' => [
                'kk' => 'Instagram мен Facebook-та жарнаманы сіздің клиентіңізге ғана көрсетеміз, ал сайтқа кіргендерді қайта қайтарамыз.',
                'ru' => 'Реклама в Instagram и Facebook только вашей аудитории, а тех, кто уже был на сайте, возвращаем ретаргетингом.',
                'en' => 'Instagram and Facebook ads aimed only at your audience, with retargeting to bring back past visitors.',
                'zh' => '在 Instagram 和 Facebook 上只向目标受众投放广告，并通过再营销召回访问过网站的人。',
            ],
            'add-business-information-on-maps' => [
                'kk' => 'Бизнесіңізді 2ГИС, Google Maps және Яндекс Карталарға қосамыз — клиенттер сізді жақын маңнан табады.',
                'ru' => 'Добавим бизнес в 2ГИС, Google Maps и Яндекс Карты — клиенты найдут вас рядом с собой.',
                'en' => 'We add your business to 2GIS, Google Maps and Yandex Maps so nearby customers can find you.',
                'zh' => '把您的商家添加到 2GIS、Google 地图和 Yandex 地图，让附近的客户找到您。',
            ],
            'professional-photo-video-shooting' => [
                'kk' => 'Сайт, каталог және әлеуметтік желіге арналған өнім, интерьер және команда түсірілімі.',
                'ru' => 'Съёмка товаров, интерьеров и команды для сайта, каталога и соцсетей.',
                'en' => 'Product, interior and team photo and video shoots for your website, catalogue and social media.',
                'zh' => '为网站、产品目录和社交媒体拍摄商品、室内和团队照片及视频。',
            ],
            'photo-editing' => [
                'kk' => 'Фонды кесу, түсті түзету, ретушь: маркетплейс пен сайтқа дайын суреттер.',
                'ru' => 'Вырезка фона, цветокоррекция, ретушь: фото, готовые для маркетплейсов и сайта.',
                'en' => 'Background removal, colour correction and retouching: photos ready for marketplaces and your site.',
                'zh' => '抠图去背景、调色、精修：可直接用于电商平台和网站的图片。',
            ],
            'video-editing' => [
                'kk' => 'Reels, жарнамалық ролик және презентациялық видео монтажы: субтитр, музыка, графика.',
                'ru' => 'Монтаж Reels, рекламных роликов и презентационных видео: субтитры, музыка, графика.',
                'en' => 'Editing Reels, ads and presentation videos, with subtitles, music and graphics.',
                'zh' => '剪辑 Reels、广告片和宣传视频：字幕、音乐、图形。',
            ],
            'animation-presentation' => [
                'kk' => 'Өнім немесе қызметті 60 секундта түсіндіретін анимациялық ролик пен презентация.',
                'ru' => 'Анимационные ролики и презентации, которые объясняют продукт за 60 секунд.',
                'en' => 'Animated videos and presentations that explain your product in 60 seconds.',
                'zh' => '用 60 秒讲清产品的动画视频和演示文稿。',
            ],
            'ios-app-development' => [
                'kk' => 'iPhone мен iPad-қа арналған қосымша: дизайн, әзірлеу және App Store-ға жариялау.',
                'ru' => 'Приложения для iPhone и iPad: дизайн, разработка и публикация в App Store.',
                'en' => 'iPhone and iPad apps: design, development and App Store release.',
                'zh' => 'iPhone 和 iPad 应用：设计、开发并发布到 App Store。',
            ],
            'android-app-development' => [
                'kk' => 'Android қосымшасы: дизайн, әзірлеу, сайтпен және төлем жүйесімен байланыс, Google Play-ға жариялау.',
                'ru' => 'Приложения для Android: дизайн, разработка, связь с сайтом и оплатой, публикация в Google Play.',
                'en' => 'Android apps: design, development, website and payment integration, and Google Play release.',
                'zh' => 'Android 应用：设计、开发、对接网站和支付，并发布到 Google Play。',
            ],
        ];
    }

    /**
     * Тексты для услуг, у которых на старом сайте страница была пустой.
     *
     * @return array<string, array<string, array{intro: string, items: list<string>}>>
     */
    private function bodies(): array
    {
        return [
            'logo-design' => [
                'kk' => ['intro' => 'Логотип — клиент сізді бірінші көретін белгі. Біз бизнесіңізді, бәсекелестерді және аудиторияны зерттеп, визиткада да, билбордта да анық көрінетін белгі жасаймыз.', 'items' => ['Бриф және бәсекелестер талдауы', 'Таңдауға 3 нұсқа', '2 түзету кезеңі', 'Түрлі-түсті, ақ-қара және инверсия нұсқалары', 'AI, SVG, PDF, PNG файлдары']],
                'ru' => ['intro' => 'Логотип — первое, что клиент видит о вас. Мы изучаем бизнес, конкурентов и аудиторию и делаем знак, который одинаково хорошо читается на визитке и на билборде.', 'items' => ['Бриф и анализ конкурентов', '3 варианта на выбор', '2 круга правок', 'Цветная, чёрно-белая и инверсная версии', 'Файлы AI, SVG, PDF, PNG']],
                'en' => ['intro' => 'Your logo is the first thing customers see. We study your business, competitors and audience and create a mark that reads equally well on a business card and a billboard.', 'items' => ['Brief and competitor review', '3 concepts to choose from', '2 rounds of revisions', 'Colour, black-and-white and inverted versions', 'AI, SVG, PDF and PNG files']],
                'zh' => ['intro' => '标志是客户对您的第一印象。我们研究您的业务、竞争对手和受众，设计出在名片和广告牌上同样清晰的标志。', 'items' => ['需求沟通与竞品分析', '3 个方案可选', '2 轮修改', '彩色、黑白和反白版本', 'AI、SVG、PDF、PNG 文件']],
            ],
            'rebranding' => [
                'kk' => ['intro' => 'Ребрендинг — бәрін нөлден бастау емес. Клиенттер таныған белгілерді сақтап, бренд келбетін бүгінгі бизнесіңізге сәйкестендіреміз.', 'items' => ['Қазіргі брендті талдау', 'Жаңартылған логотип пен түстер', 'Сайт пен әлеуметтік желіге арналған жаңа макеттер', 'Жаңа стильге көшу жоспары']],
                'ru' => ['intro' => 'Ребрендинг — это не всё с нуля. Мы сохраняем то, по чему вас уже узнают, и приводим облик бренда в соответствие с сегодняшним бизнесом.', 'items' => ['Аудит текущего бренда', 'Обновлённые логотип и цвета', 'Новые макеты для сайта и соцсетей', 'План перехода на новый стиль']],
                'en' => ['intro' => 'Rebranding doesn’t mean starting from scratch. We keep what customers already recognise and bring your brand in line with the business you are today.', 'items' => ['Audit of the current brand', 'Refreshed logo and colours', 'New layouts for the website and social media', 'Roll-out plan for the new style']],
                'zh' => ['intro' => '品牌重塑并非从零开始。我们保留客户已经熟悉的元素，让品牌形象与如今的业务相匹配。', 'items' => ['现有品牌评估', '更新后的标志和色彩', '网站和社交媒体的新设计稿', '新风格切换计划']],
            ],
            'server-optimization' => [
                'kk' => ['intro' => 'Беттің әр секунд кешігуі сатылымды азайтады. Біз сервердің, веб-сервердің және дерекқордың баяулайтын жерін тауып, жүктеуді жылдамдатамыз.', 'items' => ['Жүктеме мен баяу сұраныстарды талдау', 'Nginx, PHP-FPM және MySQL баптау', 'Кэш пен сығуды қосу', 'Жұмысқа дейінгі және кейінгі жылдамдық есебі']],
                'ru' => ['intro' => 'Каждая лишняя секунда загрузки снижает продажи. Мы находим, где тормозит сервер, веб-сервер или база данных, и ускоряем загрузку.', 'items' => ['Анализ нагрузки и медленных запросов', 'Настройка Nginx, PHP-FPM и MySQL', 'Кэширование и сжатие', 'Отчёт о скорости до и после']],
                'en' => ['intro' => 'Every extra second of loading costs sales. We find where the server, web server or database slows down and speed it up.', 'items' => ['Load and slow-query analysis', 'Nginx, PHP-FPM and MySQL tuning', 'Caching and compression', 'Before-and-after speed report']],
                'zh' => ['intro' => '页面每多加载一秒都会影响销售。我们找出服务器、Web 服务器或数据库的瓶颈并提速。', 'items' => ['负载和慢查询分析', '优化 Nginx、PHP-FPM 和 MySQL', '启用缓存与压缩', '优化前后速度报告']],
            ],
            'server-lease' => [
                'kk' => ['intro' => 'Жобаңызға лайық серверді таңдап, баптап, жұмысын бақылаймыз. Сізге тек сайтпен айналысу қалады.', 'items' => ['Жүктемеге қарай сервер таңдау', 'Қазақстандағы немесе Еуропадағы дата-орталық', 'Орнату, баптау және SSL', 'Резервтік көшірме және бақылау']],
                'ru' => ['intro' => 'Подберём сервер под ваш проект, настроим его и будем следить за работой. Вам остаётся заниматься только сайтом.', 'items' => ['Подбор конфигурации под нагрузку', 'Дата-центр в Казахстане или Европе', 'Установка, настройка и SSL', 'Резервные копии и мониторинг']],
                'en' => ['intro' => 'We pick a server that suits your project, set it up and keep an eye on it, so you only have to think about your website.', 'items' => ['Configuration sized to your load', 'Data centre in Kazakhstan or Europe', 'Installation, setup and SSL', 'Backups and monitoring']],
                'zh' => ['intro' => '我们为您的项目挑选合适的服务器，完成配置并持续监控，您只需专注于网站本身。', 'items' => ['按负载选择配置', '哈萨克斯坦或欧洲数据中心', '安装、配置和 SSL', '备份与监控']],
            ],
            'installing-linux' => [
                'kk' => ['intro' => 'Таза серверді сайт пен қосымшаға дайын жұмыс ортасына айналдырамыз: қажетті бағдарламалар, қауіпсіздік және автоматты жаңартулар.', 'items' => ['Ubuntu, Debian немесе CentOS орнату', 'Nginx/Apache, PHP, MySQL/PostgreSQL', 'Файрвол және SSH кілттері', 'Резервтік көшірмені баптау']],
                'ru' => ['intro' => 'Превратим чистый сервер в готовую рабочую среду для сайта или приложения: нужное ПО, защита и автоматические обновления.', 'items' => ['Установка Ubuntu, Debian или CentOS', 'Nginx/Apache, PHP, MySQL/PostgreSQL', 'Файрвол и вход по SSH-ключам', 'Настройка резервного копирования']],
                'en' => ['intro' => 'We turn a blank server into a ready environment for your website or app: the software you need, security and automatic updates.', 'items' => ['Ubuntu, Debian or CentOS installation', 'Nginx/Apache, PHP, MySQL/PostgreSQL', 'Firewall and SSH key login', 'Backup setup']],
                'zh' => ['intro' => '把一台空服务器变成可直接运行网站或应用的环境：所需软件、安全防护和自动更新。', 'items' => ['安装 Ubuntu、Debian 或 CentOS', 'Nginx/Apache、PHP、MySQL/PostgreSQL', '防火墙和 SSH 密钥登录', '配置备份']],
            ],
            'contextual-advertising' => [
                'kk' => ['intro' => 'Контекстік жарнама сіздің өніміңізді Google мен Яндексте дәл қазір іздеп жүрген адамға көрсетеді. Біз бюджетті тек өтінім әкелетін сұраныстарға жұмсаймыз.', 'items' => ['Кілт сөздер мен минус-сөздер жинау', 'Жарнама мәтіндері мен кеңейтімдер', 'Конверсия мен қоңырауды бақылау', 'Апта сайын ставкаларды түзету', 'Ай сайын түсінікті есеп']],
                'ru' => ['intro' => 'Контекстная реклама показывает ваш продукт тем, кто ищет его в Google и Яндексе прямо сейчас. Мы тратим бюджет только на запросы, которые приносят заявки.', 'items' => ['Сбор ключевых и минус-слов', 'Тексты объявлений и расширения', 'Отслеживание конверсий и звонков', 'Еженедельная корректировка ставок', 'Понятный ежемесячный отчёт']],
                'en' => ['intro' => 'Search ads show your product to people looking for it on Google and Yandex right now. We spend the budget only on searches that bring enquiries.', 'items' => ['Keyword and negative keyword research', 'Ad copy and extensions', 'Conversion and call tracking', 'Weekly bid adjustments', 'Clear monthly report']],
                'zh' => ['intro' => '搜索广告把您的产品展示给正在 Google 和 Yandex 上搜索的人。我们只把预算花在能带来询单的搜索词上。', 'items' => ['收集关键词与否定关键词', '广告文案与附加信息', '转化和来电跟踪', '每周调整出价', '清晰的月度报告']],
            ],
            'professional-photo-video-shooting' => [
                'kk' => ['intro' => 'Жақсы фото сайт пен жарнаманың нәтижесін бірден арттырады. Түсірілімді сценарийден бастап дайын файлдарға дейін өзіміз ұйымдастырамыз.', 'items' => ['Түсірілім жоспары мен референстер', 'Студияда немесе сіздің кеңсеңізде түсіру', 'Өнім, интерьер және команда фотосы', 'Қысқа видео және Reels', 'Өңделген файлдар 5 жұмыс күнінде']],
                'ru' => ['intro' => 'Хорошие фото сразу поднимают отдачу сайта и рекламы. Организуем съёмку сами — от сценария до готовых файлов.', 'items' => ['План съёмки и референсы', 'Съёмка в студии или у вас в офисе', 'Фото товаров, интерьеров и команды', 'Короткие видео и Reels', 'Обработанные файлы за 5 рабочих дней']],
                'en' => ['intro' => 'Good photos instantly lift the results of your website and ads. We organise the whole shoot, from the plan to the finished files.', 'items' => ['Shot list and references', 'Shooting in a studio or at your office', 'Product, interior and team photos', 'Short videos and Reels', 'Edited files within 5 working days']],
                'zh' => ['intro' => '好照片能立刻提升网站和广告的效果。我们负责整个拍摄，从方案到成片。', 'items' => ['拍摄方案与参考图', '在影棚或您的办公室拍摄', '商品、室内和团队照片', '短视频和 Reels', '5 个工作日内交付精修文件']],
            ],
            'photo-editing' => [
                'kk' => ['intro' => 'Маркетплейс, сайт және каталог талаптарына сай суреттер: бірдей фон, дұрыс түс, таза жиектер.', 'items' => ['Фонды кесу және ауыстыру', 'Түсті түзету', 'Ретушь және ақауларды кетіру', 'Kaspi, Wildberries және сайт өлшемдеріне келтіру']],
                'ru' => ['intro' => 'Фото под требования маркетплейсов, сайта и каталога: одинаковый фон, правильный цвет, чистые края.', 'items' => ['Вырезка и замена фона', 'Цветокоррекция', 'Ретушь и удаление дефектов', 'Подгонка под размеры Kaspi, Wildberries и сайта']],
                'en' => ['intro' => 'Photos that meet marketplace, website and catalogue requirements: consistent backgrounds, true colours and clean edges.', 'items' => ['Background removal and replacement', 'Colour correction', 'Retouching and defect removal', 'Resizing for Kaspi, Wildberries and your site']],
                'zh' => ['intro' => '符合电商平台、网站和目录要求的图片：统一背景、准确色彩、干净边缘。', 'items' => ['抠图和更换背景', '调色', '精修和去瑕疵', '按 Kaspi、Wildberries 和网站尺寸裁切']],
            ],
            'animation-presentation' => [
                'kk' => ['intro' => 'Күрделі өнімді қарапайым тілмен түсіндіретін анимация мен презентация. Сайтқа, көрмеге және инвесторлармен кездесуге жарайды.', 'items' => ['Сценарий және раскадровка', '2D анимация және моушн-графика', 'Дикторлық мәтін және музыка', 'Презентация дизайны (PowerPoint, Keynote, Figma)']],
                'ru' => ['intro' => 'Анимация и презентации, которые объясняют сложный продукт простыми словами. Подходят для сайта, выставки и встречи с инвесторами.', 'items' => ['Сценарий и раскадровка', '2D-анимация и моушн-графика', 'Дикторская озвучка и музыка', 'Дизайн презентаций (PowerPoint, Keynote, Figma)']],
                'en' => ['intro' => 'Animations and presentations that explain a complex product in plain words, for your website, trade shows or investor meetings.', 'items' => ['Script and storyboard', '2D animation and motion graphics', 'Voice-over and music', 'Presentation design (PowerPoint, Keynote, Figma)']],
                'zh' => ['intro' => '用通俗语言讲清复杂产品的动画和演示文稿，适用于网站、展会和投资人会议。', 'items' => ['脚本和分镜', '2D 动画与动态图形', '配音和音乐', '演示文稿设计（PowerPoint、Keynote、Figma）']],
            ],
        ];
    }
}
