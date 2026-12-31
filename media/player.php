<script>
(function () {
  const bukaAsli = window.openModal;
  if (typeof bukaAsli !== 'function') return;

  const wrap = document.createElement('div');
  wrap.id = 'mediaPlayerWrap';
  wrap.style.cssText = 'display:none;margin:12px 0 18px;padding:12px;border-radius:14px;background:#171F35;border:1px solid #343B5C;';

  const label = document.createElement('div');
  label.textContent = 'PREVIEW MULTIMEDIA';
  label.style.cssText = 'font-size:11px;font-weight:700;letter-spacing:1.2px;color:#A78BFA;margin-bottom:8px;';

  const video = document.createElement('video');
  video.controls = true;            // play, pause, seek, volume, fullscreen
  video.playsInline = true;
  video.preload = 'metadata';
  video.style.cssText = 'width:100%;max-height:240px;border-radius:10px;display:block;background:#080B16;outline:none;';

  wrap.appendChild(label);
  wrap.appendChild(video);

  const modalDate = document.getElementById('modalDate');
  if (modalDate) {
    modalDate.after(wrap);
  }

  video.onloadedmetadata = () => {
    if (video.videoWidth === 0) {
      // File audio (MP3): tampilkan bar kontrol ringkas
      video.style.height = '54px';
    } else {
      video.style.height = 'auto';
    }
    wrap.style.display = 'block';
  };

  video.onerror = () => {
    wrap.style.display = 'none';
  };

  window.openModal = function (id) {
    bukaAsli(id);
    wrap.style.display = 'none';   // tetap tersembunyi kalau event tanpa media
    video.src = 'media/tampil.php?event=' + encodeURIComponent(id);
  };

  const tutupAsli = window.closeModal;
  window.closeModal = function () {
    video.pause();
    video.removeAttribute('src');
    video.load();
    wrap.style.display = 'none';
    if (typeof tutupAsli === 'function') tutupAsli();
  };
})();
</script>
