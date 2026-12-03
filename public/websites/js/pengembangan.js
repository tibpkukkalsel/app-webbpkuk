/* =========================================================
   HALAMAN SEDANG DALAM PENGEMBANGAN - PROGRESS BAR ANIMATION
   ========================================================= */

(function () {
    'use strict';

    var container = document.getElementById('ucProgressSegments');
    var percentText = document.getElementById('ucPercentText');
    if (!container) return;

    var totalBars = 28;
    var activeBars = 24; // ~85%
    var startX = 335;
    var barY = 305;
    var barWidth = 3.2;
    var barGap = 5.45;

    for (var i = 0; i < totalBars; i++) {
        var rect = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
        rect.setAttribute('x', (startX + i * barGap).toFixed(2));
        rect.setAttribute('y', barY);
        rect.setAttribute('width', barWidth);
        rect.setAttribute('height', '6');
        rect.setAttribute('rx', '0.8');
        rect.setAttribute('fill', i < activeBars ? '#ffffff' : 'rgba(255,255,255,0.28)');
        rect.setAttribute('data-index', i);
        container.appendChild(rect);
    }

    var currentPercent = 82;
    var step = 1;

    setInterval(function () {
        currentPercent += step;
        if (currentPercent >= 92) step = -1;
        if (currentPercent <= 78) step = 1;

        var litCount = Math.round((currentPercent / 100) * totalBars);
        var rects = container.querySelectorAll('rect');
        for (var j = 0; j < rects.length; j++) {
            rects[j].setAttribute('fill', j < litCount ? '#ffffff' : 'rgba(255,255,255,0.28)');
        }
        if (percentText) {
            percentText.textContent = currentPercent + '%';
        }
    }, 380);
})();
