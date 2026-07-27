# ForumSistemi

ForumSistemi; Laravel 12, PHP 8.4+, MySQL 8, Redis, Vue, Tailwind CSS, WebSocket, REST, GraphQL, JWT ve OAuth2 uyumlu olacak şekilde tasarlanmış profesyonel forum platformu iskeletidir.

## Öne çıkanlar

- Responsive, PWA hazır, karanlık/aydınlık tema ve çoklu dil temeli.
- SEO dostu URL, `sitemap.xml`, `robots.txt`, canonical, Open Graph, Twitter Card ve Schema.org çıktıları.
- Üyelik, sosyal giriş, 2FA, profil, rozet, XP, takip, engelleme ve özel mesaj alan modeli.
- Kategori/forum/konu/mesaj, anket, medya, reaksiyon, bildirim, arama ve moderasyon modülleri.
- Yönetici paneli, rol/izin modeli, audit log, cache, queue, CDN ve API genişleme noktaları.

## Hızlı başlangıç

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

## Mimari

Detaylı kapsam, veri modeli, servisler, API tasarımı ve kalite hedefleri için [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md) dosyasına bakın.
