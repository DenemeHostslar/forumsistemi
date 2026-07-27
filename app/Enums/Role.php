<?php

namespace App\Enums;

enum Role: string
{
    case Guest = 'guest';
    case Member = 'member';
    case VerifiedMember = 'verified_member';
    case Vip = 'vip';
    case Premium = 'premium';
    case Support = 'support';
    case Moderator = 'moderator';
    case SuperModerator = 'super_moderator';
    case Admin = 'admin';
    case Founder = 'founder';
}
