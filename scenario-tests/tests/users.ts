export interface UserAccount {
  email: string;
  password: string;
  name: string;
  isAdmin: boolean;
}

export const USERS: UserAccount[] = [
  { email: 'taro.kanrisha@email.demo.nrkk.technology',      password: 'password', name: '管理者 太郎', isAdmin: true  },
  { email: 'hanako.tanaka@email.demo.nrkk.technology',      password: 'qwerty',   name: '田中 花子',   isAdmin: false },
  { email: 'jiro.suzuki@email.demo.nrkk.technology',        password: '123456',   name: '鈴木 次郎',   isAdmin: false },
  { email: 'saburo.sato@email.demo.nrkk.technology',        password: 'welcome',  name: '佐藤 三郎',   isAdmin: false },
  { email: 'shiro.takahashi@email.demo.nrkk.technology',    password: 'letmein',  name: '高橋 四郎',   isAdmin: false },
  { email: 'goro.ito@email.demo.nrkk.technology',           password: 'iloveyou', name: '伊藤 五郎',   isAdmin: false },
  { email: 'rokuro.watanabe@email.demo.nrkk.technology',    password: '123456',   name: '渡辺 六郎',   isAdmin: false },
  { email: 'nanako.nakamura@email.demo.nrkk.technology',    password: 'qwerty',   name: '中村 七子',   isAdmin: false },
  { email: 'hachiro.kobayashi@email.demo.nrkk.technology',  password: 'monkey',   name: '小林 八郎',   isAdmin: false },
  { email: 'kyuko.kato@email.demo.nrkk.technology',         password: 'welcome',  name: '加藤 九子',   isAdmin: false },
];

export function pickUser(workerIndex: number): UserAccount {
  return USERS[workerIndex % USERS.length];
}

export function rand<T>(arr: T[]): T {
  return arr[Math.floor(Math.random() * arr.length)];
}

export function randInt(min: number, max: number): number {
  return Math.floor(Math.random() * (max - min + 1)) + min;
}

export function sleep(ms: number): Promise<void> {
  return new Promise(resolve => setTimeout(resolve, ms));
}
