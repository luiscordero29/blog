import { ScrollTo } from "../packages/tour/steps";
/**
 * To change the scroll of `window` after highlighting an element
 *
 * @api private
 */
export default function scrollTo(scrollToElement: boolean, scrollTo: ScrollTo, scrollPadding: number, targetElement: HTMLElement, tooltipLayer: HTMLElement): void;
/**
 * Once the tooltip is placed next to its target, make sure the user can see
 * it: on a small screen a tall target leaves no room for it on any side.
 * A tooltip that a theme fixes to the screen (like the bottom bar of the
 * royal theme) can't be placed next to the target: then scroll the target
 * out from under it instead
 */
export declare function scrollTooltipIntoView(scrollToElement: boolean, scrollTo: ScrollTo, scrollPadding: number, tooltip: HTMLElement, targetElement?: HTMLElement): void;
