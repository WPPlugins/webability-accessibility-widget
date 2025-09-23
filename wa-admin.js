(function(){
  const btn = document.getElementById('webability-acwg-verify');
  const out = document.getElementById('webability-acwg-status');
  if(!btn) return;
  btn.addEventListener('click', async (e)=>{
    e.preventDefault();
    out.textContent = 'Checking…';
    try {
      const u = new URL(WEBABILITY_ACWG_VERIFY.ajax);
      u.searchParams.set('action','webability_acwg_verify');
      u.searchParams.set('nonce', WEBABILITY_ACWG_VERIFY.nonce);
      const r = await fetch(u.toString(), { credentials:'same-origin' });
      const j = await r.json();
      out.textContent = j.ok ? '✅ Widget detected' : '❌ Not detected';
    } catch(e){
      out.textContent = '❌ Error verifying';
    }
  });
})();
