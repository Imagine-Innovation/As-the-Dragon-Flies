class VirtualTableTop {
    constructor(options = {}) {
        this.context = {};
        this.modal = null;
        this.options = {
            ...options
        };
        this.isDispatchingLocalEvent = false;
    }

    init() {
        this._loadContext();
        Logger.log(1, 'init', `context=${JSON.stringify(this.context, null, 2)}`);

        this._updateMission(this.context.missionId);
        this._getTurnMessage(this.context.questProgressId);
        this._updateActions(this.context.playerId, this.context.currentPlayerId, this.context.questProgressId);
    }

    _getTurnMessage(questProgressId) {
        Logger.log(2, '_getTurnMessage', `questProgressId=${questProgressId}`);
        if (!questProgressId)
            return;

        AjaxUtils.request({
            url: 'game/ajax-turn',
            method: 'GET',
            data: { questProgressId: questProgressId },
            successCallback: (response) => {
                if (!response.error && response.turnMessage) {
                    this._updateTurn(response.turnMessage);
                }
            }
        });
    }

    _loadContext() {
        const dialogLog = this.context?.dialogLog || (DOMUtils.exists('#hiddenDialogLog') ? DOMUtils.getParam('hiddenDialogLog') : '');
        const actionId = this.context?.actionId || (DOMUtils.exists('#hiddenQuestActionId') ? DOMUtils.getParam('hiddenQuestActionId') : '');
        this.context = {
            storyId: DOMUtils.getParam('hiddenStoryId'),
            questId: DOMUtils.getParam('hiddenQuestId'),
            questUuid: DOMUtils.getParam('hiddenQuestUuid'),
            playerId: DOMUtils.getParam('hiddenPlayerId'),
            currentPlayerId: DOMUtils.getParam('hiddenCurrentPlayerId'),
            currentPlayerName: DOMUtils.getParam('hiddenCurrentPlayerName'),
            missionId: DOMUtils.getParam('hiddenQuestMissionId'),
            questProgressId: DOMUtils.getParam('hiddenQuestProgressId'),
            actionId: actionId,
            dialogLog: dialogLog
        };
    }

    _saveContext() {
        $('#hiddenStoryId').val(this.context.storyId);
        $('#hiddenQuestId').val(this.context.questId);
        $('#hiddenQuestUuid').val(this.context.questUuid);
        $('#hiddenPlayerId').val(this.context.playerId);
        $('#hiddenCurrentPlayerId').val(this.context.currentPlayerId);
        $('#hiddenCurrentPlayerName').val(this.context.currentPlayerName);
        $('#hiddenQuestMissionId').val(this.context.missionId);
        $('#hiddenQuestProgressId').val(this.context.questProgressId);
        $('#hiddenQuestActionId').val(this.context.actionId);
    }

    updateContext(newData) {
        this._loadContext();
        Logger.log(2, 'updateContext', `newData=${JSON.stringify(newData, null, 2)}`);
        this.context = {
            ...this.context,
            ...newData
        };
        Logger.log(2, 'updateContext', `context=${JSON.stringify(this.context, null, 2)}`);
        this._saveContext();
    }

    refresh(questId, message = null) {
        Logger.log(1, 'refresh', `questId=${questId}, message=${message}`);
        if (message)
            ToastManager.show('Tavern message', message, 'info');

        this._updatePlayer(this.context.playerId);
        this._updateQuestMembers(questId);
    }

    refreshMission(questId, playerId, detail) {
        Logger.log(1, 'refreshMission', `questId=${questId}, playerId=${playerId}, detail=${JSON.stringify(detail, null, 2)}`);

        const toastMessage = (playerId === detail.nextPlayerId) ? detail.toastMessage?.current : detail.toastMessage?.other;

        if (toastMessage) {
            ToastManager.show('Game message', toastMessage, 'info');
        }

        const turnMessage = (playerId === detail.nextPlayerId) ? detail.turnMessage?.current : detail.turnMessage?.other;

        if (detail.nextPlayerId && detail.nextPlayerName) {
            this.updateContext({
                currentPlayerId: detail.nextPlayerId,
                currentPlayerName: detail.nextPlayerName
            });
        }

        this._updatePlayer(playerId);
        this._updateQuestMembers(questId);
        this._updateMission(detail.nextMissionId);
        this._updateTurn(turnMessage);
        this._updateActions(playerId, detail.nextPlayerId, detail.nextQuestProgressId);
    }

    refreshTurn(questId, playerId, detail) {
        Logger.log(1, 'refreshTurn', `questId=${questId}, playerId=${playerId}, detail=${JSON.stringify(detail, null, 2)}`);

        const toastMessage = (playerId === detail.nextPlayerId) ? detail.toastMessage?.current : detail.toastMessage?.other;

        if (toastMessage) {
            ToastManager.show('Game message', toastMessage, 'info');
        }

        const turnMessage = (playerId === detail.nextPlayerId) ? detail.turnMessage?.current : detail.turnMessage?.other;

        if (detail.nextPlayerId && detail.nextPlayerName) {
            this.updateContext({
                currentPlayerId: detail.nextPlayerId,
                currentPlayerName: detail.nextPlayerName
            });
        }

        this._updatePlayer(playerId);
        this._updateQuestMembers(questId);
        this._updateTurn(turnMessage);
        this._updateActions(playerId, detail.nextPlayerId, detail.questProgressId);
    }

    _updateQuestMembers(questId) {
        Logger.log(2, '_updateQuestMembers', `questId=${questId}`);
        const asideTarget = `#questMembers-aside`;
        if (!DOMUtils.exists(asideTarget))
            return;
        const offcanvasTarget = `#questMembers-offcanvas`;
        if (!DOMUtils.exists(offcanvasTarget))
            return;
        AjaxUtils.request({
            url: 'quest/ajax-quest-members',
            method: 'GET',
            data: {questId: questId, render: 'game-members'},
            successCallback: (response) => {
                if (!response.error) {
                    const content = response.content;
                    $(asideTarget).html(content);
                    $(offcanvasTarget).html(content);
                }
            }
        });
    }

    _updatePlayer(playerId) {
        Logger.log(2, '_updatePlayer', `playerId=${playerId}`);
        const asideTarget = `#player-aside`;
        if (!DOMUtils.exists(asideTarget))
            return;

        const offcanvasTarget = `#player-offcanvas`;
        if (!DOMUtils.exists(offcanvasTarget))
            return;

        AjaxUtils.request({
            url: 'game/ajax-player',
            method: 'GET',
            data: {id: playerId},
            successCallback: (response) => {
                if (!response.error) {
                    const content = response.content;
                    $(asideTarget).html(content);
                    $(offcanvasTarget).html(content);
                }
            }
        });
    }

    _updateMission(missionId) {
        Logger.log(2, '_updateMission', `missionId=${missionId}`);

        // No mission in progress (e.g. the quest is over): calling the endpoint
        // without its required parameter would fail with a 400 Bad Request.
        if (!missionId) {
            return;
        }

        const targetTitle = `#missionTitle`;
        if (!DOMUtils.exists(targetTitle))
            return;

        const targetDescription = `#description`;
        if (!DOMUtils.exists(targetDescription))
            return;

        AjaxUtils.request({
            url: 'game/ajax-mission',
            method: 'GET',
            data: {missionId: missionId},
            successCallback: (response) => {
                if (!response.error) {
                    const content = response.content;
                    if (DOMUtils.exists(targetDescription)) {
                        $(targetDescription).html(content);
                    }
                    if (DOMUtils.exists(targetTitle)) {
                        $(targetTitle).html(response.title);
                    }
                    this.updateContext({missionId: missionId});
                }
            }
        });
    }

    _updateTurn(message) {
        Logger.log(2, '_updateTurn', `message=${message}`);

        const target = `#turnDescription`;
        if (!DOMUtils.exists(target) || !message)
            return;

        $(target).text(message);
    }

    /**
     * 
     * @returns {void}
     */
    __hideActionList() {
        const target = `#actionList`;
        if (!DOMUtils.exists(target))
            return;

        $(target).addClass('d-none');
    }

    /**
     * 
     * @returns {void}
     */
    __showActionList() {
        const target = `#actionList`;
        if (!DOMUtils.exists(target))
            return;

        $(target).removeClass('d-none');
    }
    /**
     * 
     * @param {int} playerId
     * @param {int} currentPlayerId
     * @param {int} questProgressId
     * @returns {void}
     */
    _updateActions(playerId, currentPlayerId, questProgressId) {
        Logger.log(2, '_updateActions', `playerId=${playerId}, currentPlayerId=${currentPlayerId}, questProgressId=${questProgressId}`);
        const target = `#actionList`;
        if (!DOMUtils.exists(target))
            return;

        // No quest progress in progress (e.g. the quest is over): calling the
        // endpoint without its required parameter would fail with a 400.
        if (!questProgressId) {
            return;
        }

        if (playerId !== currentPlayerId) {
            // The player is not the one who is playing, 
            // the action card is hidden, and we stop there.
            this.__hideActionList();
            return;
        }

        AjaxUtils.request({
            url: 'game/ajax-actions',
            method: 'GET',
            data: {questProgressId: questProgressId},
            successCallback: (response) => {
                this._handleResponseEvent(response);
                const content = response.error ? response.msg : response.content;
                if (!response.error) {
                    this.updateContext({questProgressId: questProgressId});
                }
                $(target).html(content);
                this.__showActionList();
            }
        });
    }

    _handleResponseEvent(response) {
        if (this.isDispatchingLocalEvent) {
            Logger.log(1, '_handleResponseEvent', 'Local event dispatch already in progress, skipping nested dispatch');
            return false;
        }

        if (response && response.event && response.payload && typeof notificationClient !== 'undefined') {
            Logger.log(2, '_handleResponseEvent', `Triggering local event: ${response.event}`);
            const eventData = this._normalizeLocalEventPayload(response.event, response.payload);
            if (!eventData) {
                Logger.log(1, '_handleResponseEvent', `Ignoring local event ${response.event}: payload contract mismatch`);
                return false;
            }

            this.isDispatchingLocalEvent = true;
            try {
                notificationClient.triggerEvent(response.event, eventData);
            } finally {
                this.isDispatchingLocalEvent = false;
            }
            return true;
        }
        return false;
    }

    _normalizeLocalEventPayload(eventType, payload) {
        if (!payload || typeof payload !== 'object') {
            return null;
        }

        const normalizedPayload = {
            ...payload,
            type: payload.type ?? eventType,
        };

        const eventWithDetail = ['next-turn', 'next-mission', 'game-over'];
        if (eventWithDetail.includes(eventType) && (!normalizedPayload.detail || typeof normalizedPayload.detail !== 'object')) {
            return null;
        }

        return normalizedPayload;
    }

    _showModal(modalId) {
        Logger.log(2, '_showModal', `modalId=${modalId}`);
        if (!this.modal) {
            const modalElement = document.querySelector(modalId);
            this.modal = new bootstrap.Modal(modalElement);
        }
        this.modal.show();
    }

    _hideModal() {
        Logger.log(2, '_hideModal', ``);
        if (this.modal) {
            this.modal.hide();
            this.modal = null;
        }
    }

    talk(actionId, replyId) {
        Logger.log(1, 'talk', `actionId=${actionId}, replyId=${replyId}`);
        const target = `#actionFeedback`;
        $(target).text(`Talk: actionId=${actionId}, replyId=${replyId}`);
        this._showModal('#gameModal');
        // Store the current action in the context and reset dialogLog
        this.updateContext({ actionId: actionId, dialogLog: '' });
        this._dialog(replyId);
    }

    reply(replyId) {
        Logger.log(1, 'reply', `replyId=${replyId}`);
        const target = `#actionFeedback`;
        $(target).text(`Reply: replyId=${replyId}`);
        this._dialog(replyId);
    }

    _dialog(replyId) {
        Logger.log(2, '_dialog', `replyId=${replyId}`);
        const target = `#currentAction`;
        if (!DOMUtils.exists(target))
            return;
        AjaxUtils.request({
            url: 'game/ajax-dialog',
            method: 'GET',
            data: {
                ...this.context,
                replyId: replyId
            },
            successCallback: (response) => {
                if (!response.error) {
                    $(target).html(response.content);
                    if (response.dialogLog !== undefined) {
                        this.updateContext({ dialogLog: response.dialogLog });
                    }
                    Logger.log(2, '_dialog', `response.audio=${response.audio}`);

                    if (response.audio) {
                        this.__playRecordedVoice();
                    } else {
                        this.__speak2TextFallback(response.text);
                    }
                }
            }
        });
    }

    __playRecordedVoice() {
        Logger.log(3, '__playRecordedVoice', ``);

        const characterLines = document.getElementById('npcLines');

        if (!characterLines) {
            Logger.log(10, '__playRecordedVoice', `No audio object found`);
            return;
        }

        // Unmute the audio before playing
        characterLines.muted = false;
        characterLines.volume = 1.0; // Ensure volume is set to maximum

        characterLines.play().catch((error) => {
            console.warn("Autoplay blocked:", error);
        });
    }

    __speak2TextFallback(textToRead) {
        Logger.log(3, '__speak2TextFallback', `textToRead=${textToRead}`);

        if (!textToRead)
            return;

        // 1. Check browser compatibility
        if ('speechSynthesis' in window) {
            // 2. Create a new instance of SpeechSynthesisUtterance
            const utterance = new SpeechSynthesisUtterance(textToRead);
            utterance.lang = 'fr-FR';
            utterance.rate = 1.1;   // Playback speed (1 is normal speed)
            utterance.pitch = 0.8;  // Pitch/tone (1 is normal pitch)

            speechSynthesis.addEventListener("voiceschanged", () => {
                const voices = speechSynthesis.getVoices();
                for (const voice of voices) {
                    if (voice.lang === 'fr-FR')
                        console.log(`Voice=${voice.name}`);
                    if (voice.name === 'Microsoft Paul - French (France)')
                        utterance.voice = voice;
                }
                // 3. Read the text
                window.speechSynthesis.speak(utterance);
            });
        } else {
            console.error("API Web Speech not supported!");
        }
    }

    makeAction(actionId) {
        Logger.log(1, 'makeAction', `actionId=${actionId}`);
        const target = `#actionFeedback`;
        $(target).text(`Action: actionId=${actionId}`);
    }

    moveToNextPlayer(questProgressId, nextMissionId) {
        Logger.log(1, 'moveToNextPlayer', `questProgressId=${questProgressId}, nextMissionId=${nextMissionId}`);
        // the action card is hidden, and we stop there.
        $(`#actionList`).addClass('d-none');
        AjaxUtils.request({
            url: 'game/ajax-next-turn',
            method: 'POST',
            data: {
                ...this.context,
                questProgressId: questProgressId,
                nextMissionId: nextMissionId
            },
            successCallback: (response) => {
                Logger.log(10, 'moveToNextPlayer', `game/ajax-next-turn callback=${JSON.stringify(response)}`);
                if (!response.error) {
                    this.updateContext({
                        questProgressId: questProgressId,
                        missionId: nextMissionId
                    });

                    // The server tells us the quest is already over (the ending
                    // action was processed by a previous call): reloading game/view
                    // would fail with a 403 because the players are no longer
                    // engaged. Go to the summary instead.
                    if (response.over) {
                        window.location.href = AjaxUtils.buildUrl('quest/summarize') + '&uuid=' + encodeURIComponent(this.context.questUuid);
                        return;
                    }

                    if (!this._handleResponseEvent(response)) {
                        window.location.reload();
                    }
                }
            }
        });
    }

    evaluateAction(actionId) {
        Logger.log(1, 'evaluateAction', `actionId=${actionId ?? 'null'}`);

        // Store the current action in the context
        if (actionId)
            this.updateContext({ actionId: actionId });

        const target = `#currentAction`;
        if (!DOMUtils.exists(target))
            return;

        this.__hideActionList();

        AjaxUtils.request({
            url: 'game/ajax-get-outcomes',
            method: 'GET',
            data: this.context,
            successCallback: (response) => {
                //Logger.log(10, 'evaluateAction', `game/ajax-get-outcomes callback=${JSON.stringify(response)}`);
                if (!response.error) {
                    this._showModal('#gameModal');
                    $(target).html(response.content);
                    // reset dialogLog for subsequent actions
                    this.updateContext({ dialogLog: '' });
                    // update action list
                    this._updateActions(this.context.playerId, this.context.currentPlayerId, response.questProgressId);
                    if (response.hasItemOutcome) {
                        if (typeof equipmentHandler !== 'undefined' && equipmentHandler && typeof equipmentHandler.refreshEquipment === 'function') {
                            equipmentHandler.refreshEquipment(this.context.playerId);
                        }
                    }
                }
                this._updatePlayer(this.context.playerId);
                if (typeof notificationClient !== 'undefined') {
                    notificationClient.updateChatMessages();
                }
            }
        });
    }
}
