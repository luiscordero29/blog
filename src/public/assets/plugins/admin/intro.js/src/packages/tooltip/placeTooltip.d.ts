type Side = "top" | "bottom" | "left" | "right";
type Placement = Side | `${Side}-start` | `${Side}-end`;
import type { TooltipPosition } from "./tooltipPosition";
export declare const toPlacement: (position: TooltipPosition) => Placement;
export declare const toPosition: (placement: Placement) => TooltipPosition;
export type PlaceTooltipResult = {
    x: number;
    y: number;
    position: TooltipPosition;
    arrowX?: number;
    arrowY?: number;
    availableWidth?: number;
};
/**
 * Computes where the tooltip goes next to its reference element. Our own
 * types only, so nothing from @floating-ui leaks into the published .d.ts
 */
export declare const placeTooltip: (reference: HTMLElement, tooltip: HTMLElement, arrowElement: HTMLElement, position: TooltipPosition, autoPosition: boolean, positionPrecedence: TooltipPosition[]) => Promise<PlaceTooltipResult>;
export {};
