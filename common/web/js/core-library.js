// Core configuration
const CONFIG = {
    LOG_LEVEL: 10,
    ROOT_URL: null,
    CSRF_TOKEN: null
};

// Library initialization
class CoreLibrary {
    static init() {
        CONFIG.CSRF_TOKEN = this.getCsrfToken();
        CONFIG.ROOT_URL = $('meta[name="ajax-root-url"]').attr('content');
        console.log(`Library initialized with log level ${CONFIG.LOG_LEVEL}`);
    }

    static getCsrfToken() {
        return $('meta[name="csrf-token"]').attr('content') || null;
    }
}

// Logging utility
class Logger {
    static log(level, fx, msg) {
        if (level <= CONFIG.LOG_LEVEL) {
            const offset = level < 5 ? ' '.repeat(level * 4) : '--> ';
            //console.log(`[${this._getFullTimestamp()}] ${offset}${this._getCaller()}.${fx}: ${msg}`);
            console.log(`${offset}${this._getCaller()}.${fx}: ${msg}`);
        }
    }

    static _getCaller() {
        try {
            throw new Error();
        } catch (err) {
            let stack = err.stack;
            // N.B. stack === "Error\n  at Hello ...\n  at main ... \n...."
            let m = stack.match(/.*?log.*?\n(.*?)\n/);
            if (m) {
                const callingLine = m[1];
                const startPos = callingLine.indexOf(" at ") + 4;
                const endPos = callingLine.indexOf(".");
                const caller = callingLine.substring(startPos, endPos);
                return caller;
            }
        }
    }

    static _getFullTimestamp() {
        const pad = (n, s = 2) => (`${new Array(s).fill(0)}${n}`).slice(-s);
        const d = new Date();

        return `${pad(d.getFullYear(), 4)}-${pad(d.getMonth() + 1)}-${pad(d.getDate())} ${pad(d.getHours())}:${pad(d.getMinutes())}:${pad(d.getSeconds())}.${pad(d.getMilliseconds(), 3)}`;
    }

    static getCallerStack(msg) {
        console.log(`-----------------------------------------`);
        console.trace(`Error returned with message ${msg} from:`);
        console.log(`-----------------------------------------`);
    }
}

// DOM utilities
class DOMUtils {
    static exists(target) {
        const exists = $(target).length > 0;
        Logger.log(3, 'exists', `target=${target} => ${exists}`);
        if (!exists) {
            Logger.log(10, 'exists', `=> ${target} not found!`);
        }
        return exists;
    }

    static getParam(parameterId, defaultValue) {
        Logger.log(2, 'getParam', `parameterId=${parameterId}, defaultValue=${defaultValue}`);

        if (!parameterId) {
            Logger.log(10, 'getParam', `--> return default: ${defaultValue}`);
            return defaultValue;
        }

        const element = $(`#${parameterId}`);
        if (element.length) {
            const value = element.is('input, select, textarea') ? element.val() : element.html();
            if (value) {
                Logger.log(10, 'getParam', `--> return element: ${value}`);
                return value;
            }
        }

        Logger.log(10, 'getParam', `--> element '${parameterId}' not found, return default: ${defaultValue}`);
        return defaultValue;
    }
}

// AJAX utilities
class AjaxUtils {
    static buildUrl(route = 'site/index') {
        Logger.log(3, 'buildUrl', `route=${route}`);
        const actualRoute = route ?? 'site/index';
        return `${CONFIG.ROOT_URL}/index.php?r=${actualRoute.toLowerCase()}`;
    }

    static request( {url, method = 'POST', data = {}, timeout, successCallback, errorCallback}) {
        return $.ajax({
            url: this.buildUrl(url),
            method,
            dataType: 'json',
            timeout,
            headers: {'X-CSRF-Token': CONFIG.CSRF_TOKEN},
            data
        })
                .done(response => {
                    Logger.log(4, 'request', `success => error=${response.error} response=${JSON.stringify(response.msg, null, 2)}`);
                    if (response.error)
                        Logger.getCallerStack(response.msg);
                    successCallback?.(response);
                })
                .fail(error => {
                    Logger.log(4, 'request', `error=${error}`);
                    errorCallback?.({error: true, msg: 'Network error occurred'});
                });
    }

