import { HintPosition } from "./hintItem";
/**
 * Aligns hint position
 *
 * @api private
 */
export declare const alignHintPosition: (position: HintPosition, hintElement: HTMLElement, targetElement?: HTMLElement) => void;
/**
 * The center of the hint icon of an element, in viewport coordinates
 *
 * @api private
 */
export declare const hintIconCenter: (position: HintPosition, targetElement: HTMLElement) => {
    x: number;
    y: number;
};
