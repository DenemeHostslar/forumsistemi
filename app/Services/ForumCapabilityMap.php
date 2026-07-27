<?php

namespace App\Services;

class ForumCapabilityMap
{
    public const MODULES = [
        'identity' => ['register', 'login', 'forgot_password', 'email_verification', 'phone_verification', '2fa', 'oauth_google', 'oauth_discord', 'oauth_github', 'oauth_facebook', 'oauth_x', 'oauth_apple'],
        'profile' => ['avatar', 'cover', 'bio', 'signature', 'badges', 'achievements', 'follow', 'block', 'private_message', 'online_status', 'stats', 'likes', 'xp', 'levels'],
        'content' => ['categories', 'sub_categories', 'forums', 'sub_forums', 'pinned_topics', 'announcements', 'solved', 'locked', 'archived', 'moved'],
        'composer' => ['drafts', 'preview', 'tags', 'hashtags', 'polls', 'attachments', 'video', 'gallery', 'gif', 'emoji', 'spoiler', 'code', 'markdown', 'bbcode', 'mentions', 'quotes'],
        'engagement' => ['replies', 'quick_reply', 'likes', 'reactions', 'reports', 'favorites', 'share', 'edit_history', 'revision_history'],
        'notifications' => ['realtime', 'browser', 'email', 'mobile', 'mention', 'message', 'follow', 'badge'],
        'moderation' => ['panel', 'move', 'merge', 'split', 'lock', 'pin', 'mute', 'ban', 'warnings', 'penalties', 'logs'],
        'admin' => ['dashboard', 'users', 'roles', 'permissions', 'forums', 'themes', 'menus', 'ads', 'pages', 'widgets', 'plugins', 'api', 'smtp', 'social', 'cache', 'cron', 'security', 'logs', 'backup', 'restore'],
    ];
}
