// GestiNotes — Minimal JS (theme toggle + transitions only)

document.addEventListener('DOMContentLoaded', function () {

  // ── Auto-dismiss flash alerts after 4s ──────────
  document.querySelectorAll('.alert').forEach(function (el) {
    setTimeout(function () {
      el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
      el.style.opacity = '0';
      el.style.transform = 'translateY(-8px)';
      setTimeout(function () { el.remove(); }, 500);
    }, 4000);
  });

  // ── Table live search (client-side) ─────────────
  var searchInput = document.getElementById('live-search');
  if (searchInput) {
    searchInput.addEventListener('input', function () {
      var q = this.value.toLowerCase().trim();
      var rows = document.querySelectorAll('tbody tr.searchable');
      var count = 0;
      rows.forEach(function (row) {
        var text = row.textContent.toLowerCase();
        var match = text.includes(q);
        row.style.display = match ? '' : 'none';
        if (match) count++;
      });
      var counter = document.getElementById('search-count');
      if (counter) counter.textContent = count;
    });
  }

  // ── Animate stat numbers on home page ───────────
  document.querySelectorAll('.stat-value[data-target]').forEach(function (el) {
    var target = parseInt(el.getAttribute('data-target'), 10);
    var duration = 800;
    var start = null;
    function step(ts) {
      if (!start) start = ts;
      var progress = Math.min((ts - start) / duration, 1);
      var ease = 1 - Math.pow(1 - progress, 3);
      el.textContent = Math.floor(ease * target);
      if (progress < 1) requestAnimationFrame(step);
      else el.textContent = target;
    }
    requestAnimationFrame(step);
  });

  // ── Average bar animation ────────────────────────
  document.querySelectorAll('.avg-bar-fill[data-width]').forEach(function (el) {
    setTimeout(function () {
      el.style.width = el.getAttribute('data-width') + '%';
    }, 100);
  });

});
