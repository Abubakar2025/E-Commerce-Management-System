// Small UI helpers used across the site.

document.addEventListener('click', function(e){
    // Close mobile nav when a link inside it is clicked
    const link = e.target.closest('.main-nav a');
    if (link) {
        const nav = document.querySelector('.main-nav');
        if (nav && nav.classList.contains('open')) nav.classList.remove('open');
    }
});

// Lightweight toast
window.toast = function(msg, type){
    type = type || 'info';
    const el = document.createElement('div');
    el.textContent = msg;
    el.style.cssText = `
        position:fixed; bottom:24px; left:50%; transform:translateX(-50%) translateY(20px);
        background:#111; color:#fff; padding:12px 20px; border-radius:999px;
        border:1px solid ${type==='error'?'#ff6b6b':'#caa85a'};
        font-family:Poppins,sans-serif; font-size:.9rem; z-index:9999;
        box-shadow:0 12px 40px rgba(0,0,0,.5); opacity:0; transition:all .25s ease;
    `;
    document.body.appendChild(el);
    requestAnimationFrame(()=>{
        el.style.opacity = '1';
        el.style.transform = 'translateX(-50%) translateY(0)';
    });
    setTimeout(()=>{
        el.style.opacity = '0';
        el.style.transform = 'translateX(-50%) translateY(20px)';
        setTimeout(()=>el.remove(), 300);
    }, 2200);
};