    static getContent( {target, url, data = {}, callback}) {
        Logger.log(3, 'getContent', `target=${target}, url=${url}`);

        if (!DOMUtils.exists(target))
            return;

        this.request({
            url,
            data,
            successCallback: (response) => {
                $(target).html(response.content);
                callback?.(response);
            }
        });
    }
}

/**
 * LanguageManager Class
 * Handles application language switching via AJAX
 */
class LanguageManager {
    /**
     * Sets the application language and reloads the page
     * @param {string} lang - Language code (e.g., 'en', 'fr')
     */
    static setLanguage(lang) {
        Logger.log(1, 'setLanguage', `lang=${lang}`);

        AjaxUtils.request({
            url: 'user/ajax-set-language',
            data: {lang},
            successCallback: (response) => {
                if (!response.error) {
                    window.location.reload();
                } else {
                    ToastManager.show('Language', response.msg, 'error');
                }
            }
        });
    }
}

// Add this new class to handle table operations
class TableManager {
    // Stale-request guard shared by every AJAX table loader (TableManager and
    // TableFilterManager, subclasses included): overlapping requests, from any
    // combination of filter/search, pagination and initial page loads, must
    // invalidate each other so only the latest response is rendered.
    static lastRequestId = 0;

    static loadGenericAjaxTable(pageNumber) {
        Logger.log(1, 'loadGenericAjaxTable', `pageNumber=${pageNumber}`);

        const requestId = ++TableManager.lastRequestId;

        const params = {
            page: pageNumber,
            limit: DOMUtils.getParam("limit", 10),
            container: DOMUtils.getParam("container", "ajaxContainer"),
            route: DOMUtils.getParam("route", null),
            currentTab: DOMUtils.getParam("currentTab", "Armor"),
            currentId: DOMUtils.getParam("currentId"),
            filter: DOMUtils.getParam("filter")
        };

        // Log parameters
        Object.entries(params).forEach(([key, value]) => {
            Logger.log(10, 'loadGenericAjaxTable', `${key}=${value}`);
        });

        AjaxUtils.request({
            url: params.route,
            data: params,
            successCallback: (response) => {
                Logger.log(4, 'loadGenericAjaxTable', `response=${Object.values(response)}`);
                if (requestId !== TableManager.lastRequestId) {
                    return;
                }
                $("#limit").html(response.limit);
                $(`#${params.container}`).html(response.content);
                window.location.href = "#top";
            }
        });
    }

    static setLimit(limit) {
        Logger.log(1, 'setLimit', `limit=${limit}`);
        $("#limit").html(limit);
        this.loadGenericAjaxTable(0);
    }
}

/**
 * ToastManager Class
 * Handles creation, display, and cleanup of toast notifications
 */
class ToastManager {

    /** Toasts deferred until every modal is closed */
    static deferredToasts = [];

    static modalListenerAttached = false;

    /** Timer of the pending flush attempt of the deferred toasts */
    static flushTimer = null;

    /** Toasts displayed from the deferred queue, retractable while a modal opens right after them */
    static displayedDeferredToasts = [];

    /** Delay before the first flush attempt of the deferred toasts */
    static FLUSH_DELAY_MS = 1500;

    /** A toast displayed from the deferred queue is retracted if a modal opens within this window */
    static RETRACT_WINDOW_MS = 3000;

    /** Maximum display attempts for a deferred toast before it is dropped */
    static MAX_TOAST_ATTEMPTS = 3;

    /**
     * Displays a toast notification
     * @param {string} header - Toast header text
     * @param {string} message - Main toast message
     * @param {string} severity - Message severity level
     */
    static show(header, message, severity) {
        this._display(header, message, severity);
    }

