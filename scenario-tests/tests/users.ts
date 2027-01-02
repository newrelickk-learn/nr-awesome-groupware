export interface UserAccount {
  email: string;
  password: string;
  name: string;
  isAdmin: boolean;
}

// メールアドレスとパスワードは database/seeders の DemoDataSeeder / ScenarioUserSeeder と合わせる
export const USERS: UserAccount[] = [
  { email: 'taro.kanrisha@email.demo.nrkk.technology',      password: 'admin123', name: '管理者 太郎', isAdmin: true  },
  { email: 'hanako.tanaka@email.demo.nrkk.technology',      password: 'qwerty',   name: '田中 花子',   isAdmin: false },
  { email: 'jiro.suzuki@email.demo.nrkk.technology',        password: '123456',   name: '鈴木 次郎',   isAdmin: false },
  { email: 'saburo.sato@email.demo.nrkk.technology',        password: 'welcome',  name: '佐藤 三郎',   isAdmin: false },
  { email: 'shiro.takahashi@email.demo.nrkk.technology',    password: 'letmein',  name: '高橋 四郎',   isAdmin: false },
  { email: 'goro.ito@email.demo.nrkk.technology',           password: 'iloveyou', name: '伊藤 五郎',   isAdmin: false },
  { email: 'rokuro.watanabe@email.demo.nrkk.technology',    password: '123456',   name: '渡辺 六郎',   isAdmin: false },
  { email: 'nanako.nakamura@email.demo.nrkk.technology',    password: 'qwerty',   name: '中村 七子',   isAdmin: false },
  { email: 'hachiro.kobayashi@email.demo.nrkk.technology',  password: 'monkey',   name: '小林 八郎',   isAdmin: false },
  { email: 'kyuko.kato@email.demo.nrkk.technology',         password: 'welcome',  name: '加藤 九子',   isAdmin: false },
  { email: 'toko.matsumoto@email.demo.nrkk.technology',     password: 'dragon',   name: '松本 十子',   isAdmin: false },
  { email: 'ichika.mori@email.demo.nrkk.technology', password: 'Scenario-7hK2-ichika', name: '森 一花', isAdmin: false },
  { email: 'futaba.hayashi@email.demo.nrkk.technology', password: 'Scenario-4mQ8-futaba', name: '林 双葉', isAdmin: false },
  { email: 'misaki.shimizu@email.demo.nrkk.technology', password: 'Scenario-9tW3-misaki', name: '清水 美咲', isAdmin: false },
  { email: 'daisuke.yamaguchi@email.demo.nrkk.technology', password: 'Scenario-2xR6-daisuke', name: '山口 大輔', isAdmin: false },
  { email: 'shota.inoue@email.demo.nrkk.technology', password: 'Scenario-5vB1-shota', name: '井上 翔太', isAdmin: false },
  { email: 'aya.kimura@email.demo.nrkk.technology', password: 'Scenario-8nD4-aya', name: '木村 彩', isAdmin: false },
  { email: 'kenta.saito@email.demo.nrkk.technology', password: 'Scenario-3pF9-kenta', name: '斎藤 健太', isAdmin: false },
  { email: 'naomi.hashimoto@email.demo.nrkk.technology', password: 'Scenario-6jL5-naomi', name: '橋本 直美', isAdmin: false },
  { email: 'ryo.ishikawa@email.demo.nrkk.technology', password: 'Scenario-1zG7-ryo', name: '石川 亮', isAdmin: false },
];

export function rand<T>(arr: T[]): T {
  return arr[Math.floor(Math.random() * arr.length)];
}

export function randInt(min: number, max: number): number {
  return Math.floor(Math.random() * (max - min + 1)) + min;
}

export function sleep(ms: number): Promise<void> {
  return new Promise(resolve => setTimeout(resolve, ms));
}
