<style>
/* ══════════════════════════════════════════
   SHARED ANIMATIONS
══════════════════════════════════════════ */
@keyframes slideInLeft { from { opacity: 0; transform: translateX(-20px); } to { opacity: 1; transform: translateX(0); } }
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
@keyframes slideDown { from { opacity: 0; transform: translateY(-12px); } to { opacity: 1; transform: translateY(0); } }
@keyframes pulseGlow {
    0%, 100% { box-shadow: 0 0 0 0 rgba(255,255,255,0.4); }
    50% { box-shadow: 0 0 0 6px rgba(255,255,255,0); }
}
@keyframes navSlide { from { opacity: 0; transform: translateX(-14px); } to { opacity: 1; transform: translateX(0); } }
@keyframes bounceIn { 0% { transform: scale(0.8); opacity: 0; } 60% { transform: scale(1.05); } 100% { transform: scale(1); opacity: 1; } }
@keyframes shimmerMove { 0% { transform: translateX(-100%); } 100% { transform: translateX(200%); } }

/* ══════════════════════════════════════════
   RESET
══════════════════════════════════════════ */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html, body {
    height: 100%; font-family: 'Inter', sans-serif; font-size: 14px;
    -webkit-font-smoothing: antialiased; background: #f8fafc; color: #334155;
}
a { text-decoration: none; color: inherit; }
button { cursor: pointer; font-family: inherit; }

/* ══════════════════════════════════════════
   LAYOUT (Navy Blue SMP Theme)
══════════════════════════════════════════ */
.shell { display: flex; height: 100vh; overflow: hidden; }

