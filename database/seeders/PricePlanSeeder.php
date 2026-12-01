<?php

namespace Database\Seeders;

use App\Models\PricePlan;
use Illuminate\Database\Seeder;

/**
 * Стартовые пакеты страницы «Бағалар» (/prices) на четырёх языках.
 *
 * Цены сайтов — те же, что у типов сайтов в калькуляторе (ContentSeeder),
 * SEO — «от 60 000 ₸», как в тексте об SEO. Остальные цены — ориентиры
 * для старта: их проверяют и правят в админке («Пакеты (страница цен)»).
 *
 * Идемпотентный: ключ записи — раздел + порядковый номер внутри него.
 * Запускать отдельно: `php artisan db:seed --class=PricePlanSeeder`.
 * Повторный запуск ВЕРНЁТ исходные тексты и цены у этих пакетов.
 */
class PricePlanSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->plans() as $category => $plans) {
            foreach ($plans as $index => $plan) {
                PricePlan::updateOrCreate(
                    ['category' => $category, 'sort' => $index],
                    [
                        'name' => $plan['name'],
                        'term' => $plan['term'],
                        'features' => array_map(fn (array $lines): string => implode("\n", $lines), $plan['features']),
                        'price' => $plan['price'],
                        'period' => $plan['period'],
                        'is_popular' => $plan['popular'] ?? false,
                        'is_active' => true,
                    ],
                );
            }
        }
    }

    /**
     * @return array<string, list<array{name: array<string, string>, term: array<string, string>, features: array<string, list<string>>, price: int, period: string, popular?: bool}>>
     */
    private function plans(): array
    {
        return [
            'website' => [
                [
                    'price' => 150000, 'period' => 'once',
                    'name' => ['kk' => 'Landing Page', 'ru' => 'Лендинг', 'en' => 'Landing page', 'zh' => '落地页'],
                    'term' => ['kk' => '7 жұмыс күнінен', 'ru' => 'от 7 рабочих дней', 'en' => 'from 7 working days', 'zh' => '7 个工作日起'],
                    'features' => [
                        'kk' => ['Бір беттік сатушы құрылым', 'Телефонға бейімделген дизайн', 'Өтінім формасы және WhatsApp батырмасы', 'Google Analytics / Яндекс.Метрика', 'SSL сертификат және жариялау'],
                        'ru' => ['Одностраничная продающая структура', 'Адаптивный дизайн под телефоны', 'Форма заявки и кнопка WhatsApp', 'Google Analytics / Яндекс.Метрика', 'SSL-сертификат и публикация'],
                        'en' => ['One-page sales structure', 'Mobile-friendly design', 'Lead form and WhatsApp button', 'Google Analytics / Yandex Metrica', 'SSL certificate and launch'],
                        'zh' => ['单页销售结构', '适配手机的设计', '申请表单和 WhatsApp 按钮', 'Google Analytics / Yandex Metrica', 'SSL 证书与上线'],
                    ],
                ],
                [
                    'price' => 180000, 'period' => 'once',
                    'name' => ['kk' => 'Визитка сайт', 'ru' => 'Сайт-визитка', 'en' => 'Business card site', 'zh' => '名片网站'],
                    'term' => ['kk' => '10 жұмыс күнінен', 'ru' => 'от 10 рабочих дней', 'en' => 'from 10 working days', 'zh' => '10 个工作日起'],
                    'features' => [
                        'kk' => ['5 бетке дейін: компания, қызметтер, байланыс', 'Әкімшілік панель — мәтінді өзіңіз өзгертесіз', 'Картадағы мекенжай және байланыс формасы', 'Базалық SEO баптау', '1 ай тегін техқолдау'],
                        'ru' => ['До 5 страниц: компания, услуги, контакты', 'Админ-панель — тексты меняете сами', 'Адрес на карте и форма обратной связи', 'Базовая SEO-настройка', '1 месяц техподдержки бесплатно'],
                        'en' => ['Up to 5 pages: company, services, contacts', 'Admin panel to edit texts yourself', 'Map location and contact form', 'Basic SEO setup', '1 month of free support'],
                        'zh' => ['最多 5 个页面：公司、服务、联系方式', '后台管理，可自行修改文字', '地图位置和联系表单', '基础 SEO 设置', '免费技术支持 1 个月'],
                    ],
                ],
                [
                    'price' => 250000, 'period' => 'once',
                    'name' => ['kk' => 'Каталог сайт', 'ru' => 'Сайт-каталог', 'en' => 'Catalogue site', 'zh' => '产品目录网站'],
                    'term' => ['kk' => '14 жұмыс күнінен', 'ru' => 'от 14 рабочих дней', 'en' => 'from 14 working days', 'zh' => '14 个工作日起'],
                    'features' => [
                        'kk' => ['Санаттар мен сүзгілері бар каталог', 'Тауар карточкалары: фото, сипаттама, баға', 'Excel арқылы тауар жүктеу', 'Тауар бойынша өтінім формасы', 'Базалық SEO баптау'],
                        'ru' => ['Каталог с категориями и фильтрами', 'Карточки товаров: фото, описание, цена', 'Загрузка товаров из Excel', 'Заявка прямо из карточки товара', 'Базовая SEO-настройка'],
                        'en' => ['Catalogue with categories and filters', 'Product cards: photos, description, price', 'Product import from Excel', 'Enquiry form on each product', 'Basic SEO setup'],
                        'zh' => ['带分类和筛选的产品目录', '商品卡片：图片、描述、价格', '通过 Excel 导入商品', '商品页直接提交询价', '基础 SEO 设置'],
                    ],
                ],
                [
                    'price' => 280000, 'period' => 'once', 'popular' => true,
                    'name' => ['kk' => 'Интернет-дүкен', 'ru' => 'Интернет-магазин', 'en' => 'Online store', 'zh' => '网上商店'],
                    'term' => ['kk' => '18 жұмыс күнінен', 'ru' => 'от 18 рабочих дней', 'en' => 'from 18 working days', 'zh' => '18 个工作日起'],
                    'features' => [
                        'kk' => ['Себет, тапсырыс беру және жеке кабинет', 'Kaspi Pay және банк карталарымен төлем', 'Жеткізу әдістері мен бағасы', 'Тапсырыстар туралы хабарландыру', 'Тауарлар мен тапсырыстарды басқару панелі'],
                        'ru' => ['Корзина, оформление заказа, личный кабинет', 'Оплата Kaspi Pay и банковскими картами', 'Способы и стоимость доставки', 'Уведомления о новых заказах', 'Панель управления товарами и заказами'],
                        'en' => ['Cart, checkout and customer accounts', 'Kaspi Pay and bank card payments', 'Delivery options and rates', 'New order notifications', 'Products and orders dashboard'],
                        'zh' => ['购物车、下单和个人中心', 'Kaspi Pay 及银行卡支付', '配送方式与运费', '新订单通知', '商品与订单管理后台'],
                    ],
                ],
                [
                    'price' => 350000, 'period' => 'once',
                    'name' => ['kk' => 'Корпоративтік сайт', 'ru' => 'Корпоративный сайт', 'en' => 'Corporate website', 'zh' => '企业网站'],
                    'term' => ['kk' => '20 жұмыс күнінен', 'ru' => 'от 20 рабочих дней', 'en' => 'from 20 working days', 'zh' => '20 个工作日起'],
                    'features' => [
                        'kk' => ['Бірегей дизайн, шаблонсыз', 'Жаңалықтар, жобалар, команда, бос орындар', '2–3 тіл', 'CRM немесе 1С-пен байланыс', 'Толық SEO құрылымы'],
                        'ru' => ['Уникальный дизайн без шаблонов', 'Новости, проекты, команда, вакансии', '2–3 языковые версии', 'Интеграция с CRM или 1С', 'Полная SEO-структура'],
                        'en' => ['Custom design, no templates', 'News, projects, team, careers', '2–3 language versions', 'CRM or 1C integration', 'Full SEO structure'],
                        'zh' => ['独特设计，不用模板', '新闻、项目、团队、招聘', '2–3 种语言版本', '对接 CRM 或 1C', '完整的 SEO 结构'],
                    ],
                ],
                [
                    'price' => 450000, 'period' => 'once',
                    'name' => ['kk' => 'Портал / жеке жоба', 'ru' => 'Портал / индивидуальный проект', 'en' => 'Portal / custom project', 'zh' => '门户 / 定制项目'],
                    'term' => ['kk' => '25 жұмыс күнінен', 'ru' => 'от 25 рабочих дней', 'en' => 'from 25 working days', 'zh' => '25 个工作日起'],
                    'features' => [
                        'kk' => ['Техникалық тапсырма мен прототип', 'Пайдаланушылардың жеке кабинеті', 'Сыртқы жүйелермен API арқылы байланыс', 'Жоғары жүктемеге есептелген сервер', 'Іске қосқаннан кейін қолдау'],
                        'ru' => ['Техническое задание и прототип', 'Личные кабинеты пользователей', 'Интеграции с внешними системами по API', 'Сервер под высокую нагрузку', 'Сопровождение после запуска'],
                        'en' => ['Specification and prototype', 'User accounts', 'API integrations with external systems', 'Server sized for heavy traffic', 'Post-launch support'],
                        'zh' => ['技术任务书和原型', '用户个人中心', '通过 API 对接外部系统', '可承受高负载的服务器', '上线后的维护'],
                    ],
                ],
            ],

            'support' => [
                [
                    'price' => 30000, 'period' => 'month',
                    'name' => ['kk' => 'Базалық техқолдау', 'ru' => 'Базовая техподдержка', 'en' => 'Basic support', 'zh' => '基础技术支持'],
                    'term' => ['kk' => 'Айына 5 сағатқа дейін жұмыс', 'ru' => 'До 5 часов работ в месяц', 'en' => 'Up to 5 hours of work a month', 'zh' => '每月最多 5 小时工作'],
                    'features' => [
                        'kk' => ['Мәтін, сурет және баға жаңарту', 'Апта сайын резервтік көшірме', 'CMS пен плагиндерді жаңарту', 'Сайттың жұмысын тәулік бойы бақылау'],
                        'ru' => ['Обновление текстов, фото и цен', 'Еженедельные резервные копии', 'Обновление CMS и плагинов', 'Круглосуточный мониторинг доступности'],
                        'en' => ['Updates to texts, photos and prices', 'Weekly backups', 'CMS and plugin updates', '24/7 uptime monitoring'],
                        'zh' => ['更新文字、图片和价格', '每周备份', '更新 CMS 和插件', '全天候可用性监控'],
                    ],
                ],
                [
                    'price' => 70000, 'period' => 'month', 'popular' => true,
                    'name' => ['kk' => 'Кеңейтілген техқолдау', 'ru' => 'Расширенная техподдержка', 'en' => 'Extended support', 'zh' => '高级技术支持'],
                    'term' => ['kk' => 'Айына 15 сағатқа дейін жұмыс', 'ru' => 'До 15 часов работ в месяц', 'en' => 'Up to 15 hours of work a month', 'zh' => '每月最多 15 小时工作'],
                    'features' => [
                        'kk' => ['Базалық тарифтің бәрі', 'Жаңа бет пен блок қосу', 'Күн сайын резервтік көшірме', 'Жылдамдық пен қауіпсіздік тексерісі', 'Жеке менеджер, жауап 1 сағат ішінде'],
                        'ru' => ['Всё из базового тарифа', 'Новые страницы и блоки', 'Ежедневные резервные копии', 'Проверка скорости и безопасности', 'Личный менеджер, ответ в течение часа'],
                        'en' => ['Everything in Basic', 'New pages and sections', 'Daily backups', 'Speed and security checks', 'Dedicated manager, reply within an hour'],
                        'zh' => ['包含基础套餐全部内容', '新增页面和板块', '每日备份', '速度与安全检查', '专属经理，1 小时内回复'],
                    ],
                ],
                [
                    'price' => 25000, 'period' => 'year',
                    'name' => ['kk' => 'Хостинг, домен және SSL', 'ru' => 'Хостинг, домен и SSL', 'en' => 'Hosting, domain and SSL', 'zh' => '主机、域名和 SSL'],
                    'term' => ['kk' => 'Жылына бір рет төлем', 'ru' => 'Оплата раз в год', 'en' => 'Paid once a year', 'zh' => '每年付费一次'],
                    'features' => [
                        'kk' => ['.kz доменін ұзарту', 'Қазақстандағы жылдам сервер', 'SSL сертификат', 'Корпоративтік пошта баптау'],
                        'ru' => ['Продление домена .kz', 'Быстрый сервер в Казахстане', 'SSL-сертификат', 'Настройка корпоративной почты'],
                        'en' => ['.kz domain renewal', 'Fast server in Kazakhstan', 'SSL certificate', 'Business email setup'],
                        'zh' => ['.kz 域名续费', '哈萨克斯坦境内的高速服务器', 'SSL 证书', '企业邮箱设置'],
                    ],
                ],
            ],

            'seo' => [
                [
                    'price' => 50000, 'period' => 'once',
                    'name' => ['kk' => 'SEO аудит', 'ru' => 'SEO-аудит', 'en' => 'SEO audit', 'zh' => 'SEO 审计'],
                    'term' => ['kk' => '5 жұмыс күні', 'ru' => '5 рабочих дней', 'en' => '5 working days', 'zh' => '5 个工作日'],
                    'features' => [
                        'kk' => ['Техникалық қателерді тексеру', 'Бәсекелестерді талдау', 'Жылдамдық пен мобильді нұсқа', 'Нақты тапсырмалар тізімі бар есеп'],
                        'ru' => ['Поиск технических ошибок', 'Анализ конкурентов', 'Скорость и мобильная версия', 'Отчёт со списком конкретных задач'],
                        'en' => ['Technical error check', 'Competitor analysis', 'Speed and mobile version', 'Report with a concrete to-do list'],
                        'zh' => ['检查技术错误', '竞争对手分析', '速度与移动版', '附具体任务清单的报告'],
                    ],
                ],
                [
                    'price' => 60000, 'period' => 'month',
                    'name' => ['kk' => 'SEO Старт', 'ru' => 'SEO Старт', 'en' => 'SEO Start', 'zh' => 'SEO 入门'],
                    'term' => ['kk' => '3 айдан бастап', 'ru' => 'от 3 месяцев', 'en' => 'from 3 months', 'zh' => '3 个月起'],
                    'features' => [
                        'kk' => ['30 кілт сөзге дейін', 'Мета-тегтер мен құрылымды түзету', 'Google мен Яндексте тіркеу', 'Ай сайын позиция есебі'],
                        'ru' => ['До 30 ключевых запросов', 'Мета-теги и исправление структуры', 'Подключение Google и Яндекс', 'Ежемесячный отчёт о позициях'],
                        'en' => ['Up to 30 keywords', 'Meta tags and structure fixes', 'Google and Yandex webmaster setup', 'Monthly ranking report'],
                        'zh' => ['最多 30 个关键词', 'Meta 标签与结构优化', '接入 Google 和 Yandex', '每月排名报告'],
                    ],
                ],
                [
                    'price' => 120000, 'period' => 'month', 'popular' => true,
                    'name' => ['kk' => 'SEO Бизнес', 'ru' => 'SEO Бизнес', 'en' => 'SEO Business', 'zh' => 'SEO 商务'],
                    'term' => ['kk' => '6 айдан бастап', 'ru' => 'от 6 месяцев', 'en' => 'from 6 months', 'zh' => '6 个月起'],
                    'features' => [
                        'kk' => ['100 кілт сөзге дейін', 'Айына 4 SEO-мақала', 'Сыртқы сілтемелер', 'Google Maps және 2ГИС карточкалары', 'Ай сайын трафик пен өтінім есебі'],
                        'ru' => ['До 100 ключевых запросов', '4 SEO-статьи в месяц', 'Внешние ссылки', 'Карточки в Google Maps и 2ГИС', 'Ежемесячный отчёт по трафику и заявкам'],
                        'en' => ['Up to 100 keywords', '4 SEO articles a month', 'Link building', 'Google Maps and 2GIS listings', 'Monthly traffic and leads report'],
                        'zh' => ['最多 100 个关键词', '每月 4 篇 SEO 文章', '外部链接建设', 'Google Maps 和 2GIS 商家信息', '每月流量与询单报告'],
                    ],
                ],
            ],

            'ads' => [
                [
                    'price' => 80000, 'period' => 'month',
                    'name' => ['kk' => 'Google Ads', 'ru' => 'Google Ads', 'en' => 'Google Ads', 'zh' => 'Google Ads'],
                    'term' => ['kk' => 'Жарнама бюджеті бөлек', 'ru' => 'Рекламный бюджет отдельно', 'en' => 'Ad budget not included', 'zh' => '广告预算另计'],
                    'features' => [
                        'kk' => ['Іздеу және Performance Max науқандары', 'Кілт сөздер мен минус-сөздер', 'Конверсияларды баптау', 'Апта сайын ставка мен мәтінді түзету', 'Ай сайын есеп'],
                        'ru' => ['Поисковые кампании и Performance Max', 'Ключевые и минус-слова', 'Настройка конверсий', 'Еженедельная корректировка ставок и текстов', 'Ежемесячный отчёт'],
                        'en' => ['Search and Performance Max campaigns', 'Keywords and negative keywords', 'Conversion tracking', 'Weekly bid and copy tuning', 'Monthly report'],
                        'zh' => ['搜索广告和 Performance Max', '关键词与否定关键词', '转化跟踪设置', '每周调整出价和文案', '每月报告'],
                    ],
                ],
                [
                    'price' => 80000, 'period' => 'month',
                    'name' => ['kk' => 'Яндекс Директ', 'ru' => 'Яндекс Директ', 'en' => 'Yandex Direct', 'zh' => 'Yandex Direct'],
                    'term' => ['kk' => 'Жарнама бюджеті бөлек', 'ru' => 'Рекламный бюджет отдельно', 'en' => 'Ad budget not included', 'zh' => '广告预算另计'],
                    'features' => [
                        'kk' => ['Іздеу және ЖЖЖ жарнамасы', 'Ретаргетинг', 'Метрикадағы мақсаттар', 'Ай сайын есеп'],
                        'ru' => ['Поиск и рекламная сеть Яндекса', 'Ретаргетинг', 'Цели в Метрике', 'Ежемесячный отчёт'],
                        'en' => ['Search and Yandex ad network', 'Retargeting', 'Goals in Metrica', 'Monthly report'],
                        'zh' => ['搜索与 Yandex 广告网络', '再营销', 'Metrica 目标设置', '每月报告'],
                    ],
                ],
                [
                    'price' => 100000, 'period' => 'month', 'popular' => true,
                    'name' => ['kk' => 'Instagram және Facebook таргет', 'ru' => 'Таргет Instagram и Facebook', 'en' => 'Instagram & Facebook ads', 'zh' => 'Instagram 和 Facebook 定向广告'],
                    'term' => ['kk' => 'Жарнама бюджеті бөлек', 'ru' => 'Рекламный бюджет отдельно', 'en' => 'Ad budget not included', 'zh' => '广告预算另计'],
                    'features' => [
                        'kk' => ['Аудиторияны талдау', '5 креативке дейін айына', 'Өтінім формалары және WhatsApp', 'A/B тест', 'Апта сайын нәтиже'],
                        'ru' => ['Анализ аудитории', 'До 5 креативов в месяц', 'Лид-формы и переход в WhatsApp', 'A/B-тесты', 'Еженедельный отчёт'],
                        'en' => ['Audience research', 'Up to 5 creatives a month', 'Lead forms and WhatsApp clicks', 'A/B tests', 'Weekly report'],
                        'zh' => ['受众分析', '每月最多 5 个广告素材', '线索表单和 WhatsApp 跳转', 'A/B 测试', '每周报告'],
                    ],
                ],
            ],

            'smm' => [
                [
                    'price' => 120000, 'period' => 'month',
                    'name' => ['kk' => 'SMM Старт', 'ru' => 'SMM Старт', 'en' => 'SMM Start', 'zh' => 'SMM 入门'],
                    'term' => ['kk' => '1 әлеуметтік желі', 'ru' => '1 социальная сеть', 'en' => '1 social network', 'zh' => '1 个社交平台'],
                    'features' => [
                        'kk' => ['Айына 12 пост', 'Айына 8 сторис', 'Контент-жоспар', 'Профильді рәсімдеу'],
                        'ru' => ['12 постов в месяц', '8 сторис в месяц', 'Контент-план', 'Оформление профиля'],
                        'en' => ['12 posts a month', '8 stories a month', 'Content plan', 'Profile design'],
                        'zh' => ['每月 12 篇帖子', '每月 8 条快拍', '内容计划', '主页装修'],
                    ],
                ],
                [
                    'price' => 200000, 'period' => 'month', 'popular' => true,
                    'name' => ['kk' => 'SMM Стандарт', 'ru' => 'SMM Стандарт', 'en' => 'SMM Standard', 'zh' => 'SMM 标准'],
                    'term' => ['kk' => '2 әлеуметтік желі', 'ru' => '2 социальные сети', 'en' => '2 social networks', 'zh' => '2 个社交平台'],
                    'features' => [
                        'kk' => ['Айына 16 пост және 4 Reels', 'Айына 20 сторис', 'Фото түсірілім айына 1 рет', 'Пікірлер мен хаттарға жауап', 'Ай сайын есеп'],
                        'ru' => ['16 постов и 4 Reels в месяц', '20 сторис в месяц', 'Фотосъёмка раз в месяц', 'Ответы на комментарии и директ', 'Ежемесячный отчёт'],
                        'en' => ['16 posts and 4 Reels a month', '20 stories a month', 'Monthly photo shoot', 'Replies to comments and DMs', 'Monthly report'],
                        'zh' => ['每月 16 篇帖子和 4 条 Reels', '每月 20 条快拍', '每月一次拍摄', '回复评论和私信', '每月报告'],
                    ],
                ],
                [
                    'price' => 350000, 'period' => 'month',
                    'name' => ['kk' => 'SMM Премиум', 'ru' => 'SMM Премиум', 'en' => 'SMM Premium', 'zh' => 'SMM 高级'],
                    'term' => ['kk' => '3 әлеуметтік желіге дейін', 'ru' => 'До 3 социальных сетей', 'en' => 'Up to 3 social networks', 'zh' => '最多 3 个社交平台'],
                    'features' => [
                        'kk' => ['Айына 20 пост және 8 Reels', 'Күн сайын сторис', 'Фото және видео түсірілім', 'Таргет жарнама', 'Блогерлермен жұмыс'],
                        'ru' => ['20 постов и 8 Reels в месяц', 'Ежедневные сторис', 'Фото- и видеосъёмка', 'Таргетированная реклама', 'Работа с блогерами'],
                        'en' => ['20 posts and 8 Reels a month', 'Daily stories', 'Photo and video shoots', 'Targeted ads', 'Influencer outreach'],
                        'zh' => ['每月 20 篇帖子和 8 条 Reels', '每日快拍', '照片与视频拍摄', '定向广告', '博主合作'],
                    ],
                ],
            ],

            'design' => [
                [
                    'price' => 80000, 'period' => 'once',
                    'name' => ['kk' => 'Логотип', 'ru' => 'Логотип', 'en' => 'Logo', 'zh' => '标志设计'],
                    'term' => ['kk' => '5 жұмыс күнінен', 'ru' => 'от 5 рабочих дней', 'en' => 'from 5 working days', 'zh' => '5 个工作日起'],
                    'features' => [
                        'kk' => ['3 нұсқа таңдауға', '2 түзету кезеңі', 'Түрлі-түсті және монохром нұсқа', 'Барлық форматтағы файлдар'],
                        'ru' => ['3 варианта на выбор', '2 круга правок', 'Цветная и монохромная версии', 'Файлы во всех форматах'],
                        'en' => ['3 concepts to choose from', '2 rounds of revisions', 'Colour and monochrome versions', 'Files in every format'],
                        'zh' => ['3 个方案可选', '2 轮修改', '彩色和单色版本', '全格式文件'],
                    ],
                ],
                [
                    'price' => 200000, 'period' => 'once', 'popular' => true,
                    'name' => ['kk' => 'Фирмалық стиль', 'ru' => 'Фирменный стиль', 'en' => 'Brand identity', 'zh' => '品牌形象'],
                    'term' => ['kk' => '14 жұмыс күнінен', 'ru' => 'от 14 рабочих дней', 'en' => 'from 14 working days', 'zh' => '14 个工作日起'],
                    'features' => [
                        'kk' => ['Логотип', 'Түстер мен қаріптер', 'Визитка, бланк, конверт', 'Әлеуметтік желі шаблондары', 'Қысқа брендбук'],
                        'ru' => ['Логотип', 'Цвета и шрифты', 'Визитка, бланк, конверт', 'Шаблоны для соцсетей', 'Краткий брендбук'],
                        'en' => ['Logo', 'Colours and typefaces', 'Business card, letterhead, envelope', 'Social media templates', 'Short brand book'],
                        'zh' => ['标志', '色彩与字体', '名片、信纸、信封', '社交媒体模板', '简版品牌手册'],
                    ],
                ],
                [
                    'price' => 50000, 'period' => 'once',
                    'name' => ['kk' => 'Сайттың UX/UI дизайны', 'ru' => 'UX/UI-дизайн сайта', 'en' => 'Website UX/UI design', 'zh' => '网站 UX/UI 设计'],
                    'term' => ['kk' => 'Бір беттің бағасы', 'ru' => 'Цена за одну страницу', 'en' => 'Price per page', 'zh' => '单页价格'],
                    'features' => [
                        'kk' => ['Прототип және құрылым', 'Компьютер мен телефон макеттері', 'Figma-дағы интерактивті прототип', 'Әзірлеушілерге арналған UI-кит'],
                        'ru' => ['Прототип и структура', 'Макеты для компьютера и телефона', 'Интерактивный прототип в Figma', 'UI-кит для разработчиков'],
                        'en' => ['Wireframe and structure', 'Desktop and mobile mock-ups', 'Interactive Figma prototype', 'UI kit for developers'],
                        'zh' => ['原型与结构', '电脑和手机版设计稿', 'Figma 交互原型', '供开发使用的 UI 组件库'],
                    ],
                ],
            ],
        ];
    }
}
