<?php

namespace Database\Seeders;

use App\Domains\OrganizationUser\Models\Organization;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // 組織作成（既に存在する場合は firstOrCreate）
        $org1 = Organization::firstOrCreate(
            ['name' => '営業部'],
            ['description' => '営業チーム']
        );
        $org2 = Organization::firstOrCreate(
            ['name' => '開発部'],
            ['description' => '開発チーム']
        );
        $org3 = Organization::firstOrCreate(
            ['name' => '総務部'],
            ['description' => '総務チーム']
        );

        // 管理者ユーザー作成（既に存在する場合はスキップ）
        $admin = User::firstOrCreate(
            ['email' => 'taro.kanrisha@email.demo.nrkk.technology'],
            [
                'name' => '管理者 太郎',
                'password' => bcrypt('admin123'),
                'is_admin' => true,
                'is_active' => true,
                'organization_id' => $org1->id,
            ]
        );

        // 一般ユーザー作成（シナリオテスト用に10名）
        // パスワードはよくある弱いパスワードをユーザーごとに設定（スプレー攻撃の教材シナリオ用）
        $users = [
            ['name' => '田中 花子',  'email' => 'hanako.tanaka@email.demo.nrkk.technology',     'password' => 'qwerty'],
            ['name' => '鈴木 次郎',  'email' => 'jiro.suzuki@email.demo.nrkk.technology',       'password' => '123456'],
            ['name' => '佐藤 三郎',  'email' => 'saburo.sato@email.demo.nrkk.technology',       'password' => 'welcome'],
            ['name' => '高橋 四郎',  'email' => 'shiro.takahashi@email.demo.nrkk.technology',   'password' => 'letmein'],
            ['name' => '伊藤 五郎',  'email' => 'goro.ito@email.demo.nrkk.technology',          'password' => 'iloveyou'],
            ['name' => '渡辺 六郎',  'email' => 'rokuro.watanabe@email.demo.nrkk.technology',   'password' => '123456'],
            ['name' => '中村 七子',  'email' => 'nanako.nakamura@email.demo.nrkk.technology',   'password' => 'qwerty'],
            ['name' => '小林 八郎',  'email' => 'hachiro.kobayashi@email.demo.nrkk.technology', 'password' => 'monkey'],
            ['name' => '加藤 九子',  'email' => 'kyuko.kato@email.demo.nrkk.technology',        'password' => 'welcome'],
            ['name' => '松本 十子',  'email' => 'toko.matsumoto@email.demo.nrkk.technology',    'password' => 'dragon'],
        ];
        $orgIds = [$org1->id, $org2->id, $org3->id];
        foreach ($users as $i => $data) {
            User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => bcrypt($data['password']),
                    'is_admin' => false,
                    'is_active' => true,
                    'organization_id' => $orgIds[$i % 3],
                ]
            );
        }

        // 組織メンバーシップ（上長=leader）。日報コメントは所属組織の leader が行う想定
        $leaders = ['taro.kanrisha@email.demo.nrkk.technology' => $org1->id, 'jiro.suzuki@email.demo.nrkk.technology' => $org2->id, 'saburo.sato@email.demo.nrkk.technology' => $org3->id];
        foreach (User::whereNotNull('organization_id')->get() as $member) {
            $role = (($leaders[$member->email] ?? null) === $member->organization_id) ? 'leader' : 'member';
            $member->organizations()->syncWithoutDetaching([$member->organization_id => ['role' => $role]]);
        }

        // 名簿情報・個人情報（ダミー）。既存DBでも未設定ユーザーだけ補完する
        $this->fillProfiles();

        // 掲示板カテゴリが未作成の場合のみ作成
        if (DB::table('bulletin_categories')->count() === 0) {
            foreach (['お知らせ', '一般', '雑談', '質問・相談'] as $cat) {
                DB::table('bulletin_categories')->insert([
                    'name' => $cat,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // 掲示板投稿サンプル
        $catId = DB::table('bulletin_categories')->where('name', 'お知らせ')->value('id');
        if ($catId && DB::table('bulletin_posts')->where('user_id', $admin->id)->count() === 0) {
            DB::table('bulletin_posts')->insert([
                'category_id' => $catId,
                'user_id' => $admin->id,
                'title' => 'グループウェアへようこそ',
                'body' => 'このシステムは社内コミュニケーションを支援するグループウェアです。各機能をご活用ください。',
                'is_pinned' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 連絡先サンプル（ユーザーごとにランダム3〜10件）
        $this->seedContacts();
    }

    private function seedContacts(): void
    {
        $firstNames = ['Taro', 'Hanako', 'Jiro', 'Yuki', 'Kenji', 'Akiko', 'Hiroshi', 'Yoko', 'Daisuke', 'Mika',
                       'Takeshi', 'Naomi', 'Ryo', 'Emi', 'Shota', 'Ayaka', 'Kenta', 'Nana', 'Ryota', 'Saki',
                       'Haruki', 'Mizuki', 'Sota', 'Hina', 'Ren', 'Yuna', 'Kaito', 'Aoi', 'Ryusei', 'Koharu',
                       'Daiki', 'Sakura', 'Hayato', 'Yui', 'Sho', 'Rina', 'Koki', 'Moe', 'Taiki', 'Nanami'];
        $lastNames  = ['Yamada', 'Suzuki', 'Tanaka', 'Sato', 'Ito', 'Watanabe', 'Nakamura', 'Kobayashi', 'Kato', 'Yoshida',
                       'Yamamoto', 'Inoue', 'Kimura', 'Hayashi', 'Shimizu', 'Yamaguchi', 'Matsumoto', 'Ogawa', 'Nishimura', 'Abe',
                       'Fujita', 'Okamoto', 'Ikeda', 'Hashimoto', 'Ishikawa', 'Maeda', 'Fujii', 'Goto', 'Saito', 'Sakamoto',
                       'Endo', 'Mori', 'Miura', 'Tachibana', 'Hirano', 'Otsuka', 'Ueda', 'Kaneko', 'Miyamoto', 'Kubo',
                       'Aoki', 'Ota', 'Furukawa', 'Noda', 'Nagata', 'Hara', 'Kawaguchi', 'Takeuchi', 'Sasaki', 'Tamura',
                       'Murata', 'Kawamoto', 'Taguchi', 'Iwata', 'Tsuchiya', 'Nakai', 'Imai', 'Fukuda', 'Matsui', 'Kondo',
                       'Numata', 'Ohashi', 'Watase', 'Kida', 'Ozaki', 'Nakagawa', 'Kinoshita', 'Shibuya', 'Shibata', 'Ohara',
                       'Nakano', 'Hattori', 'Konishi', 'Tsukamoto', 'Hosoda', 'Kawasaki', 'Takeda', 'Yamashita', 'Fujiwara', 'Ohno',
                       'Nishida', 'Mizuno', 'Kuwabara', 'Hirata', 'Sugimoto', 'Iida', 'Ono', 'Tsuda', 'Yokoyama', 'Shimada',
                       'Kitamura', 'Wakabayashi', 'Iwasaki', 'Kamiya', 'Hino', 'Shirota', 'Koyama', 'Nakanishi', 'Makino', 'Yano',
                       'Sugiura', 'Hoshino', 'Tagawa', 'Kasai', 'Nishio', 'Tomita', 'Kawada', 'Okazaki', 'Terada', 'Uchida',
                       'Maruyama', 'Seki', 'Tsuboi', 'Miyazaki', 'Naka', 'Takano', 'Miyake', 'Akiyama', 'Yokota', 'Chiba',
                       'Nishimoto', 'Kato2', 'Yamane', 'Mochizuki', 'Nishikawa', 'Ohkubo', 'Hasegawa', 'Arai', 'Fujimoto', 'Kondo2',
                       'Shimizu2', 'Ohta', 'Naito', 'Koga', 'Takahashi', 'Kurata', 'Iwamoto', 'Shoji', 'Inoue2', 'Ohara2',
                       'Furuta', 'Yoshimura', 'Ichikawa', 'Hata', 'Tsujimoto', 'Nozaki', 'Tominaga', 'Yoshikawa', 'Eguchi', 'Kume',
                       'Narita', 'Kishi', 'Shimura', 'Hagiwara', 'Ohba', 'Wakabayashi2', 'Hamada', 'Nishiyama', 'Tomii', 'Uchiyama',
                       'Yagi', 'Tsuruta', 'Noda2', 'Yoshii', 'Kamata', 'Mimura', 'Miyauchi', 'Ohashi2', 'Kono', 'Hori',
                       'Suzuki2', 'Mori2', 'Sasahara', 'Kashiwagi', 'Terao', 'Iwata2', 'Aoyama', 'Ishida', 'Ohkawa', 'Tokuda',
                       'Murakami', 'Kubo2', 'Ozawa', 'Nishizawa', 'Higa', 'Suganuma', 'Yamashiro', 'Ochi', 'Sano', 'Kinugawa',
                       'Nitta', 'Ohgawa', 'Yoshinaga', 'Tsuchida', 'Kitano', 'Shimomura', 'Wakabayashi3', 'Tsujii', 'Noda3', 'Mito',
                       'Kubota', 'Goto2', 'Ohsawa', 'Hayakawa', 'Nomura', 'Ohshima', 'Sugiura2', 'Takechi', 'Yonemoto', 'Ohki',
                       'Nishimura2', 'Kawai', 'Uchimura', 'Moriwaki', 'Takamatsu', 'Ohguchi', 'Hiraoka', 'Kihara', 'Shimamoto', 'Eto',
                       'Kamimura', 'Ohba2', 'Kurosawa', 'Takiguchi', 'Noda4', 'Mizushima', 'Tanigawa', 'Ohkubo2', 'Nishino', 'Hama',
                       'Kayama', 'Tsuchimoto', 'Yoshioka', 'Ohkawa2', 'Kamio', 'Nishii', 'Ikegami', 'Tsukada', 'Momose', 'Hirose',
                       'Kataoka', 'Ohba3', 'Tanaka2', 'Yamamoto2', 'Suzuki3', 'Sato2', 'Ito2', 'Watanabe2', 'Nakamura2', 'Kobayashi2',
                       'Kato3', 'Yoshida2', 'Inoue3', 'Kimura2', 'Hayashi2', 'Shimizu3', 'Yamaguchi2', 'Matsumoto2', 'Ogawa2', 'Nishimura3',
                       'Abe2', 'Fujita2', 'Okamoto2', 'Ikeda2', 'Hashimoto2', 'Ishikawa2', 'Maeda2', 'Fujii2', 'Goto3', 'Saito2',
                       'Sakamoto2', 'Endo2', 'Mori3', 'Miura2', 'Tachibana2', 'Hirano2', 'Otsuka2', 'Ueda2', 'Kaneko2', 'Miyamoto2',
                       'Kubo3', 'Aoki2', 'Ota2', 'Furukawa2', 'Noda5', 'Nagata2', 'Hara2', 'Kawaguchi2', 'Takeuchi2', 'Sasaki2',
                       'Tamura2', 'Murata2', 'Kawamoto2', 'Taguchi2', 'Iwata3', 'Tsuchiya2', 'Nakai2', 'Imai2', 'Fukuda2', 'Matsui2'];
        $companies  = ['株式会社サンプル', 'テスト商事', 'サンプル工業', 'デモ物産', 'フィクション技術',
                       '架空コンサルティング', 'ダミー製作所', 'テスト建設', 'サンプル販売', 'デモサービス',
                       '仮想システム株式会社', '架空メディア', 'テスト金融', 'デモ不動産', 'サンプル医療',
                       '架空物流', 'ダミー通信', 'テスト食品', 'サンプル観光', 'デモ教育'];
        $departments = ['営業部', '開発部', '総務部', '人事部', '経理部', 'マーケティング部', '法務部', '技術部', '企画部', '広報部'];
        $notes = [
            '重要顧客。毎月定例ミーティングあり。',
            '昨年度から取引開始。信頼関係構築中。',
            null,
            '見積もり依頼中。',
            '展示会で名刺交換。フォローアップ要。',
            null,
            '担当者変更あり。引き継ぎ済み。',
            null,
            '価格交渉中。決裁者へのアプローチ必要。',
            null,
        ];

        // シナリオ用の追加ユーザーは対象外にして、連絡先の総数（検索の負荷）を変えない
        $users = User::where('is_active', true)->where('is_admin', false)
            ->whereNotIn('email', array_column(ScenarioUserSeeder::USERS, 1))
            ->get();
        $totalPerUser = 5000; // ユーザーごとに5,000件 → 10ユーザーで計50,000件
        $batchSize = 100;
        $now = now();
        $idx = 0;

        foreach ($users as $user) {
            if (DB::table('contacts')->where('user_id', $user->id)->exists()) {
                $idx++;
                continue;
            }

            $batch = [];
            for ($i = 0; $i < $totalPerUser; $i++) {
                $fnIdx   = ($idx * 7 + $i * 3) % count($firstNames);
                $lnIdx   = ($idx * 11 + $i * 7) % count($lastNames);
                $coIdx   = ($idx * 5 + $i * 2) % count($companies);
                $deptIdx = ($idx * 3 + $i) % count($departments);
                $noteIdx = $i % count($notes);
                $first   = $firstNames[$fnIdx];
                $last    = $lastNames[$lnIdx];
                $company = $companies[$coIdx];
                $batch[] = [
                    'user_id'    => $user->id,
                    'first_name' => $first,
                    'last_name'  => $last,
                    'email'      => strtolower($first) . '.' . strtolower($last) . ($idx * $totalPerUser + $i) . '@example.com',
                    'company'    => $company,
                    'department' => $departments[$deptIdx],
                    'phone'      => '03-' . str_pad(($idx * 1000 + $i) % 10000, 4, '0', STR_PAD_LEFT) . '-' . str_pad($i % 10000, 4, '0', STR_PAD_LEFT),
                    'mobile'     => '090-' . str_pad(($idx * 100 + $i) % 10000, 4, '0', STR_PAD_LEFT) . '-' . str_pad(($idx + $i) % 10000, 4, '0', STR_PAD_LEFT),
                    'address'    => '東京都サンプル区テスト町' . ($i + 1) . '-' . (($i % 10) + 1) . '-' . (($i % 5) + 1),
                    'notes'      => $notes[$noteIdx],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                if (count($batch) >= $batchSize) {
                    DB::table('contacts')->insert($batch);
                    $batch = [];
                }
            }
            if (!empty($batch)) {
                DB::table('contacts')->insert($batch);
            }
            $idx++;
        }
    }

    private function fillProfiles(): void
    {
        $profiles = [
            'taro.kanrisha@email.demo.nrkk.technology'      => ['総務部長',       '1001', '2001', '2015-04-01', '090-1111-0001', '東京都千代田区丸の内1-1-1',       '1975-03-12', '管理者 花江', '配偶者', '090-1111-1001'],
            'hanako.tanaka@email.demo.nrkk.technology'      => ['営業課長',       '1002', '2002', '2018-04-01', '090-2222-0002', '東京都世田谷区三軒茶屋2-4-8',     '1988-07-23', '田中 一郎', '配偶者', '090-2222-1002'],
            'jiro.suzuki@email.demo.nrkk.technology'        => ['エンジニア',     '1003', '2003', '2019-10-01', '080-3333-0003', '神奈川県横浜市港北区日吉3-2-5',   '1991-11-02', '鈴木 春子', '母',     '080-3333-1003'],
            'saburo.sato@email.demo.nrkk.technology'        => ['総務担当',       '1004', '2004', '2020-04-01', '070-4444-0004', '埼玉県さいたま市大宮区桜木町1-7', '1993-01-30', '佐藤 太郎', '父',     '070-4444-1004'],
            'shiro.takahashi@email.demo.nrkk.technology'    => ['営業担当',       '1005', '2005', '2017-04-01', '090-5555-0005', '千葉県船橋市本町4-3-9',           '1986-09-14', '高橋 美咲', '配偶者', '090-5555-1005'],
            'goro.ito@email.demo.nrkk.technology'           => ['シニアエンジニア','1006', '2006', '2016-07-01', '080-6666-0006', '東京都杉並区高円寺南2-1-6',       '1984-05-05', '伊藤 良子', '配偶者', '080-6666-1006'],
            'rokuro.watanabe@email.demo.nrkk.technology'    => ['総務担当',       '1007', '2007', '2021-04-01', '090-7777-0007', '東京都練馬区光が丘5-2-1',         '1995-12-18', '渡辺 健',   '父',     '090-7777-1007'],
            'nanako.nakamura@email.demo.nrkk.technology'    => ['営業担当',       '1008', '2008', '2022-04-01', '070-8888-0008', '東京都中野区中野3-9-4',           '1997-04-27', '中村 久美', '母',     '070-8888-1008'],
            'hachiro.kobayashi@email.demo.nrkk.technology'  => ['エンジニア',     '1009', '2009', '2020-10-01', '080-9999-0009', '神奈川県川崎市中原区小杉町1-8',   '1992-08-09', '小林 恵',   '姉',     '080-9999-1009'],
            'kyuko.kato@email.demo.nrkk.technology'         => ['営業主任',       '1010', '2010', '2014-04-01', '090-1212-0010', '東京都目黒区自由が丘1-5-3',       '1982-02-21', '加藤 誠',   '配偶者', '090-1212-1010'],
            'toko.matsumoto@email.demo.nrkk.technology'     => ['エンジニア',     '1011', '2011', '2023-04-01', '080-3434-0011', '東京都品川区大井町2-6-7',         '1999-06-15', '松本 洋子', '母',     '080-3434-1011'],
            'test@example.com'                    => ['テスト担当',     '9001', '2999', '2024-01-01', '090-0000-9001', '東京都新宿区西新宿2-8-1',         '1990-01-01', 'テスト 親', '父',     '090-0000-9002'],
        ];
        $keys = ['job_title', 'employee_number', 'extension', 'hired_at', 'mobile_phone', 'address', 'birth_date',
                 'emergency_contact_name', 'emergency_contact_relation', 'emergency_contact_phone'];

        foreach ($profiles as $email => $values) {
            $user = User::where('email', $email)->first();
            if ($user && $user->employee_number === null) {
                $user->update(array_combine($keys, $values));
            }
        }
    }
}
