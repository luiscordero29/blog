type Box = {
    left: number;
    top: number;
    right: number;
    bottom: number;
};
/**
 * The box (in viewport coordinates) that the elements around an element
 * clip it to, or undefined when none of them clips it
 *
 * @api private
 */
export declare function clippingBounds(element: Element): Box | undefined;
/**
 * Whether a point (in viewport coordinates) of an element is cut off by one
 * of the elements around it that clip their content (e.g. a scroll
 * container scrolled away from it)
 *
 * @api private
 */
export default function isClippedByContainers(element: HTMLElement, x: number, y: number): boolean;
/**
 * The part of an element that the elements around it don't clip, in
 * viewport coordinates. Its width or height is 0 when nothing of the
 * element is visible.
 *
 * @api private
 */
export declare function visibleRect(element: Element): Box;
export {};
