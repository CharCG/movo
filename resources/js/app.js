import './bootstrap';

import Alpine from 'alpinejs';
import { toPng } from 'html-to-image';

window.Alpine = Alpine;

window.downloadTicketPng = async function (element, filename) {
    if (!element) return;

    const triggerDownload = (dataUrl) => {
        const link = document.createElement('a');
        link.download = filename;
        link.href = dataUrl;
        document.body.appendChild(link);
        link.click();
        link.remove();
    };

    const baseFilter = (node) => !node?.dataset?.noCapture;

    try {
        const dataUrl = await toPng(element, {
            pixelRatio: 2,
            backgroundColor: '#ffffff',
            cacheBust: true,
            filter: baseFilter,
        });
        triggerDownload(dataUrl);
    } catch {
        const dataUrl = await toPng(element, {
            pixelRatio: 2,
            backgroundColor: '#ffffff',
            filter: (node) => baseFilter(node) && node.tagName !== 'IMG',
        });
        triggerDownload(dataUrl);
    }
};

Alpine.start();
