# AI Chatbox WordPress Eklentisi

Modern ve güzel tasarımlı yapay zeka destekli chatbox WordPress eklentisi.

## Özellikler

- 🎨 **Modern Tasarım**: Güzel ve kullanıcı dostu arayüz
- 🤖 **Çoklu AI Desteği**: OpenAI (GPT), Anthropic (Claude), Google (Gemini)
- ⚙️ **Kolay Yapılandırma**: WordPress admin panelinden ayarlar
- 📱 **Responsive**: Mobil cihazlarda da mükemmel çalışır
- 🎯 **Özelleştirilebilir**: Renk, konum, başlık ve prompt ayarları
- 🔒 **Güvenli**: WordPress güvenlik standartlarına uygun

## Kurulum

1. Eklenti dosyalarını WordPress'in `/wp-content/plugins/ai-chatbox/` klasörüne yükleyin
2. WordPress admin panelinden eklentiyi etkinleştirin
3. **AI Chatbox** menüsünden ayarları yapılandırın

## Yapılandırma

### 1. AI Sağlayıcısı Seçin
- **OpenAI (GPT)**: En popüler seçenek
- **Anthropic (Claude)**: Güçlü analitik yetenekler
- **Google (Gemini)**: Google'ın en son AI modeli

### 2. API Anahtarı Alın
- [OpenAI API Anahtarı](https://platform.openai.com/api-keys)
- [Anthropic API Anahtarı](https://console.anthropic.com/)
- [Google AI API Anahtarı](https://makersuite.google.com/app/apikey)

### 3. Özel Prompt Yazın
AI'nın sektörünüze uygun şekilde yanıt vermesi için özel prompt yazın. Örnek:

```
Sen bir e-ticaret sitesinin müşteri hizmetleri temsilcisisin. 
Müşterilere ürünler hakkında bilgi ver, sipariş durumlarını kontrol et 
ve nazik bir şekilde yardımcı ol.
```

### 4. Görünüm Ayarları
- **Chatbox Başlığı**: Görünecek başlığı belirleyin
- **Konum**: Sağ alt veya sol alt
- **Renk**: Ana renk seçimi
- **Etkinleştir**: Chatbox'ı açıp kapatma
```

## Özellikler

### Güvenlik
- WordPress nonce kontrolü
- Input sanitization
- XSS koruması
- CSRF koruması

### Performans
- Minimal CSS ve JS
- Optimized API calls
- Lazy loading
- Caching desteği

### Kullanıcı Deneyimi
- Smooth animasyonlar
- Typing indicator
- Auto-resize textarea
- Keyboard shortcuts (ESC to close)
- Mobile responsive

## API Desteği

### OpenAI
- Model: gpt-3.5-turbo
- Max tokens: 500
- Temperature: 0.7

### Anthropic
- Model: claude-3-sonnet-20240229
- Max tokens: 500

### Google
- Model: gemini-pro
- Max output tokens: 500
- Temperature: 0.7

## Sorun Giderme

### Chatbox Görünmüyor
1. Eklentinin etkin olduğunu kontrol edin
2. API anahtarının doğru girildiğini kontrol edin
3. Browser console'da hata olup olmadığını kontrol edin

### API Hatası
1. API anahtarının doğru olduğunu kontrol edin
2. API sağlayıcısının seçimini kontrol edin
3. İnternet bağlantınızı kontrol edin

### Stil Sorunları
1. Tema CSS'lerinin çakışmadığını kontrol edin
2. Browser cache'ini temizleyin
3. CSS dosyasının yüklendiğini kontrol edin

## Geliştirme

### Yeni AI Sağlayıcısı Ekleme
1. `get_ai_response()` fonksiyonuna yeni case ekleyin
2. Yeni API çağrı fonksiyonu oluşturun
3. Admin panelinde seçenek ekleyin

### Özelleştirme
- CSS dosyasını düzenleyerek görünümü değiştirin
- JavaScript dosyasını düzenleyerek davranışı değiştirin
- Template dosyasını düzenleyerek HTML yapısını değiştirin

## Lisans

GPL v2 veya üzeri

## Destek

Sorunlar ve öneriler için GitHub issues kullanın.

## Sürüm Geçmişi

### 1.0.0
- İlk sürüm
- OpenAI, Anthropic, Google desteği
- Modern tasarım
- Admin paneli
- Responsive tasarım 