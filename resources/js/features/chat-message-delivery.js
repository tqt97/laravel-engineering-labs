export function mountChatMessageDeliveryLab(root) {
    if (!root || root.dataset.featureExtension !== 'chat-message-delivery') return;
    root.dataset.domainLabReady = 'true';
}