    /**
     * Displays a toast notification once every Bootstrap modal is closed:
     * a toast raised while a modal is open (e.g. an asynchronous quest
     * event received during an action outcome) would otherwise stay
     * hidden behind it
     * @param {string} header - Toast header text
     * @param {string} message - Main toast message
     * @param {string} severity - Message severity level
     */
    static showOnceModalsClosed(header, message, severity) {
        // Queue first and flush later: the outcome modal can open AFTER the
        // event arrives (the notification long-poll may return before the
        // action response that displays the modal), so the modal state must
        // be re-checked when flushing, not only on arrival
        this.deferredToasts.push({header: header, message: message, severity: severity, attempts: 0});
        this._listenForModalClose();
        this._scheduleFlush();
    }

    /**
     * Displays a toast notification
     * @param {string} header - Toast header text
     * @param {string} message - Main toast message
     * @param {string} severity - Message severity level
     */
    static _display(header, message, severity) {
        Logger.log(2, '_display', `header=${header}, message=${message}, severity=${severity}`);

        const target = '#toastContainer';
        if (!DOMUtils.exists(target))
            return;

        AjaxUtils.request({
            url: 'site/ajax-toast',
            data: {
                messageHeader: header,
                message: message,
                severity: severity
            },
            successCallback: (response) => {
                if (!response.error) {
                    this._appendAndShowToast(target, response);
                }
            }
        });
    }

    /**
     * Schedules the first flush attempt of the deferred toasts: toasts for
     * players with no modal open (e.g. not involved in the action) are
     * displayed after this delay
     */
    static _scheduleFlush() {
        if (this.flushTimer !== null) {
            return;
        }
        this.flushTimer = setTimeout(() => {
            this.flushTimer = null;
            this._flushDeferredToasts();
        }, this.FLUSH_DELAY_MS);
    }

    /**
     * Installs the one-time listeners that manage the deferred toasts:
     * flush when a modal is closed, retract when a modal opens
     */
    static _listenForModalClose() {
        if (this.modalListenerAttached) {
            return;
        }
        this.modalListenerAttached = true;
        document.addEventListener('hidden.bs.modal', () => this._flushDeferredToasts());
        document.addEventListener('show.bs.modal', () => this._retractDisplayedToasts());
    }

    /**
     * Displays the deferred toasts, unless a modal is open
     */
    static _flushDeferredToasts() {
        if (this.deferredToasts.length === 0) {
            return;
        }
        if (document.querySelector('.modal.show')) {
            return;
        }
        const deferred = this.deferredToasts.splice(0);
        deferred.forEach((toast) => this._displayTrackedToast(toast));
    }

    /**
     * Displays a toast from the deferred queue and keeps track of it, so
     * that it can be retracted if a modal opens right after (the modal may
     * open after a flush attempt even though it would have triggered the
     * deferral)
     * @param {Object} toast - Deferred toast (header, message, severity, attempts)
     */
    static _displayTrackedToast(toast) {
        const target = '#toastContainer';
        if (!DOMUtils.exists(target))
            return;

        const displayedAt = Date.now();
        AjaxUtils.request({
            url: 'site/ajax-toast',
            data: {
                messageHeader: toast.header,
                message: toast.message,
                severity: toast.severity
            },
            successCallback: (response) => {
                if (!response.error) {
                    if (document.querySelector('.modal.show')) {
                        // A modal opened while the request was pending:
                        // keep the toast deferred, it will be displayed when
                        // the modal closes
                        this._requeue(toast);
                        return;
                    }
                    this._appendAndShowToast(target, response);
                    this.displayedDeferredToasts.push({
                        uuid: response.UUID,
                        header: toast.header,
                        message: toast.message,
                        severity: toast.severity,
                        displayedAt: displayedAt
                    });
                    return;
                }
                this._requeue(toast);
            },
            errorCallback: () => this._requeue(toast)
        });
    }

