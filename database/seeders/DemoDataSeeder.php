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
            ['email' => 'admin@example.com'],
            [
                'name' => '管理者 太郎',
                'password' => bcrypt('password'),
                'is_admin' => true,
                'is_active' => true,
                'organization_id' => $org1->id,
            ]
        );

        // 一般ユーザー作成（シナリオテスト用に10名）
        $names = ['田中 花子', '鈴木 次郎', '佐藤 三郎', '高橋 四郎', '伊藤 五郎',
                  '渡辺 六郎', '中村 七子', '小林 八郎', '加藤 九子', '松本 十子'];
        $orgIds = [$org1->id, $org2->id, $org3->id];
        foreach ($names as $i => $name) {
            User::firstOrCreate(
                ['email' => 'user' . ($i + 1) . '@example.com'],
                [
                    'name' => $name,
                    'password' => bcrypt('password'),
                    'is_admin' => false,
                    'is_active' => true,
                    'organization_id' => $orgIds[$i % 3],
                ]
            );
        }

        // 組織メンバーシップ（上長=leader）。日報コメントは所属組織の leader が行う想定
        $leaders = ['admin@example.com' => $org1->id, 'user2@example.com' => $org2->id, 'user3@example.com' => $org3->id];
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
    }

    private function fillProfiles(): void
    {
        $profiles = [
            'admin@example.com' => ['総務部長', '1001', '2001', '2015-04-01', '090-1111-0001', '東京都千代田区丸の内1-1-1', '1975-03-12', '管理者 花江', '配偶者', '090-1111-1001'],
            'user1@example.com' => ['営業課長', '1002', '2002', '2018-04-01', '090-2222-0002', '東京都世田谷区三軒茶屋2-4-8', '1988-07-23', '田中 一郎', '配偶者', '090-2222-1002'],
            'user2@example.com' => ['エンジニア', '1003', '2003', '2019-10-01', '080-3333-0003', '神奈川県横浜市港北区日吉3-2-5', '1991-11-02', '鈴木 春子', '母', '080-3333-1003'],
            'user3@example.com' => ['総務担当', '1004', '2004', '2020-04-01', '070-4444-0004', '埼玉県さいたま市大宮区桜木町1-7', '1993-01-30', '佐藤 太郎', '父', '070-4444-1004'],
            'user4@example.com' => ['営業担当', '1005', '2005', '2017-04-01', '090-5555-0005', '千葉県船橋市本町4-3-9', '1986-09-14', '高橋 美咲', '配偶者', '090-5555-1005'],
            'user5@example.com' => ['シニアエンジニア', '1006', '2006', '2016-07-01', '080-6666-0006', '東京都杉並区高円寺南2-1-6', '1984-05-05', '伊藤 良子', '配偶者', '080-6666-1006'],
            'user6@example.com' => ['総務担当', '1007', '2007', '2021-04-01', '090-7777-0007', '東京都練馬区光が丘5-2-1', '1995-12-18', '渡辺 健', '父', '090-7777-1007'],
            'user7@example.com' => ['営業担当', '1008', '2008', '2022-04-01', '070-8888-0008', '東京都中野区中野3-9-4', '1997-04-27', '中村 久美', '母', '070-8888-1008'],
            'user8@example.com' => ['エンジニア', '1009', '2009', '2020-10-01', '080-9999-0009', '神奈川県川崎市中原区小杉町1-8', '1992-08-09', '小林 恵', '姉', '080-9999-1009'],
            'user9@example.com' => ['営業主任', '1010', '2010', '2014-04-01', '090-1212-0010', '東京都目黒区自由が丘1-5-3', '1982-02-21', '加藤 誠', '配偶者', '090-1212-1010'],
            'user10@example.com' => ['エンジニア', '1011', '2011', '2023-04-01', '080-3434-0011', '東京都品川区大井町2-6-7', '1999-06-15', '松本 洋子', '母', '080-3434-1011'],
            'test@example.com' => ['テスト担当', '9001', '2999', '2024-01-01', '090-0000-9001', '東京都新宿区西新宿2-8-1', '1990-01-01', 'テスト 親', '父', '090-0000-9002'],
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
