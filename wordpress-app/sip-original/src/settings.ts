import defaults from './data/settings-defaults.json';
export function setting<T>(key: string, fallback: T): T {
  return (window.sipWP?.settings?.[key] as T | undefined) ?? fallback;
}
export const site = setting('site', defaults.site);
export const basicPrices = setting('basePricePerM2', defaults.basePricePerM2) as Record<string, number>;
export const basicServices = setting('servicePrices', defaults.servicePrices) as Record<string, number>;
export const advancedPrices = setting('advancedPrices', defaults.advancedPrices);
export const phoneHref = 'tel:' + site.phone.replace(/[^+\d]/g, '');