    /**
     * Queues a toast again after a failed display attempt, until the
     * maximum number of attempts is reached
     * @param {Object} toast - Deferred toast (header, message, severity, attempts)
     */
    static _requeue(toast) {
        toast.attempts += 1;
        if (toast.attempts >= this.MAX_TOAST_ATTEMPTS) {
            Logger.log(1, '_requeue', `Dropping toast after ${toast.attempts} attempts: ${toast.message}`);
            return;
        }
        this.deferredToasts.push(toast);
        this._scheduleFlush();
    }

    /**
     * Removes the toasts recently displayed from the deferred queue and
     * queues them again: they will be re-displayed when the modal closes
     */
    static _retractDisplayedToasts() {
        if (this.displayedDeferredToasts.length === 0) {
            return;
        }
        const now = Date.now();
        const retracted = [];
        this.displayedDeferredToasts = this.displayedDeferredToasts.filter((entry) => {
            if (now - entry.displayedAt > this.RETRACT_WINDOW_MS) {
                return false;
            }
            const element = document.getElementById(entry.uuid);
            if (element === null) {
                return false;
            }
            element.remove();
            retracted.push({header: entry.header, message: entry.message, severity: entry.severity, attempts: 0});
            return false;
        });
        if (retracted.length > 0) {
            Logger.log(2, '_retractDisplayedToasts', `retracted=${retracted.length}`);
            this.deferredToasts.push(...retracted);
            this._scheduleFlush();
        }
    }

    /**
     * Appends and displays a new toast
     * @param {string} target - Toast container selector
     * @param {Object} response - Server response containing toast data
     */
    static _appendAndShowToast(target, response) {
        const currentContent = $(target).html();
        $(target).html(currentContent + response.content);
        this._displayToast(response.UUID);
    }

    /**
     * Displays and manages toast lifecycle
     * @param {string} UUID - Unique identifier for the toast
     */
    static _displayToast(UUID) {
        Logger.log(2, '_displayToast', `UUID=${UUID}`);

        const target = `#${UUID}`;
        if (!DOMUtils.exists(target))
            return;

        // Initialize and show Bootstrap toast
        const toast = new bootstrap.Toast($(target));
        toast.show();

        // Cleanup after display
        setTimeout(() => $(target).remove(), 3000);
    }
}

/**
 * UserManager Class
 * Handles user role management and access rights
 */
class UserManager {
    /**
     * Updates user role status
     * @param {number} userId - User identifier
     * @param {string} role - Role to set
     */
    static setRole(userId, role) {
        Logger.log(1, 'setRole', `userId=${userId}, role=${role}`);

        const inputControl = $(`#user-${role}-${userId}`);
        if (!inputControl.length)
            return;

        const checked = inputControl.is(":checked");
        const status = checked ? 1 : 0;

        Logger.log(10, 'setRole', `checked=${checked}, status=${status}`);

        AjaxUtils.request({
            url: 'user/ajax-set-role',
            data: {id: userId, role, status},
            successCallback: (response) => {
                ToastManager.show(
                        response.error ? "Error" : "User role",
                        response.msg,
                        response.error ? 'error' : 'info'
                        );
            }
        });
    }

    /**
     * Updates access right status
     * @param {number} id - Access right identifier
     * @param {string} access - Access type to set
     */
    static setAccessRight(id, access) {
        Logger.log(1, 'setAccessRight', `id=${id}, access=${access}`);

        const inputControl = $(`#access-right-${access}-${id}`);
        if (!inputControl.length)
            return;

        const checked = inputControl.is(":checked");
        const status = checked ? 1 : 0;

        Logger.log(10, 'setAccessRight', `checked=${checked}, status=${status}`);

        AjaxUtils.request({
            url: 'access-right/ajax-set-access-right',
            data: {id, access, status},
            successCallback: (response) => {
                ToastManager.show(
                        response.error ? "Error" : "Access right",
                        response.msg,
                        response.error ? 'error' : 'info'
                        );
            }
        });
    }
}

