export interface UserAccount {
  email: string;
  password: string;
  name: string;
  isAdmin: boolean;
}

export const USERS: UserAccount[] = [
  { email: 'admin@example.com',  password: 'password', name: '管理者 太郎', isAdmin: true  },
  { email: 'user1@example.com',  password: 'password', name: '田中 花子',   isAdmin: false },
  { email: 'user2@example.com',  password: 'password', name: '鈴木 次郎',   isAdmin: false },
  { email: 'user3@example.com',  password: 'password', name: '佐藤 三郎',   isAdmin: false },
  { email: 'user4@example.com',  password: 'password', name: '高橋 四郎',   isAdmin: false },
  { email: 'user5@example.com',  password: 'password', name: '伊藤 五郎',   isAdmin: false },
  { email: 'user6@example.com',  password: 'password', name: '渡辺 六郎',   isAdmin: false },
  { email: 'user7@example.com',  password: 'password', name: '中村 七子',   isAdmin: false },
  { email: 'user8@example.com',  password: 'password', name: '小林 八郎',   isAdmin: false },
  { email: 'user9@example.com',  password: 'password', name: '加藤 九子',   isAdmin: false },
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
