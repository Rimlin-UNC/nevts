import type { UserProfile } from './data/users';
declare global {
  interface Window { sipWP?: { api: string; nonce: string; login: string; logout: string; register: string; recovery: string; profile: UserProfile | null; admin: string; settings?: Record<string, unknown>; pages?: Record<string, string>; preferences?: Preferences; likedArticles?: number[]; leaderboard?: import("./data/users").LeaderboardUser[]; articles?: import("./data/blogArticles").BlogArticle[]; listings?: import("./data/listings").Listing[] } }
}
export const wp = window.sipWP;
export interface Preferences { savedArticles: number[]; favoriteListings: number[]; avatarId: string | null; notifications: Record<string, boolean> }
export const emptyPreferences: Preferences = {savedArticles: [], favoriteListings: [], avatarId: null, notifications: {}};
export async function savePreference(body: unknown) {
  const prefs: Preferences = await wpRequest('preferences', body);
  if (wp) wp.preferences = prefs;
  return prefs;
}
export async function wpRequest(path: string, body: unknown) {
  if (!wp) throw new Error('Сервер WordPress не подключён. Отправка доступна только на установленном сайте.');
  const response = await fetch(wp.api + path, { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': wp.nonce }, body: JSON.stringify(body) });
  const data = await response.json();
  if (!response.ok) throw new Error(data.message || 'Не удалось сохранить данные.');
  return data;
}
export function showError(error: unknown) { window.alert(error instanceof Error ? error.message : 'Ошибка сервера'); }
