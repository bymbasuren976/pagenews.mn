<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Article;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Support\Str;

class NewsDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get or create admin user
        $admin = User::first();
        if (!$admin) {
            $admin = User::create([
                'name' => 'Admin',
                'email' => 'admin@admin.com',
                'password' => bcrypt('password'),
            ]);
        }

        // Create Categories (BBC style)
        $categories = [
            ['name' => 'World', 'slug' => 'world', 'description' => 'International news and global events', 'order' => 1],
            ['name' => 'UK', 'slug' => 'uk', 'description' => 'News from across the United Kingdom', 'order' => 2],
            ['name' => 'Business', 'slug' => 'business', 'description' => 'Business, economy and finance news', 'order' => 3],
            ['name' => 'Technology', 'slug' => 'technology', 'description' => 'Latest technology and innovation news', 'order' => 4],
            ['name' => 'Science', 'slug' => 'science', 'description' => 'Science and nature discoveries', 'order' => 5],
            ['name' => 'Health', 'slug' => 'health', 'description' => 'Health and medical news', 'order' => 6],
            ['name' => 'Sport', 'slug' => 'sport', 'description' => 'Sports news and updates', 'order' => 7],
            ['name' => 'Culture', 'slug' => 'culture', 'description' => 'Arts, entertainment and culture', 'order' => 8],
        ];

        foreach ($categories as $categoryData) {
            Category::firstOrCreate(
                ['slug' => $categoryData['slug']],
                $categoryData
            );
        }

        // Create Tags
        $tags = ['Breaking News', 'Featured', 'Politics', 'Climate', 'Economy', 'Innovation', 'COVID-19', 'Europe', 'Asia', 'Americas'];
        foreach ($tags as $tagName) {
            Tag::firstOrCreate(
                ['slug' => Str::slug($tagName)],
                ['name' => $tagName]
            );
        }

        // BBC-style Articles from the fetched content
        $articles = [
            [
                'title' => 'Screams for help and panic as tourists rescued from fatal Laos ferry disaster',
                'slug' => 'laos-ferry-disaster-rescue',
                'category' => 'world',
                'excerpt' => 'People scrambled to safety as the ferry sank on the Mekong River, with a local woman and two children feared dead.',
                'content' => "A ferry disaster on the Mekong River in Laos has left passengers in panic as they scrambled to escape the sinking vessel. According to local authorities, the incident occurred near Luang Prabang in Central Laos.\n\nWitnesses described scenes of chaos as the ferry began taking on water. Passengers screamed for help as they tried to reach safety. Local rescue teams responded quickly to the emergency.\n\nA local woman and two children are feared dead in the incident. The exact cause of the ferry sinking is still under investigation by Laotian authorities.\n\nThe Mekong River is a vital transportation route in the region, and ferry services are commonly used by both locals and tourists. Safety concerns about river transport have been raised in recent years.",
                'is_featured' => true,
                'tags' => ['Breaking News', 'Asia']
            ],
            [
                'title' => 'Trump says US "has to have" Greenland after naming special envoy',
                'slug' => 'trump-greenland-special-envoy',
                'category' => 'world',
                'excerpt' => 'Denmark warns Washington to respect its sovereignty, while Greenland says it will decide its own future.',
                'content' => "Former President Donald Trump has reiterated his interest in Greenland, stating that the United States \"has to have\" the Danish territory, following his appointment of a special envoy to the region.\n\nThe comments have sparked diplomatic tension with Denmark, which maintains sovereignty over Greenland. Danish officials have warned the United States to respect Greenland's autonomy and Denmark's territorial integrity.\n\nGreenland's government has responded firmly, stating that the territory will determine its own future. The island has significant strategic importance due to its Arctic location and natural resources.\n\nThis is not the first time Trump has expressed interest in acquiring Greenland. In 2019, similar proposals were met with strong rejection from both Danish and Greenlandic officials.",
                'is_featured' => true,
                'tags' => ['Politics', 'Europe', 'Americas']
            ],
            [
                'title' => 'Amazon blocks 1,800 job applications from suspected North Korean agents',
                'slug' => 'amazon-blocks-north-korean-job-applications',
                'category' => 'technology',
                'excerpt' => "The firm's chief security officer said North Koreans tried to apply for remote working IT jobs using stolen or fake identities.",
                'content' => "Amazon has revealed it blocked approximately 1,800 job applications from suspected North Korean agents attempting to infiltrate the company through remote IT positions.\n\nThe company's chief security officer disclosed that the applicants used stolen or fabricated identities to apply for remote working positions. This represents a sophisticated attempt at corporate infiltration.\n\nSecurity experts note that North Korean operatives have increasingly targeted remote work opportunities at major technology companies. The stolen wages from such positions could potentially fund state activities.\n\nAmazon has enhanced its screening procedures and works closely with law enforcement agencies to identify and prevent such infiltration attempts. The company emphasized its commitment to maintaining security in its hiring processes.",
                'is_featured' => true,
                'tags' => ['Technology', 'Breaking News', 'Asia']
            ],
            [
                'title' => 'US regulator approves pill form of Wegovy weight-loss drug',
                'slug' => 'wegovy-pill-approval',
                'category' => 'health',
                'excerpt' => 'Wegovy becomes first pill of its kind to be approved, shifting weight-loss drugs beyond injections.',
                'content' => "The US Food and Drug Administration has approved a pill form of the popular weight-loss medication Wegovy, marking a significant shift in weight-management treatment options.\n\nThis approval makes Wegovy the first oral medication in this new class of weight-loss drugs to receive regulatory clearance. Previously, patients could only receive the treatment through injections.\n\nThe pill form is expected to improve patient compliance and comfort, as many people prefer oral medications over injections. Clinical trials have shown similar effectiveness to the injectable version.\n\nThe development represents a major advancement in obesity treatment and could make the medication more accessible to millions of patients seeking weight management solutions.",
                'is_featured' => false,
                'tags' => ['Health', 'Innovation']
            ],
            [
                'title' => 'India\'s jobs guarantee scheme: A global model under threat?',
                'slug' => 'india-jobs-guarantee-scheme',
                'category' => 'world',
                'excerpt' => 'India\'s rural jobs guarantee, a global model, faces controversy as a new law reshapes the original scheme.',
                'content' => "India's pioneering rural employment guarantee scheme, which has served as a model for similar programs worldwide, is facing significant challenges as new legislation threatens to reshape its fundamental structure.\n\nThe Mahatma Gandhi National Rural Employment Guarantee Act (MGNREGA) has provided a safety net for millions of rural households since its inception. The program guarantees 100 days of wage employment per year to rural households.\n\nRecent legislative changes have sparked controversy among development economists and social activists. Critics argue that the modifications could undermine the scheme's effectiveness and original intent.\n\nDespite the challenges, the program continues to be studied by policymakers globally as a potential solution to rural unemployment and poverty alleviation.",
                'is_featured' => false,
                'tags' => ['Economy', 'Asia', 'Politics']
            ],
            [
                'title' => 'Gold and silver hit records as investors hunt for safety',
                'slug' => 'gold-silver-record-highs',
                'category' => 'business',
                'excerpt' => 'Precious metals reach unprecedented levels as global uncertainty drives safe-haven demand.',
                'content' => "Gold and silver prices have reached record highs as investors increasingly seek safe-haven assets amid global economic uncertainty and geopolitical tensions.\n\nGold surged past previous records, while silver also experienced significant gains. Market analysts attribute the rally to concerns about inflation, currency stability, and international conflicts.\n\nCentral bank purchases of gold have remained strong, with many countries diversifying their reserves away from traditional currencies. Individual investors have also increased their exposure to precious metals.\n\nFinancial experts suggest that the trend toward safe-haven assets may continue as long as economic uncertainty persists. However, they caution that precious metal prices can be volatile.",
                'is_featured' => false,
                'tags' => ['Economy', 'Breaking News']
            ],
            [
                'title' => 'The best nature photography of 2025',
                'slug' => 'best-nature-photography-2025',
                'category' => 'culture',
                'excerpt' => 'From acrobatic gorillas to maritime lions and fluorescent plants, here are the most eye-catching shots of the natural world from 2025.',
                'content' => "The year 2025 has produced some of the most stunning nature photography ever captured, showcasing the incredible diversity and beauty of our planet's wildlife and landscapes.\n\nThis year's standout images include remarkable shots of acrobatic gorillas in their natural habitat, displaying behaviors rarely seen before. Photographers also captured extraordinary images of sea lions in their maritime environment.\n\nOne of the most striking discoveries documented this year was the fluorescent properties of certain plant species, revealed through specialized photography techniques. These images have both artistic and scientific value.\n\nThe collection represents the work of photographers from around the world who dedicated countless hours to capturing these perfect moments in nature. Their work serves as both art and a reminder of the importance of conservation.",
                'is_featured' => false,
                'tags' => ['Culture', 'Featured']
            ],
            [
                'title' => '2025 likely to be UK\'s hottest year on record, says Met Office',
                'slug' => 'uk-hottest-year-2025',
                'category' => 'science',
                'excerpt' => 'Scientists could not be clearer that human-caused climate change is driving the UK\'s warming trend.',
                'content' => "The UK is on track to experience its hottest year on record in 2025, according to the Met Office, Britain's national weather service.\n\nScientists emphasize that human-caused climate change is unequivocally driving the warming trend. The data shows a clear pattern of rising temperatures over recent decades.\n\nThe record-breaking heat has had wide-ranging impacts on agriculture, wildlife, and public health. Heat-related incidents have increased, and water resources have come under strain in many regions.\n\nClimate scientists stress the urgent need for action to reduce greenhouse gas emissions. The UK government has committed to reaching net-zero emissions, but experts say more aggressive measures are needed.",
                'is_featured' => false,
                'tags' => ['Climate', 'Breaking News']
            ],
            [
                'title' => 'England will investigate reports of Ashes drinking',
                'slug' => 'england-ashes-drinking-investigation',
                'category' => 'sport',
                'excerpt' => 'England will look into reports of players drinking excessively during a break from the Ashes series in Noosa, says director of cricket Rob Key.',
                'content' => "England's cricket authorities have announced they will investigate reports of excessive drinking by players during a break from the Ashes series in Noosa, Australia.\n\nRob Key, England's director of cricket, confirmed the investigation following media reports about player behavior during their time off. The incident occurred during a scheduled break in the intense Test series.\n\nThe England cricket team has faced scrutiny over player conduct both on and off the field. Officials emphasize the importance of professional behavior while representing the national team.\n\nThe investigation comes at a crucial time in the Ashes series, with both teams competing fiercely for the historic trophy. Player welfare and professional standards remain priorities for the England Cricket Board.",
                'is_featured' => false,
                'tags' => ['Sport', 'Breaking News']
            ],
            [
                'title' => 'CBS defends pulling 60 Minutes segment about Trump deportations',
                'slug' => 'cbs-60-minutes-trump-segment',
                'category' => 'world',
                'excerpt' => 'The network faces criticism over editorial decisions regarding coverage of deportation policies.',
                'content' => "CBS News is defending its decision to pull a planned 60 Minutes segment about deportation policies, amid criticism from media watchdogs and journalists.\n\nThe segment was reportedly set to examine deportation operations and their impact on communities. Network executives cited editorial considerations for the decision to postpone the broadcast.\n\nCritics have questioned whether the decision was influenced by external pressures or concerns about political backlash. CBS maintains that editorial decisions are made independently based on journalistic standards.\n\nThe controversy highlights ongoing tensions between news organizations and political figures, as well as debates about media independence and responsibility in covering contentious policy issues.",
                'is_featured' => false,
                'tags' => ['Politics', 'Americas']
            ],
        ];

        foreach ($articles as $articleData) {
            $category = Category::where('slug', $articleData['category'])->first();
            $tags = $articleData['tags'];
            unset($articleData['category'], $articleData['tags']);

            $article = Article::firstOrCreate(
                ['slug' => $articleData['slug']],
                array_merge($articleData, [
                    'category_id' => $category->id,
                    'author_id' => $admin->id,
                    'is_published' => true,
                    'published_at' => now()->subHours(rand(1, 72)),
                    'views' => rand(100, 5000)
                ])
            );

            // Attach tags
            foreach ($tags as $tagName) {
                $tag = Tag::where('name', $tagName)->first();
                if ($tag) {
                    $article->tags()->syncWithoutDetaching([$tag->id]);
                }
            }
        }

        $this->command->info('BBC-style news data seeded successfully!');
    }
}
