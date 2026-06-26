<?php
if (!function_exists('ao_radio_get')) {
    function ao_radio_get($key, $default = '') {
        $value = $_GET[$key] ?? $default;
        if (is_array($value)) { $value = $default; }
        return trim((string)$value);
    }
}
$radioAppName = ao_radio_get('app_name', 'Radyo Adı');
$radioSlogan = ao_radio_get('slogan', 'En iyi müzik, en iyi radyo');
$radioPhone = ao_radio_get('phone', '+90 555 000 00 00');
$radioColor = ao_radio_get('primary_color', '#2563eb');
if (!preg_match('/^#[0-9a-fA-F]{6}$/', $radioColor)) { $radioColor = '#2563eb'; }
$radioStreamUrl = ao_radio_get('stream_url', 'https://stream.radio.com/live');
$radioStreamType = strtolower(ao_radio_get('stream_type', 'mp3'));
$radioBitrate = ao_radio_get('bitrate', '128');
$radioFacebook = ao_radio_get('facebook', 'https://facebook.com/radyo');
$radioInstagram = ao_radio_get('instagram', 'https://instagram.com/radyo');
$radioTwitter = ao_radio_get('twitter', 'https://x.com/radyo');
$radioYoutube = ao_radio_get('youtube', 'https://youtube.com/radyo');
$radioWhatsapp = ao_radio_get('whatsapp', $radioPhone);
$radioEmail = ao_radio_get('email', 'info@radyo.com');
$radioAddress = ao_radio_get('address', 'İstanbul, Türkiye');
$radioAbout = ao_radio_get('about', 'En iyi müzik, en iyi programlar ile yanınızdayız.');
$radioPwaName = ao_radio_get('pwa_name', 'Radyo');
?>
<section class="ao-public-page builder-public-page ao-radio-builder-page">
    <div class="ao-public-shell builder-shell">
        <div class="builder-head ao-builder-hero-card">
            <span class="builder-badge">🎵 Radyo Uygulaması</span>
            <h1>Radyo Uygulaması Oluştur</h1>
            <p>Canlı radyo dinleme, program rehberi, podcast, WhatsApp ve sosyal medya bağlantılarıyla profesyonel mobil radyo uygulamanızı tasarlayın.</p>
            <div class="builder-actions">
                <a class="site-btn" href="#radio-settings">Ayarları Düzenle</a>
                <a class="site-btn secondary" href="<?= url('mobilebuilder/preview-public?template=radio') ?>">Canlı Önizle</a>
                <a class="site-btn ghost" href="<?= url('urunler?group=mobilebuilder') ?>">Paketleri Gör</a>
            </div>
        </div>

        <div class="radio-app-builder ao-radio-workspace">
            <div class="radio-phone-frame ao-device-stage">
                <div class="ao-device-label">
                    <span>📱</span>
                    <div>
                        <b>Canlı telefon önizlemesi</b>
                        <small>Uygulama ekranı, player ve alt menü</small>
                    </div>
                </div>

                <div class="radio-phone-mock ao-phone-mock">
                    <div class="radio-status-bar">
                        <span>9:41</span>
                        <span>📶 5G 🔋</span>
                    </div>
                    <div class="radio-main-screen" id="radioAppPreview">
                        <div class="radio-header">
                            <div class="radio-logo-small" id="headerLogoPreview">📻</div>
                            <div>
                                <h4 id="headerAppName"><?= e($radioAppName) ?></h4>
                                <small>Canlı yayın</small>
                            </div>
                            <a href="#" class="radio-round-action" id="whatsappHeaderBtn">💬</a>
                        </div>

                        <div class="radio-now-playing">
                            <div class="radio-station-art" id="stationArt">📻</div>
                            <div class="radio-station-info">
                                <span class="radio-live-badge">● CANLI</span>
                                <h3 id="stationName"><?= e($radioAppName) ?></h3>
                                <p id="currentShow">Şu an: Program Adı</p>
                            </div>
                        </div>

                        <div class="radio-player">
                            <button type="button" class="radio-play-btn" id="playBtn" aria-label="Yayını oynat">▶</button>
                            <div class="radio-volume">
                                <span>🔈</span>
                                <input type="range" min="0" max="100" value="75" class="radio-volume-slider" aria-label="Ses seviyesi">
                                <span>🔊</span>
                            </div>
                            <audio id="radioPreviewAudio" class="radio-audio" preload="none" crossorigin="anonymous"></audio>
                            <div class="radio-player-status" id="radioPlayerStatus">Stream URL girildiğinde play ile canlı test edebilirsiniz.</div>
                        </div>

                        <div class="radio-social-links" id="socialLinksPreview">
                            <a href="#" class="radio-social-btn">f</a>
                            <a href="#" class="radio-social-btn">📷</a>
                            <a href="#" class="radio-social-btn">𝕏</a>
                            <a href="#" class="radio-social-btn">▶</a>
                            <a href="#" class="radio-social-btn">💬</a>
                        </div>

                        <div class="radio-bottom-nav">
                            <button type="button" class="radio-nav-btn active">🏠<span>Ana Sayfa</span></button>
                            <button type="button" class="radio-nav-btn">📅<span>Program</span></button>
                            <button type="button" class="radio-nav-btn">🎙<span>Podcast</span></button>
                            <button type="button" class="radio-nav-btn">📞<span>İletişim</span></button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="radio-config-panel ao-builder-config" id="radio-settings">
                <form class="demo-form ao-builder-form" id="radioDemoForm" method="get" action="<?= url('mobilebuilder/preview-public') ?>">
                    <div class="ao-form-title">
                        <span>⚙️</span>
                        <div>
                            <small>Radyo App Builder</small>
                            <h2>Radyo Ayarları</h2>
                        </div>
                    </div>

                    <div class="radio-form-section ao-form-section">
                        <h4>📱 Temel Bilgiler</h4>
                        <div class="ao-form-grid two">
                            <label>Uygulama Adı
                                <input type="text" id="appName" name="app_name" placeholder="Radyo Adı" value="<?= e($radioAppName) ?>">
                            </label>
                            <label>Slogan
                                <input type="text" id="appSlogan" name="slogan" placeholder="En iyi müzik, en iyi radyo" value="<?= e($radioSlogan) ?>">
                            </label>
                            <label>Telefon Numarası
                                <input type="tel" id="phoneNumber" name="phone" placeholder="+90 555 000 00 00" value="<?= e($radioPhone) ?>">
                            </label>
                            <label>Ana Renk
                                <input type="color" id="primaryColor" name="primary_color" value="<?= e($radioColor) ?>">
                            </label>
                        </div>
                    </div>

                    <div class="radio-form-section ao-form-section">
                        <h4>🎵 Radyo Stream</h4>
                        <div class="ao-form-grid three">
                            <label>Stream URL
                                <input type="url" id="streamUrl" name="stream_url" placeholder="https://stream.radio.com/live" value="<?= e($radioStreamUrl) ?>">
                            </label>
                            <label>Stream Tipi
                                <select id="streamType" name="stream_type">
                                    <?php foreach(['mp3'=>'MP3','aac'=>'AAC','ogg'=>'OGG','icecast'=>'Icecast','shoutcast'=>'Shoutcast'] as $value=>$label): ?>
                                    <option value="<?= e($value) ?>" <?= $radioStreamType === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                            <label>Bitrate
                                <select id="bitrate" name="bitrate">
                                    <?php foreach(['64','128','192','256','320'] as $value): ?>
                                    <option value="<?= e($value) ?>" <?= $radioBitrate === $value ? 'selected' : '' ?>><?= e($value) ?> kbps</option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                        </div>
                    </div>

                    <div class="radio-form-section ao-form-section">
                        <h4>👥 Sosyal Medya</h4>
                        <div class="radio-social-inputs">
                            <label class="radio-social-row"><span>f</span><input type="url" name="facebook" placeholder="Facebook URL" value="<?= e($radioFacebook) ?>"></label>
                            <label class="radio-social-row"><span>📷</span><input type="url" name="instagram" placeholder="Instagram URL" value="<?= e($radioInstagram) ?>"></label>
                            <label class="radio-social-row"><span>𝕏</span><input type="url" name="twitter" placeholder="Twitter/X URL" value="<?= e($radioTwitter) ?>"></label>
                            <label class="radio-social-row"><span>▶</span><input type="url" name="youtube" placeholder="YouTube URL" value="<?= e($radioYoutube) ?>"></label>
                            <label class="radio-social-row"><span>💬</span><input type="tel" name="whatsapp" placeholder="WhatsApp numarası" value="<?= e($radioWhatsapp) ?>"></label>
                            <label class="radio-social-row"><span>📧</span><input type="email" name="email" placeholder="E-posta" value="<?= e($radioEmail) ?>"></label>
                        </div>
                    </div>

                    <div class="radio-form-section ao-form-section">
                        <h4>ℹ️ İletişim ve PWA</h4>
                        <div class="ao-form-grid two">
                            <label>Adres
                                <textarea id="address" name="address" rows="2" placeholder="Radyo adresi..."><?= e($radioAddress) ?></textarea>
                            </label>
                            <label>Hakkında
                                <textarea id="about" name="about" rows="2" placeholder="Radyo hakkında..."><?= e($radioAbout) ?></textarea>
                            </label>
                            <label>PWA Görünen Adı
                                <input type="text" id="pwaName" name="pwa_name" value="<?= e($radioPwaName) ?>">
                            </label>
                            <div class="ao-check-list">
                                <label><input type="checkbox" name="pwa_installable" checked> Uygulama yüklenebilir olsun</label>
                                <label><input type="checkbox" name="pwa_notification" checked> Bildirimlere izin ver</label>
                                <label><input type="checkbox" id="enableSplash" name="enable_splash" checked> Splash ekranı aktif</label>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="template" value="radio">
                    <input type="hidden" name="demo_mode" value="radio_config">

                    <div class="builder-actions full">
                        <button type="submit" class="site-btn">🎵 Radyo Uygulamasını Önizle</button>
                        <a class="site-btn secondary" href="<?= url('mobilebuilder/build') ?>">APK/AAB Oluştur</a>
                    </div>
                </form>

                <div class="radio-features-box ao-builder-feature-box">
                    <h4>🎁 Radyo Uygulaması Özellikleri</h4>
                    <div class="ao-feature-chip-grid">
                        <span>Canlı radyo dinleme</span>
                        <span>ICEcast/Shoutcast</span>
                        <span>Program rehberi</span>
                        <span>Podcast desteği</span>
                        <span>WhatsApp butonu</span>
                        <span>Sosyal medya</span>
                        <span>PWA desteği</span>
                        <span>Android APK çıktısı</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const playBtn = document.getElementById('playBtn');
    const appNameInput = document.getElementById('appName');
    const primaryColorInput = document.getElementById('primaryColor');
    const streamInput = document.getElementById('streamUrl');
    const volumeInput = document.querySelector('.radio-volume-slider');
    const audio = document.getElementById('radioPreviewAudio');
    const playerStatus = document.getElementById('radioPlayerStatus');

    function setStatus(message, type) {
        if (!playerStatus) return;
        playerStatus.textContent = message;
        playerStatus.classList.remove('is-playing', 'is-error', 'is-warn');
        if (type) playerStatus.classList.add('is-' + type);
    }

    function updatePreview() {
        const appName = appNameInput?.value || 'Radyo Adı';
        const color = primaryColorInput?.value || '#2563eb';
        ['headerAppName', 'stationName'].forEach(function(id) {
            const el = document.getElementById(id);
            if (el) el.textContent = appName;
        });
        document.documentElement.style.setProperty('--radio-accent', color);
    }

    function normaliseStreamUrl(value) {
        const raw = (value || '').trim();
        if (!raw) return '';
        if (/^https?:\/\//i.test(raw)) return raw;
        return 'https://' + raw;
    }

    function resetAudioForNewUrl() {
        if (!audio) return;
        if (!audio.paused) audio.pause();
        audio.removeAttribute('src');
        audio.load();
        if (playBtn) playBtn.textContent = '▶';
        setStatus('Stream URL değişti. Play tuşuyla canlı yayını test edin.', 'warn');
    }

    appNameInput?.addEventListener('input', updatePreview);
    primaryColorInput?.addEventListener('input', updatePreview);
    streamInput?.addEventListener('input', resetAudioForNewUrl);
    volumeInput?.addEventListener('input', function() {
        if (audio) audio.volume = Math.max(0, Math.min(1, (Number(this.value) || 0) / 100));
    });
    updatePreview();
    if (audio && volumeInput) audio.volume = Math.max(0, Math.min(1, (Number(volumeInput.value) || 75) / 100));

    playBtn?.addEventListener('click', async function() {
        if (!audio || !streamInput) return;
        const streamUrl = normaliseStreamUrl(streamInput.value);
        if (!streamUrl) {
            setStatus('Önce geçerli bir Stream URL girin.', 'error');
            return;
        }
        if (location.protocol === 'https:' && /^http:\/\//i.test(streamUrl)) {
            setStatus('Bu yayın HTTP. HTTPS sitede tarayıcı güvenlik nedeniyle engelleyebilir.', 'warn');
        }
        try {
            if (audio.paused) {
                if (audio.src !== streamUrl) {
                    audio.src = streamUrl;
                    audio.load();
                }
                this.classList.add('is-loading');
                setStatus('Yayın başlatılıyor...', 'warn');
                await audio.play();
                this.textContent = '⏸';
                setStatus('Canlı yayın çalıyor.', 'playing');
            } else {
                audio.pause();
                this.textContent = '▶';
                setStatus('Yayın duraklatıldı.', 'warn');
            }
        } catch (error) {
            this.textContent = '▶';
            setStatus('Yayın başlatılamadı. URL, CORS, HTTP/HTTPS veya stream tipi kontrol edilmeli.', 'error');
        } finally {
            this.classList.remove('is-loading');
        }
    });

    audio?.addEventListener('error', function() {
        if (playBtn) playBtn.textContent = '▶';
        setStatus('Yayın okunamadı. Stream URL canlı, herkese açık ve tarayıcıda oynatılabilir olmalı.', 'error');
    });
    audio?.addEventListener('ended', function() {
        if (playBtn) playBtn.textContent = '▶';
        setStatus('Yayın sona erdi veya bağlantı kapandı.', 'warn');
    });
});
</script>
