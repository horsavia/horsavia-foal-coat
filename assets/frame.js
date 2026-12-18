(function () {
  var pending = false;

  function frames() {
    return document.querySelectorAll('iframe[data-horsavia-foal-coat]');
  }

  function reportViewport() {
    pending = false;
    var bar = document.getElementById('wpadminbar');
    var covered = bar && getComputedStyle(bar).position === 'fixed' ? bar.offsetHeight : 0;
    frames().forEach(function (frame) {
      if (!frame.contentWindow) return;
      var rect = frame.getBoundingClientRect();
      frame.contentWindow.postMessage(
        { type: 'horsavia:coat-viewport', top: Math.max(0, covered - rect.top), bottom: Math.min(rect.height, innerHeight - rect.top) },
        frame.dataset.horsaviaFoalCoat
      );
    });
  }

  function scheduleViewport() {
    if (pending) return;
    pending = true;
    requestAnimationFrame(reportViewport);
  }

  addEventListener('message', function (event) {
    var data = event.data;
    if (!data || typeof data.type !== 'string' || data.type.indexOf('horsavia:coat-') !== 0) return;
    frames().forEach(function (frame) {
      if (frame.contentWindow !== event.source || frame.dataset.horsaviaFoalCoat !== event.origin) return;
      if (data.type === 'horsavia:coat-height') {
        if (typeof data.height === 'number') frame.style.height = data.height + 'px';
        scheduleViewport();
        return;
      }
      dispatchEvent(new CustomEvent(data.type.replace('horsavia:coat-', 'horsavia-foal-coat:'), { detail: { message: data, frame: frame } }));
    });
  });
  addEventListener('scroll', scheduleViewport, { passive: true });
  addEventListener('resize', scheduleViewport);
})();
