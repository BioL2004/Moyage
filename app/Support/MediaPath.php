<?php

namespace App\Support;

final class MediaPath
{
    /**
     * Basis-Pfad (Deep Storage)
     **/
    public static function userBase(int $userId): string
    {
        // Wenn deine Ordner 0, 1, 2 statt 00, 01, 02 heißen:
        $first  = str_pad((string) intdiv($userId, 10000), 2, '0', STR_PAD_LEFT);
        $second = str_pad((string) intdiv($userId % 10000, 100), 2, '0', STR_PAD_LEFT);

        // Wir geben die UserId einfach als String zurück, ohne str_pad
        return "users/{$first}/{$second}/{$userId}";
    }

    /**
     * AVATAR
     **/
    public static function avatar(int $userId): string
    {
        return self::userBase($userId) . '/avatar.webp';
    }

    public static function avatarHistoryDir(int $userId): string
    {
        return self::userBase($userId) . '/avatar_history';
    }

    public static function avatarHistory(int $userId, ?string $filename = null): string
    {
        // Erzeugt: 1777077593_avatar.webp
        $filename ??= time() . '_avatar.webp';
        return self::avatarHistoryDir($userId) . '/' . $filename;
    }

    /**
     * HINTERGRUND
     **/
    public static function background(int $userId): string
    {
        return self::userBase($userId) . '/background.webp';
    }

    public static function backgroundHistoryDir(int $userId): string
    {
        return self::userBase($userId) . '/background';
    }

    public static function backgroundHistory(int $userId, ?string $filename = null): string
    {
        // Erzeugt: 1777077593_background.webp
        $filename ??= time() . '_background.webp';
        return self::backgroundHistoryDir($userId) . '/' . $filename;
    }

    /**
     * Weitere Kategorien (Family, Friends, etc.)
     **/
    public static function familyHistoryDir(int $userId): string
    {
        return self::userBase($userId) . '/picture/family_history';
    }

    public static function familyHistory(int $userId, ?string $filename = null): string
    {
        $filename ??= time() . '_family.webp';
        return self::familyHistoryDir($userId) . '/' . $filename;
    }

    public static function friendsHistoryDir(int $userId): string
    {
        return self::userBase($userId) . '/picture/friends_history';
    }

    public static function friendsHistory(int $userId, ?string $filename = null): string
    {
        $filename ??= time() . '_friends.webp';
        return self::friendsHistoryDir($userId) . '/' . $filename;
    }

    public static function aboHistoryDir(int $userId): string
    {
        return self::userBase($userId) . '/picture/abo_history';
    }

    public static function aboHistory(int $userId, ?string $filename = null): string
    {
        $filename ??= time() . '_abo.webp';
        return self::aboHistoryDir($userId) . '/' . $filename;
    }

    public static function publicHistoryDir(int $userId): string
    {
        return self::userBase($userId) . '/picture/public_history';
    }

    public static function publicHistory(int $userId, ?string $filename = null): string
    {
        $filename ??= time() . '_public.webp';
        return self::publicHistoryDir($userId) . '/' . $filename;
    }

    public static function markerDir(int $userId): string
    {
        return self::userBase($userId) . '/marker';
    }

    public static function marker(int $userId, ?string $filename = null): string
    {
        $filename ??= uniqid() . '_marker.webp';
        return self::markerDir($userId) . '/' . $filename;
    }
}
