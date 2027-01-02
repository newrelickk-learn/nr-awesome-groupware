<?php

namespace Database\Seeders;

use App\Domains\OrganizationUser\Models\Organization;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * 正常利用のシナリオ（scenario-tests）で使う追加ユーザー。
 *
 * - 既存ユーザーのIDがずれないよう、DemoDataSeeder より後に実行する。
 * - 攻撃スクリプトの氏名リスト・パスワードリストに含まれない値にして、
 *   ユーザー列挙やパスワードスプレーの教材シナリオの結果を変えないようにする。
 * - メールアドレスとパスワードは scenario-tests/tests/users.ts と合わせる。
 */
class ScenarioUserSeeder extends Seeder
{
    public const USERS = [
        ['森 一花',   'ichika.mori@email.demo.nrkk.technology',      'Scenario-7hK2-ichika',  '営業担当',   '1012', '2012', '2021-10-01', '090-4101-0012', '東京都豊島区目白2-3-5',         '1994-05-11', '森 和子',   '母'],
        ['林 双葉',   'futaba.hayashi@email.demo.nrkk.technology',   'Scenario-4mQ8-futaba',  'エンジニア', '1013', '2013', '2019-04-01', '090-4102-0013', '東京都北区赤羽1-8-2',           '1991-09-03', '林 正',     '父'],
        ['清水 美咲', 'misaki.shimizu@email.demo.nrkk.technology',   'Scenario-9tW3-misaki',  '総務担当',   '1014', '2014', '2022-04-01', '080-4103-0014', '埼玉県川口市本町3-1-9',         '1998-01-25', '清水 薫',   '姉'],
        ['山口 大輔', 'daisuke.yamaguchi@email.demo.nrkk.technology', 'Scenario-2xR6-daisuke', '営業主任',   '1015', '2015', '2015-07-01', '090-4104-0015', '千葉県市川市八幡2-6-4',         '1985-12-07', '山口 京子', '配偶者'],
        ['井上 翔太', 'shota.inoue@email.demo.nrkk.technology',      'Scenario-5vB1-shota',   'エンジニア', '1016', '2016', '2023-04-01', '070-4105-0016', '神奈川県藤沢市鵠沼1-4-7',       '2000-03-19', '井上 豊',   '父'],
        ['木村 彩',   'aya.kimura@email.demo.nrkk.technology',       'Scenario-8nD4-aya',     '総務主任',   '1017', '2017', '2016-04-01', '080-4106-0017', '東京都三鷹市下連雀3-5-1',       '1989-08-30', '木村 修',   '配偶者'],
        ['斎藤 健太', 'kenta.saito@email.demo.nrkk.technology',      'Scenario-3pF9-kenta',   '営業担当',   '1018', '2018', '2020-10-01', '090-4107-0018', '東京都江東区豊洲4-2-8',         '1993-06-14', '斎藤 幸子', '母'],
        ['橋本 直美', 'naomi.hashimoto@email.demo.nrkk.technology',  'Scenario-6jL5-naomi',   'エンジニア', '1019', '2019', '2018-10-01', '080-4108-0019', '神奈川県相模原市中央区中央2-7', '1990-10-22', '橋本 隆',   '兄'],
        ['石川 亮',   'ryo.ishikawa@email.demo.nrkk.technology',     'Scenario-1zG7-ryo',     '総務担当',   '1020', '2020', '2024-04-01', '070-4109-0020', '埼玉県所沢市東町5-3-6',         '2001-02-08', '石川 恵子', '母'],
    ];

    public function run(): void
    {
        $orgIds = Organization::whereIn('name', ['営業部', '開発部', '総務部'])->orderBy('id')->pluck('id');

        foreach (self::USERS as $i => [$name, $email, $password, $title, $number, $extension, $hiredAt, $mobile, $address, $birthDate, $contactName, $relation]) {
            if (User::where('email', $email)->exists()) {
                continue;
            }

            $orgId = $orgIds[$i % $orgIds->count()];
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => bcrypt($password),
                'is_admin' => false,
                'is_active' => true,
                'organization_id' => $orgId,
                'job_title' => $title,
                'employee_number' => $number,
                'extension' => $extension,
                'hired_at' => $hiredAt,
                'mobile_phone' => $mobile,
                'address' => $address,
                'birth_date' => $birthDate,
                'emergency_contact_name' => $contactName,
                'emergency_contact_relation' => $relation,
                'emergency_contact_phone' => '090-5' . substr($mobile, 5),
            ]);
            $user->organizations()->syncWithoutDetaching([$orgId => ['role' => 'member']]);
        }
    }
}
