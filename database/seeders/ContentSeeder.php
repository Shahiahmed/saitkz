<?php

namespace Database\Seeders;

use App\Models\Addon;
use App\Models\Post;
use App\Models\Project;
use App\Models\Review;
use App\Models\SiteType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Стартовый контент сайта — ровно то, что было в статичном прототипе.
 *
 * После первого запуска всё это правится в админке, а сидер больше не нужен.
 * Он идемпотентный (updateOrCreate по «естественному» ключу), поэтому
 * повторный `db:seed` не плодит дубли, но ВЕРНЁТ исходные тексты и цены
 * у записей с теми же названиями. На проде после наполнения его не запускают.
 */
class ContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->seedSiteTypes();
        $this->seedAddons();
        $this->seedProjects();
        $this->seedReviews();
        $this->seedPosts();
    }

    private function seedSiteTypes(): void
    {
        $types = [
            ['Landing Page', 150000, 7, 'Бір беттік сатушы сайт: өтінім формасы және кері қоңырау.'],
            ['Визитка сайт', 180000, 10, 'Компанияңыз туралы қысқа әрі нақты: интернеттегі визит картаңыз.'],
            ['Каталог сайт', 250000, 14, 'Бүкіл өніміңізді клиентке толық көрсетуге арналған шешім.'],
            ['Интернет-дүкен', 280000, 18, 'Төлемі мен жеткізуі бар жеке сауда алаңыңыз.'],
            ['Корпоративтік сайт', 350000, 20, 'Компанияңыз туралы толық ақпараты бар үлкен сайт.'],
            ['Портал / жеке жоба', 450000, 25, 'Күрделі функционал, жеке кабинет және сыртқы жүйелермен байланыс.'],
        ];

        foreach ($types as $sort => [$name, $price, $days, $description]) {
            SiteType::updateOrCreate(['name' => $name], [
                'description' => $description,
                'price' => $price,
                'days' => $days,
                'sort' => $sort,
                'is_active' => true,
            ]);
        }
    }

    private function seedAddons(): void
    {
        $addons = [
            ['SEO оңтайландыру', 40000, 2, 'Google және Yandex'],
            ['Онлайн төлем', 35000, 2, 'Kaspi Pay, банк карталары'],
            ['Бірегей UX/UI дизайн', 50000, 4, 'Шаблонсыз, фирмалық стильде'],
            ['Көп тілді интерфейс', 30000, 2, 'Қазақша, орысша, ағылшынша'],
            ['Сервер, домен және SSL', 25000, 1, 'Жылдам хостинг, қорғалған байланыс'],
        ];

        foreach ($addons as $sort => [$name, $price, $days, $hint]) {
            Addon::updateOrCreate(['name' => $name], [
                'hint' => $hint,
                'price' => $price,
                'days' => $days,
                'sort' => $sort,
                'is_active' => true,
            ]);
        }
    }

    private function seedProjects(): void
    {
        $projects = [
            [
                'title' => '«National Geographic Қазақстан»',
                'tag' => '2 тілді ғылыми портал',
                'description' => 'Журналдың қазақстандық редакциясының ресми сайты: мақалалар архиві, фотогалереялар және екі тілді интерфейс.',
                'url' => 'https://nationalgeographic.kz/',
                'image' => 'case-natgeo.jpeg',
                'image_alt' => 'National Geographic Қазақстан сайтының скриншоты',
            ],
            [
                'title' => 'DimashNews',
                'tag' => '+120 000 айлық оқырман',
                'description' => 'Үлкен аудиториясы бар ақпараттық портал: жаңалықтар легі, галереялар және жоғары жүктемеге есептелген беттер.',
                'url' => 'https://dimashnews.com/',
                'image' => 'case-dimashnews.jpeg',
                'image_alt' => 'DimashNews сайтының скриншоты',
            ],
            [
                'title' => '«Қазақ үні»',
                'tag' => 'Республикалық БАҚ',
                'description' => 'Республикалық газеттің ресми сайты: редакцияның күнделікті жұмысына арналған жеңіл әрі жылдам басқару панелі.',
                'url' => 'https://qazaquni.kz',
                'image' => 'case-qazaquni.jpeg',
                'image_alt' => '«Қазақ үні» сайтының скриншоты',
            ],
            [
                'title' => 'MYD.kz',
                'tag' => 'Брендинг & Фирмалық стиль',
                'description' => 'Дизайн жобасы және фирмалық стиль: логотиптен бастап жарнамалық материалдарға дейін.',
                'url' => null,
                'address_label' => 'myd.kz / branding',
                'image' => 'case-myd.jpeg',
                'image_alt' => 'MYD.kz дизайн жобасы',
                'image_centered' => true,
            ],
        ];

        foreach ($projects as $sort => $project) {
            $project['image'] = $this->publishImage($project['image'], 'projects');

            Project::updateOrCreate(['title' => $project['title']], $project + [
                'sort' => $sort,
                'is_published' => true,
            ]);
        }
    }

    private function seedReviews(): void
    {
        $reviews = [
            ['Серікқазы Көкенай', 'ҰИА президенті, журналист-блогер', 'review-kokenay.jpeg',
                'Мен Sait.kz компаниясына сайт жасауға тапсырыс берген едім, өте тез уақытта мен ойлағаннан да мықты сайт жасап берді, сіздерге алғысым шексіз!'],
            ['Қайсар Сенбек', 'Lagman-shah.kz', 'review-senbek.jpeg',
                'Sait.kz компаниясының QR-MENU платформасымен дәмханамызға сайт жасатқан едік, клиенттерімізге ыңғайлы болды, табысымыз артты!'],
            ['Ержан Жаубай', 'argymaq.kz', 'review-zhaubay.jpeg',
                'Sait Converter сәйкестіргішін қолданып сайтымызға төте жазу мен латын жазуын қостық, оқырмандарға қолайлы болды, шетелдегі қандастарымыз да көп кіретін болды.'],
        ];

        foreach ($reviews as $sort => [$author, $role, $photo, $quote]) {
            Review::updateOrCreate(['author' => $author], [
                'role' => $role,
                'quote' => $quote,
                'photo' => $this->publishImage($photo, 'reviews'),
                'sort' => $sort,
                'is_published' => true,
            ]);
        }
    }

    /**
     * Статьи пока без текста: тексты переносятся со старого сайта вручную
     * через админку. Пока тела нет, страница статьи показывает анонс.
     */
    private function seedPosts(): void
    {
        $posts = [
            ['Логотип және бренд белгішесі қалай болғаны дұрыс?', '2024-10-06'],
            ['Qrcode.kz — онлайн QR код генераторы', '2023-07-05'],
            ['PHP арқылы көп тілді сайт ашу', '2020-07-21'],
            ['WordPress-пен интернет-дүкен құру және теңгемен онлайн төлем', '2015-04-10'],
        ];

        foreach ($posts as [$title, $date]) {
            Post::updateOrCreate(['slug' => Str::slug($title)], [
                'title' => $title,
                'published_at' => $date,
                'is_published' => true,
            ]);
        }
    }

    /**
     * Копирует картинку из public/assets/img на диск public — туда же, куда
     * их кладёт админка, чтобы стартовые записи ничем не отличались от
     * созданных вручную (их можно заменить или удалить штатно).
     *
     * @return string путь относительно диска public
     */
    private function publishImage(string $file, string $directory): string
    {
        $path = $directory.'/'.$file;

        if (! Storage::disk('public')->exists($path)) {
            Storage::disk('public')->put($path, file_get_contents(public_path('assets/img/'.$file)));
        }

        return $path;
    }
}
