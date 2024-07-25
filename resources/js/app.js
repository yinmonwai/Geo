import "./bootstrap";

import _ from "lodash";

// import jQuery from 'jquery';
// window.$ = jQuery;

window._ = _;

import Alpine from "alpinejs";
import collapse from "@alpinejs/collapse";
import focus from "@alpinejs/focus";
import intersect from "@alpinejs/intersect";
import mask from "@alpinejs/mask";
import morph from "@alpinejs/morph";
import persist from "@alpinejs/persist";

import flatpickr from "flatpickr";
import monthSelectPlugin from "flatpickr/dist/plugins/monthSelect";
import "flatpickr/dist/flatpickr.min.css";
import "flatpickr/dist/plugins/monthSelect/style.css";

Alpine.plugin(collapse);
Alpine.plugin(focus);
Alpine.plugin(intersect);
Alpine.plugin(mask);
Alpine.plugin(morph);
Alpine.plugin(persist);

window.Alpine = Alpine;

addEventListener("alpine:init", () => {
    Alpine.directive("flatpickr-month", (el, directive, { Alpine }) => {
        const instance = flatpickr(el, {
            plugins: [new monthSelectPlugin()],
        });
        el.readOnly = false;
        Alpine.effect(() => {
            Alpine.evaluate(el, el.getAttribute("x-model"));
            instance.updateValue();
        });
    });
});

Alpine.start();
