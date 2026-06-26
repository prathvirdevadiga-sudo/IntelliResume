// ===== THEME TOGGLE - Works on ALL pages =====
(function(){
  // Safe storage helpers (fallback to cookie if localStorage blocked)
  function saveTheme(theme){
    try { localStorage.setItem('ir_theme', theme); } catch(e) {}
    document.cookie = 'ir_theme=' + theme + '; path=/; max-age=31536000';
  }
  function loadTheme(){
    try {
      const ls = localStorage.getItem('ir_theme');
      if(ls) return ls;
    } catch(e) {}
    const m = document.cookie.match(/ir_theme=([^;]+)/);
    return m ? m[1] : 'dark';
  }

  const saved = loadTheme();
  document.documentElement.setAttribute('data-theme', saved);

  document.addEventListener('DOMContentLoaded', function(){
    const btn = document.createElement('button');
    btn.className = 'theme-toggle';
    btn.id = 'themeToggle';
    btn.title = 'Toggle Theme';
    btn.innerHTML = saved === 'dark' ? '☀️' : '🌙';
    btn.setAttribute('aria-label', 'Toggle dark/light theme');

    const tip = document.createElement('div');
    tip.className = 'theme-tooltip';
    tip.id = 'themeTip';
    tip.textContent = saved === 'dark' ? 'Switch to Light' : 'Switch to Dark';

    document.body.appendChild(btn);
    document.body.appendChild(tip);

    btn.addEventListener('click', function(){
      const current = document.documentElement.getAttribute('data-theme');
      const next = current === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', next);
      saveTheme(next);
      btn.innerHTML = next === 'dark' ? '☀️' : '🌙';
      tip.textContent = next === 'dark' ? 'Switch to Light' : 'Switch to Dark';
      btn.style.transform = 'scale(1.2) rotate(20deg)';
      setTimeout(() => btn.style.transform = '', 300);
      window.dispatchEvent(new Event('themeChanged'));
    });

    btn.addEventListener('mouseenter', () => tip.style.opacity = '1');
    btn.addEventListener('mouseleave', () => tip.style.opacity = '0');
  });
})();
