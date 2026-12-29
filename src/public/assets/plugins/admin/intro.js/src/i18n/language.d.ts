declare const languages: {
    readonly en_US: {
        buttons: {
            next: string;
            prev: string;
            skip: string;
            done: string;
            gotIt: string;
        };
        messages: {
            dontShowAgainLabel: string;
            stepNumbersOfLabel: string;
        };
    };
    readonly fa_IR: {
        buttons: {
            next: string;
            prev: string;
            skip: string;
            done: string;
            gotIt: string;
        };
        messages: {
            dontShowAgainLabel: string;
            stepNumbersOfLabel: string;
        };
    };
    readonly de_DE: {
        buttons: {
            next: string;
            prev: string;
            skip: string;
            done: string;
            gotIt: string;
        };
        messages: {
            dontShowAgainLabel: string;
            stepNumbersOfLabel: string;
        };
    };
    readonly es_ES: {
        buttons: {
            next: string;
            prev: string;
            skip: string;
            done: string;
            gotIt: string;
        };
        messages: {
            dontShowAgainLabel: string;
            stepNumbersOfLabel: string;
        };
    };
    readonly fr_FR: {
        buttons: {
            next: string;
            prev: string;
            skip: string;
            done: string;
            gotIt: string;
        };
        messages: {
            dontShowAgainLabel: string;
            stepNumbersOfLabel: string;
        };
    };
    readonly ar_SA: {
        buttons: {
            next: string;
            prev: string;
            skip: string;
            done: string;
            gotIt: string;
        };
        messages: {
            dontShowAgainLabel: string;
            stepNumbersOfLabel: string;
        };
    };
    readonly ru_RU: {
        buttons: {
            next: string;
            prev: string;
            skip: string;
            done: string;
            gotIt: string;
        };
        messages: {
            dontShowAgainLabel: string;
            stepNumbersOfLabel: string;
        };
    };
    readonly zh_CN: {
        buttons: {
            next: string;
            prev: string;
            skip: string;
            done: string;
            gotIt: string;
        };
        messages: {
            dontShowAgainLabel: string;
            stepNumbersOfLabel: string;
        };
    };
    readonly pt_BR: {
        buttons: {
            next: string;
            prev: string;
            skip: string;
            done: string;
            gotIt: string;
        };
        messages: {
            dontShowAgainLabel: string;
            stepNumbersOfLabel: string;
        };
    };
    readonly it_IT: {
        buttons: {
            next: string;
            prev: string;
            skip: string;
            done: string;
            gotIt: string;
        };
        messages: {
            dontShowAgainLabel: string;
            stepNumbersOfLabel: string;
        };
    };
    readonly ja_JP: {
        buttons: {
            next: string;
            prev: string;
            skip: string;
            done: string;
            gotIt: string;
        };
        messages: {
            dontShowAgainLabel: string;
            stepNumbersOfLabel: string;
        };
    };
    readonly tr_TR: {
        buttons: {
            next: string;
            prev: string;
            skip: string;
            done: string;
            gotIt: string;
        };
        messages: {
            dontShowAgainLabel: string;
            stepNumbersOfLabel: string;
        };
    };
    readonly ko_KR: {
        buttons: {
            next: string;
            prev: string;
            skip: string;
            done: string;
            gotIt: string;
        };
        messages: {
            dontShowAgainLabel: string;
            stepNumbersOfLabel: string;
        };
    };
};
export type LanguageCode = keyof typeof languages;
export declare const DefaultLanguage: "en_US" | "fa_IR" | "de_DE" | "es_ES" | "fr_FR" | "ar_SA" | "ru_RU" | "zh_CN" | "pt_BR" | "it_IT" | "ja_JP" | "tr_TR" | "ko_KR";
export declare function getAvailableLanguages(): LanguageCode[];
export declare class Translator {
    private _languageCode;
    constructor(languageCode?: LanguageCode);
    setLanguage(code: LanguageCode): void;
    getLanguage(): LanguageCode;
    private get messages();
    private getString;
    translate(message: string): string;
}
export {};