class LayoutInitializer {
    static initAjaxPage() {
        $(document).ready(() => {
            // Prefer TableFilterManager so the initial load shares the request
            // guard of the filter/pagination loads and cannot overwrite them
            if (typeof TableFilterManager !== 'undefined' && TableFilterManager.loadGenericAjaxTable) {
                TableFilterManager.loadGenericAjaxTable(0);
            } else if (typeof TableManager !== 'undefined' && TableManager.loadGenericAjaxTable) {
                TableManager.loadGenericAjaxTable(0);
            } else {
                console.error('TableManager or loadGenericAjaxTable method not found.');
            }
        });
    }

    static initNavbarLobby() {
        $(document).ready(() => {
            $('#notificationDropdown').on('show.bs.dropdown', () => {
                let n = $('#notificationCounter').text();
                // Assuming playerId is globally available or accessible here.
                // This might need adjustment based on how playerId is set in your actual application.
                let playerId = typeof currentPlayerId !== 'undefined' ? currentPlayerId : null;

                if (playerId && parseInt(n) > 0) {
                    if (typeof NotificationHandler !== 'undefined' && NotificationHandler.executeRequest) {
                        let config = {
                            route: 'notification/ajax-mark-as-read',
                            method: 'POST',
                            placeholder: 'notificationCounter',
                            badge: true
                        };
                        let data = {playerId: playerId};
                        NotificationHandler.executeRequest(config, data);
                    } else {
                        console.error('NotificationHandler or executeRequest method not found.');
                    }
                }
            });
        });
    }
}

/**
 * ItemManager Class
 * Handles item-related operations and tab management
 */
class ItemManager {
    /**
     * Loads and displays items for a specific type
     * @param {number} itemTypeId - Type of items to load
     * @param {string} itemTypeName - Item type name
     */
    static loadTypeTab(itemTypeId, itemTypeName) {
        Logger.log(1, 'loadTypeTab', `itemTypeId=${itemTypeId}, itemTypeName=${itemTypeName}`);

        $("#container").html(`ajax-${itemTypeId}`);
        $("#currentTab").html(itemTypeId);

        TableManager.loadGenericAjaxTable(0);
    }
}

/**
 * ButtonManager Class
 * Handles action buttons click events
 */
class ActionButtonManager {

    /***********************************************/
    /*        Page initialization Methods          */
    /***********************************************/

    static initActionButton() {
        Logger.log(1, 'initActionButton', ``);
        $(document).ready(() => {

            // Select all elements with an ID that starts with 'actionButton-'
            const buttons = document.querySelectorAll('[id^="actionButton-"]');

            // Loop through each button and add the event listener
            buttons.forEach(button => {
                button.addEventListener('click', (event) => {
                    Logger.log(10, 'initActionButton', `Click on button ${button.getAttribute('id')}`);
                    // Prevent the default action
                    event.preventDefault();

                    // Retrieve the suffix from the button's ID
                    const suffix = button.getAttribute('id');

                    // Split the ID to extract the operation and item ID
                    var parts = suffix.split('-');
                    var controller = parts[1]; // This will be 'add', 'remove', or 'delete'
                    var action = parts[2]; // This will be 'add', 'remove', or 'delete'
                    var id = parts[3]; // This will be the item ID (e.g., '20', '22', '120')

                    // You can now use the operation and id to perform the desired action
                    // For example, call a function to handle the cart operation
                    ActionButtonManager.handleAction(controller, action, id);
                });
            });
        });
    }

    static handleAction(controller, action, id) {
        Logger.log(1, 'handleAction', `controller=${controller}, action=${action}, id=${id}`);
        AjaxUtils.request({
            url: `${controller}/${action}`,
            data: {id},
            successCallback: (response) => {
                ToastManager.show('Shop', response.msg, response.error ? 'error' : 'info');
            }
        });
    }
}

// Initialize library immediately
CoreLibrary.init();

$(document).ready(() => {
    ActionButtonManager.initActionButton();
});
