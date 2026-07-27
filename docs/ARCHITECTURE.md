# ForumSistemi Architecture

## Product scope

ForumSistemi targets a XenForo/Discourse-class forum with responsive UI, PWA support, light/dark themes, multilingual content, SEO primitives, real-time notifications, advanced moderation, admin operations and API-first extensibility.

## Stack

- Laravel 12 on PHP 8.4+ with MVC, service classes, repositories and dependency injection.
- MySQL 8 for transactional data, Redis for cache/queues/rate limits and WebSocket fan-out.
- Vue and Tailwind CSS for a modern, accessible, mobile-first interface.
- REST API under `/api/v1`, GraphQL via Lighthouse, JWT/OAuth2 for API clients and Socialite for social login.
- Docker, Nginx, Gzip/Brotli-ready static delivery and optional CDN URL rewriting.

## Domains

1. Identity: registration, login, password reset, email/phone verification, 2FA, OAuth providers and secure sessions.
2. Profiles: avatars, covers, bio, signatures, badges, achievements, followers, blocking, private messages, online state and stats.
3. Forum content: categories, forums, sub-forums, pinned/announcement/normal/solved/locked/archived/moved topics.
4. Composer: drafts, preview, tags, hashtags, polls, attachments, video, galleries, GIF, emoji, spoiler, code, Markdown, BBCode, mentions and quotes.
5. Posts: quick reply, edit/delete, reactions, reports, favorites, shares and revision history.
6. Notifications: real-time, browser, email, mobile, mentions, private messages, follows and badges.
7. Search: full-text search with date, author, tag, category, title and body filters.
8. Moderation: move, merge, split, lock, pin, mute, ban, warnings, penalties and immutable moderation logs.
9. Administration: dashboard, users, roles, permissions, forum/category/theme/menu/ad/page/widget/plugin/API/SMTP/social/cache/cron/security/log/backup management.
10. Extras: XP, levels, leaderboards, events, blog, articles, wiki, FAQ, help center, support tickets, Discord integration, RSS, webhooks, REST and GraphQL APIs.

## Security and performance

- Laravel CSRF, escaped Blade output, validation, policies and prepared queries protect against CSRF, XSS and SQL injection.
- Rate limiting, CAPTCHA adapters, Cloudflare-aware IP handling, device recognition, suspicious login detection and audit logs protect account flows.
- Redis cache, queues, pagination/infinite scroll, lazy loading, image optimization, WebP, CDN storage, minified assets, Gzip and Brotli keep pages fast.
- WCAG-oriented markup includes skip links, visible focus states, semantic landmarks and color-scheme support.

## Extension points

Capabilities are registered in `App\Services\ForumCapabilityMap` so plugins can discover modules and append permissions, widgets, routes, jobs, webhooks and admin screens without changing core code.