.sidebar {
    width: 270px; flex-shrink: 0; display: flex; flex-direction: column;
    position: relative; overflow: hidden;
    background: linear-gradient(180deg, #1e3a8a 0%, #172554 100%); /* Navy Blue SMP */
    box-shadow: 4px 0 15px rgba(0,0,0,0.05);
}

/* Glass / Deco overlay */
.sidebar::before {
    content: ''; position: absolute; inset: 0;
    background: url('data:image/svg+xml;utf8,<svg width="20" height="20" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="1.5" fill="rgba(255,255,255,0.03)"/></svg>') repeat;
    z-index: 0;
}
.sidebar > * { position: relative; z-index: 1; }

.sb-deco-1 { position: absolute; top: -50px; right: -50px; width: 160px; height: 160px; border-radius: 50%; background: rgba(59,130,246,0.15); z-index: 0; animation: bounceIn 1s ease 0.3s both; }
.sb-deco-2 { position: absolute; bottom: 100px; left: -50px; width: 140px; height: 140px; border-radius: 50%; background: rgba(250,204,21,0.08); z-index: 0; }

/* ─── Brand ─── */
.brand {
    height: 86px; display: flex; align-items: center; gap: 12px; padding: 0 20px;
    border-bottom: 1px solid rgba(255,255,255,0.1); flex-shrink: 0; animation: slideDown 0.5s ease both;
}
.brand-mark {
    width: 54px; height: 54px; background: transparent;
    border-radius: 0; display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; transition: transform 0.3s ease;
    animation: bounceIn 0.7s ease 0.2s both;
}
.brand-mark:hover { transform: scale(1.08); }
/* Logo transparent: remove white bg, blend with sidebar */
.brand-mark img {
    width: 54px; height: 54px; object-fit: contain;
    mix-blend-mode: luminosity;
    filter: brightness(1.8) contrast(0.9) saturate(0.8) drop-shadow(0 2px 6px rgba(0,0,0,0.3));
    opacity: 0.92;
    transition: filter 0.3s, opacity 0.3s;
}
.brand-mark:hover img {
    filter: brightness(2) contrast(0.9) saturate(1) drop-shadow(0 2px 8px rgba(251,191,36,0.4));
    opacity: 1;
}
.brand-mark svg { color: #fff; }

.brand-name { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 12.5px; color: #fff; letter-spacing: 0.3px; line-height: 1.25; }
.brand-name sub { display: block; font-size: 10px; font-weight: 500; color: rgba(255,255,255,0.55); letter-spacing: 1px; text-transform: uppercase; line-height: 1.4; margin-top: 2px; }

/* ─── Bottom Logout ─── */
.sb-bottom {
    flex-shrink: 0; padding: 16px;
    border-top: 1px solid rgba(255,255,255,0.08);
    position: relative; z-index: 1;
}
.sb-logout {
    display: flex; align-items: center; gap: 10px; width: 100%;
    padding: 11px 14px; border-radius: 10px;
    background: rgba(239,68,68,0.08); border: 1px solid rgba(239,68,68,0.15);
    color: #fca5a5; font-size: 13px; font-weight: 600;
    font-family: 'Inter', sans-serif; cursor: pointer;
    transition: all 0.25s; text-align: left;
}
.sb-logout:hover {
    background: rgba(239,68,68,0.18);
    border-color: rgba(239,68,68,0.35);
    color: #fff;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(239,68,68,0.2);
}
.sb-logout svg { flex-shrink: 0; }

/* ─── Sidebar body ─── */
.sb-body { flex: 1; overflow-y: auto; padding: 24px 16px; scrollbar-width: none; }
.sb-body::-webkit-scrollbar { display: none; }

/* ─── User block ─── */
.sb-user {
    display: flex; align-items: center; gap: 12px; padding: 14px;
    background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1);
    border-radius: 12px; margin-bottom: 24px; backdrop-filter: blur(6px);
    animation: slideInLeft 0.5s ease 0.1s both; transition: background 0.3s;
}
.sb-user:hover { background: rgba(255,255,255,0.1); }
.sb-avatar {
    width: 40px; height: 40px; border-radius: 10px; background: linear-gradient(135deg, #fbbf24, #f59e0b);
    display: flex; align-items: center; justify-content: center; font-size: 16px; font-weight: 800; color: #fff; flex-shrink: 0;
    box-shadow: 0 3px 10px rgba(245,158,11,0.3); animation: pulseGlow 3s ease infinite;
}
.sb-user-name { font-size: 14px; font-weight: 700; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.sb-user-role { font-size: 12px; font-weight: 500; color: #93c5fd; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

/* ─── Nav group ─── */
.nav-group { margin-bottom: 20px; }
.nav-group-label {
    font-size: 11px; font-weight: 700; color: rgba(255,255,255,0.4); text-transform: uppercase;
    letter-spacing: 1.2px; padding: 0 12px; margin-bottom: 8px; display: flex; align-items: center; gap: 8px;
}
.nav-group-label::after { content: ''; flex: 1; height: 1px; background: rgba(255,255,255,0.1); }

/* ─── Nav item ─── */
.nav-link {
    display: flex; align-items: center; gap: 12px; padding: 10px 12px; border-radius: 10px;
    font-size: 14px; font-weight: 500; color: rgba(255,255,255,0.7); transition: all 0.25s ease;
    margin-bottom: 4px; position: relative; overflow: hidden;
}
.nav-link::before {
    content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.08), transparent);
    transform: translateX(-100%); transition: none;
}
.nav-link:hover::before { animation: shimmerMove 0.6s ease; }
.nav-link:hover { background: rgba(255,255,255,0.08); color: #fff; transform: translateX(5px); }

.nav-link.active {
    background: rgba(255,255,255,0.12); color: #fff; font-weight: 600;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1); border-left: 3px solid #fbbf24;
}

.nav-icon {
    width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; background: rgba(255,255,255,0.06); color: rgba(255,255,255,0.6); transition: transform 0.3s ease, color 0.3s;
}
.nav-link:hover .nav-icon { transform: scale(1.15) rotate(-5deg); color: #fff; background: rgba(255,255,255,0.15); }
.nav-link.active .nav-icon { background: #fbbf24; color: #fff; box-shadow: 0 2px 8px rgba(245,158,11,0.4); transform: scale(1.05); }

.nav-badge { margin-left: auto; font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 20px; background: #ef4444; color: #fff; animation: pulseGlow 2s ease infinite; }

/* Stagger nav items */
.nav-link:nth-child(1) { animation: navSlide 0.4s ease 0.1s both; }
.nav-link:nth-child(2) { animation: navSlide 0.4s ease 0.15s both; }
.nav-link:nth-child(3) { animation: navSlide 0.4s ease 0.2s both; }
.nav-link:nth-child(4) { animation: navSlide 0.4s ease 0.25s both; }
.nav-link:nth-child(5) { animation: navSlide 0.4s ease 0.3s both; }
.nav-link:nth-child(6) { animation: navSlide 0.4s ease 0.35s both; }

/* ─── Main Area ─── */
.main { flex: 1; display: flex; flex-direction: column; overflow: hidden; background: #f1f5f9; }

.topbar {
    height: 70px; flex-shrink: 0; background: #fff; border-bottom: 1px solid #e2e8f0;
    display: flex; align-items: center; justify-content: space-between; padding: 0 32px;
    animation: slideDown 0.4s ease both; box-shadow: 0 2px 10px rgba(0,0,0,0.02);
}
.topbar-left h2 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 17px; font-weight: 800; color: #0f172a; }
.topbar-left p { font-size: 13px; font-weight: 500; color: #64748b; margin-top: 2px; }

.topbar-right { display: flex; align-items: center; gap: 12px; }
.status-chip {
    display: inline-flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 600; color: #475569;
    padding: 6px 14px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; transition: border-color 0.2s;
}
.status-chip:hover { border-color: #93c5fd; }
.status-chip .dot { width: 8px; height: 8px; border-radius: 50%; background: #10b981; animation: pulseGlow 2s ease infinite; }

.icon-btn {
    position: relative; width: 38px; height: 38px; border: 1px solid #e2e8f0; background: #fff;
    border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #64748b; transition: all 0.2s;
}
.icon-btn:hover { border-color: #3b82f6; color: #2563eb; background: #eff6ff; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(37,99,235,0.1); }
.notif-pip { position: absolute; top: 8px; right: 8px; width: 8px; height: 8px; border-radius: 50%; background: #ef4444; border: 2px solid #fff; animation: pulseGlow 1.5s ease infinite; }

.page-wrap { flex: 1; overflow-y: auto; padding: 32px; animation: fadeIn 0.6s ease both; }
.page-wrap::-webkit-scrollbar { width: 6px; }
.page-wrap::-webkit-scrollbar-track { background: transparent; }
.page-wrap::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 6px; }

.logout-btn {
    background: rgba(239,68,68,0.1); color: #fca5a5; border: 1px solid rgba(239,68,68,0.2);
    padding: 8px; border-radius: 8px; transition: all 0.2s; line-height: 0; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
}
.logout-btn:hover { color: #fff; background: #ef4444; box-shadow: 0 4px 10px rgba(239,68,68,0.3); transform: scale(1.05); }

/* Mobile */
@media(max-width: 768px) {
    .sidebar { display: none; }
    .topbar { padding: 0 20px; }
    .page-wrap { padding: 20px; padding-bottom: 80px; }
    .mobile-nav { display: flex; position: fixed; bottom: 0; left: 0; right: 0; background: #fff; border-top: 1px solid #e2e8f0; padding: 10px; justify-content: space-around; z-index: 50; box-shadow: 0 -4px 10px rgba(0,0,0,0.05); }
    .m-item { display: flex; flex-direction: column; align-items: center; gap: 4px; color: #64748b; font-size: 11px; font-weight: 600; }
    .m-item.active { color: #1e3a8a; }
}
@media(min-width: 769px) { .mobile-nav { display: none; } }
</style>
