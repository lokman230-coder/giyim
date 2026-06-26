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
                                <h4 id="headerAppName">Radyo Adı</h4>
                                <small>Canlı yayın</small>
                            </div>
                            <a href="#" class="radio-round-action" id="whatsappHeaderBtn">💬</a>
                        </div>

                        <div class="radio-now-playing">
                            <div class="radio-station-art" id="stationArt">📻</div>
                            <div class="radio-station-info">
                                <span class="radio-live-badge">● CANLI</span>
                                <h3 id="stationName">Radyo Adı</h3>
                                <p id="currentShow">Şu an: Program Adı</p>
                            </div>
                        </div>

                        <div class="radio-player">
                            <button type="button" class="radio-play-btn" id="playBtn">▶</button>
                            <div class="radio-volume">
                                <span>🔈</span>
                                <input type="range" min="0" max="100" value="75" class="radio-volume-slider" aria-label="Ses seviyesi">
                                <span>🔊</span>
                            </div>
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
                                <input type="text" id="appName" name="app_name" placeholder="Radyo Adı" value="Radyo Adı">
                            </label>
                            <label>Slogan
                                <input type="text" id="appSlogan" name="slogan" placeholder="En iyi müzik, en iyi radyo" value="En iyi müzik, en iyi radyo">
                            </label>
                            <label>Telefon Numarası
                                <input type="tel" id="phoneNumber" name="phone" placeholder="+90 555 000 00 00" value="+90 555 000 00 00">
                            </label>
                            <label>Ana Renk
                                <input type="color" id="primaryColor" name="primary_color" value="#2563eb">
                            </label>
                        </div>
                    </div>

                    <div class="radio-form-section ao-form-section">
                        <h4>🎵 Radyo Stream</h4>
                        <div class="ao-form-grid three">
                            <label>Stream URL
                                <input type="url" id="streamUrl" name="stream_url" placeholder="https://stream.radio.com/live" value="https://stream.radio.com/live">
                            </label>
                            <label>Stream Tipi
                                <select id="streamType" name="stream_type">
                                    <option value="mp3">MP3</option>
                                    <option value="aac">AAC</option>
                                    <option value="ogg">OGG</option>
                                    <option value="icecast">Icecast</option>
                                    <option value="shoutcast">Shoutcast</option>
                                </select>
                            </label>
                            <label>Bitrate
                                <select id="bitrate" name="bitrate">
                                    <option value="64">64 kbps</option>
                                    <option value="128" selected>128 kbps</option>
                                    <option value="192">192 kbps</option>
                                    <option value="256">256 kbps</option>
                                    <option value="320">320 kbps</option>
                                </select>
                            </label>
                        </div>
                    </div>

                    <div class="radio-form-section ao-form-section">
                        <h4>👥 Sosyal Medya</h4>
                        <div class="radio-social-inputs">
                            <label class="radio-social-row"><span>f</span><input type="url" name="facebook" placeholder="Facebook URL" value="https://facebook.com/radyo"></label>
                            <label class="radio-social-row"><span>📷</span><input type="url" name="instagram" placeholder="Instagram URL" value="https://instagram.com/radyo"></label>
                            <label class="radio-social-row"><span>𝕏</span><input type="url" name="twitter" placeholder="Twitter/X URL" value="https://x.com/radyo"></label>
                            <label class="radio-social-row"><span>▶</span><input type="url" name="youtube" placeholder="YouTube URL" value="https://youtube.com/radyo"></label>
                            <label class="radio-social-row"><span>💬</span><input type="tel" name="whatsapp" placeholder="WhatsApp numarası" value="+90 555 000 00 00"></label>
                            <label class="radio-social-row"><span>📧</span><input type="email" name="email" placeholder="E-posta" value="info@radyo.com"></label>
                        </div>
                    </div>

                    <div class="radio-form-section ao-form-section">
                        <h4>ℹ️ İletişim ve PWA</h4>
                        <div class="ao-form-grid two">
                            <label>Adres
                                <textarea id="address" name="address" rows="2" placeholder="Radyo adresi...">İstanbul, Türkiye</textarea>
                            </label>
                            <label>Hakkında
                                <textarea id="about" name="about" rows="2" placeholder="Radyo hakkında...">En iyi müzik, en iyi programlar ile yanınızdayız.</textarea>
                            </label>
                            <label>PWA Görünen Adı
                                <input type="text" id="pwaName" name="pwa_name" value="Radyo">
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

    function updatePreview() {
        const appName = appNameInput?.value || 'Radyo Adı';
        const color = primaryColorInput?.value || '#2563eb';
        ['headerAppName', 'stationName'].forEach(function(id) {
            const el = document.getElementById(id);
            if (el) el.textContent = appName;
        });
        document.documentElement.style.setProperty('--radio-accent', color);
    }

    appNameInput?.addEventListener('input', updatePreview);
    primaryColorInput?.addEventListener('input', updatePreview);
    updatePreview();

    playBtn?.addEventListener('click', function() {
        this.textContent = this.textContent.trim() === '▶' ? '⏸' : '▶';
    });
});
</script>
