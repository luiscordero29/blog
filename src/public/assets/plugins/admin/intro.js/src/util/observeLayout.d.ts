export type LayoutObserver = {
    /** also watch the size of this element */
    observe: (element: Element) => void;
    unobserve: (element: Element) => void;
    disconnect: () => void;
};
/**
 * Calls `onChange` (at most once per frame) when something happened that
 * may have moved or resized elements on the page: the DOM changed (outside
 * of what `ignore` returns true for, like our own layers), the page or an
 * observed element was resized, a transition or an animation ended, or an
 * image loaded. `onChange` checks whether what it cares about really moved.
 *
 * @api private
 */
export default function observeLayout(onChange: () => void, ignore?: (node: Node) => boolean): LayoutObserver;
