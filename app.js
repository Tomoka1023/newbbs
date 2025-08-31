document.addEventListener('click', async (e)=>{
    if (!e.target.classList.contains('like-btn')) return;
    const btn = e.target;
    const postId = btn.dataset.postId;
    const res = await fetch('/newbbs/like.php', {
      method:'POST',
      headers:{ 'Content-Type':'application/x-www-form-urlencoded' },
      body: new URLSearchParams({ post_id: postId, csrf: window.CSRF })
    });
    if (!res.ok) return;
    const data = await res.json();
    if (data.ok) {
      btn.querySelector('span').textContent = data.likes;
    } else if (data.msg) {
      alert(data.msg);
    }
  });

  // いいね：二重送信ガード＋アニメ
document.addEventListener('click', async (e) => {
    const btn = e.target.closest('.like-btn');
    if (!btn) return;
  
    // 既に押してるなら軽く「shake」だけ出す
    if (btn.classList.contains('liked')) {
      btn.classList.remove('shake'); // 連続付与できるよう一旦消し
      // reflowでアニメをリセット
      void btn.offsetWidth;
      btn.classList.add('shake');
      return;
    }
  
    // 連打ガード
    if (btn.dataset.busy === '1') return;
    btn.dataset.busy = '1';
    btn.classList.add('is-busy');
    btn.setAttribute('disabled', 'disabled');
  
    try {
      const postId = btn.dataset.postId;
      const res = await fetch('/newbbs/like.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({ post_id: postId, csrf: window.CSRF })
      });
  
      const data = await res.json().catch(() => ({}));
  
      // サーバが「既に押してる」と返した場合もUIは liked 状態へ
      if (data.ok || data.already) {
        const span = btn.querySelector('span');
        if (span && typeof data.likes === 'number') span.textContent = data.likes;
        btn.classList.add('liked', 'pop');
        btn.setAttribute('aria-pressed', 'true');
  
        // popアニメ終了でクラスだけ戻す（likedは維持）
        btn.addEventListener('animationend', () => btn.classList.remove('pop'), { once: true });
      } else {
        // 失敗時は軽くshake
        btn.classList.remove('shake'); void btn.offsetWidth; btn.classList.add('shake');
        if (data && data.msg) alert(data.msg);
      }
    } catch (err) {
      btn.classList.remove('shake'); void btn.offsetWidth; btn.classList.add('shake');
      console.error(err);
    } finally {
      // 既に liked になったらボタンは半無効のままでもOKだが、見た目は押せない感じに
      btn.classList.remove('is-busy');
      btn.removeAttribute('disabled');
      btn.dataset.busy = '0';
    }
  });
  
  // 画像タップで拡大（モーダル）
(function () {
    const selector = '.post-img, .post-thumb img';
    document.addEventListener('click', (e) => {
      const img = e.target.closest(selector);
      if (!img) return;
  
      const overlay = document.createElement('div');
      overlay.className = 'zoom-overlay';
      overlay.innerHTML = `<img src="${img.src}" alt="${img.alt || ''}">`;
      overlay.tabIndex = -1;
      document.body.appendChild(overlay);
      overlay.focus();
  
      const close = () => overlay.remove();
      overlay.addEventListener('click', close);
      document.addEventListener('keydown', function onKey(ev){
        if (ev.key === 'Escape') { close(); document.removeEventListener('keydown', onKey); }
      });
    });
  })();
  