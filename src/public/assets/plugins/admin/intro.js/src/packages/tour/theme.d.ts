export type ThemeType = "light" | "dark" | "auto" | string;
export interface ThemeOptions {
    theme?: ThemeType;
    root?: HTMLElement;
    themePath?: string;
}
export interface ThemeRegistration {
    name: string;
    cssPath: string;
}
export declare function registerTheme(name: string, cssPath: string): void;
export declare function registerThemes(themes: ThemeRegistration[]): void;
export declare function getThemePath(themeName: string): string | undefined;
export declare function getRegisteredThemes(): string[];
export declare class Theme {
    private _theme;
    private _root;
    private _currentThemeName;
    private _loadedThemeId;
    private mqlDark;
    private boundHandleSystemThemeChange;
    private themeType;
    constructor(options?: ThemeOptions);
    private syncAutoListener;
    private removeAutoListener;
    private resolveTheme;
    private loadThemeCss;
    private onCssLoaded;
    private handleSystemThemeChange;
    private applyToRoot;
    setTheme(themeType: ThemeType, themePath?: string): Promise<void>;
    setRoot(root: HTMLElement): void;
    destroy(): void;
    get value(): "light" | "dark";
    get currentTheme(): string;
}
