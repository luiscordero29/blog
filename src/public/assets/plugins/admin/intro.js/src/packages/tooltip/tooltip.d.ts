import { ChildDom, State } from "../dom";
import { TooltipPosition } from "./tooltipPosition";
export declare const TooltipArrow: (props: {
    tooltipPosition: State<TooltipPosition>;
    arrowX: State<number | undefined>;
    arrowY: State<number | undefined>;
}) => HTMLDivElement;
export type TooltipProps = {
    position: TooltipPosition;
    element: HTMLElement;
    refreshes: State<number>;
    hintMode: boolean;
    showStepNumbers: boolean;
    transitionDuration?: number;
    autoPosition: boolean;
    positionPrecedence: TooltipPosition[];
    onClick?: (e: any) => void;
    className?: string;
    text: string;
    onRendered?: () => void;
};
export declare const Tooltip: ({ position: initialPosition, element: _element, refreshes, hintMode: _hintMode, showStepNumbers: _showStepNumbers, transitionDuration, positionPrecedence, className, autoPosition, text, onClick, onRendered, }: TooltipProps, children?: ChildDom[]) => HTMLDivElement;
