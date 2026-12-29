import { Hint } from "./packages/hint";
import { Tour } from "./packages/tour";
import { registerTheme, registerThemes, getThemePath, getRegisteredThemes } from "./packages/tour/theme";
export type { ThemeType, ThemeRegistration } from "./packages/tour/theme";
export type { TourEvent, TourEventType } from "./packages/tour/callback";
declare class LegacyIntroJs extends Tour {
    /**
     * @deprecated introJs().addHints() is deprecated, please use introJs.hint().addHints() instead
     * @param args
     */
    addHints(..._: any[]): void;
    /**
     * @deprecated introJs().addHint() is deprecated, please use introJs.hint.addHint() instead
     * @param args
     */
    addHint(..._: any[]): void;
    /**
     * @deprecated introJs().removeHints() is deprecated, please use introJs.hint.hideHints() instead
     * @param args
     */
    removeHints(..._: any[]): void;
}
/**
 * Intro.js module
 */
declare const introJs: {
    (elementOrSelector?: string | HTMLElement): LegacyIntroJs;
    /**
     * Create a new Intro.js Tour instance
     * @param elementOrSelector Optional target element to start the Tour on
     */
    tour(elementOrSelector?: string | HTMLElement): Tour;
    /**
     * Create a new Intro.js Hint instance
     * @param elementOrSelector Optional target element to start the Hint on
     */
    hint(elementOrSelector?: string | HTMLElement): Hint;
    /**
     * Current Intro.js version
     */
    version: string;
    /**
     * Register a custom theme so it can be referenced by name in the `theme` tour option
     */
    registerTheme: typeof registerTheme;
    /**
     * Register multiple custom themes at once
     */
    registerThemes: typeof registerThemes;
    /**
     * Get the CSS path registered for a given theme name, if any
     */
    getThemePath: typeof getThemePath;
    /**
     * List the names of all currently registered themes
     */
    getRegisteredThemes: typeof getRegisteredThemes;
};
export default introJs;
