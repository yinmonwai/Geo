import { Alpine } from "alpinejs";
import { AxiosStatic } from "axios";
import { LoDashStatic } from "lodash";

declare global {
    var axios: AxiosStatic;
    var _: LoDashStatic;
    var Alpine: Alpine;
}
