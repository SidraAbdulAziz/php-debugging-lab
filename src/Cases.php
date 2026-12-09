<?php
declare(strict_types=1);

namespace DebuggingLab;

use InvalidArgumentException;
use JsonException;
use PDO;

/** Deliberately defective examples, for offline demonstrations only. */
final class Broken
{
    public static function quantity(array $input): int
    {
        return empty($input['quantity']) ? 1 : (int) $input['quantity'];
    }

    public static function totalCents(array $prices): int
    {
        return (int) (array_sum($prices) * 100);
    }

    public static function canAccess(array $session, int $ownerId): bool
    {
        return isset($session['user_id']);
    }

    public static function decodeObject(string $body): array
    {
        return (array) json_decode($body, true);
    }

    public static function pageOffset(int $page, int $size): int
    {
        return $page * $size;
    }

    public static function searchQuery(string $email): array
    {
        return ["SELECT id, email FROM users WHERE email = '$email'", []];
    }
}

/** Corrected examples; intentionally scoped to the contracts in the README. */
final class Fixed
{
    public static function quantity(array $input): int
    {
        if (!array_key_exists('quantity', $input)) {
            return 1;
        }
        $value = $input['quantity'];
        if (!is_int($value) && !is_string($value)) {
            throw new InvalidArgumentException('Quantity must be an integer.');
        }
        $quantity = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 1000]]);
        if ($quantity === false) {
            throw new InvalidArgumentException('Quantity must be between 0 and 1000.');
        }
        return $quantity;
    }

    /** Input: non-negative decimal price strings with at most two fractional digits. */
    public static function totalCents(array $prices): int
    {
        $total = 0;
        foreach ($prices as $price) {
            if (!is_string($price) || !preg_match('/\A([0-9]{1,9})(?:\.([0-9]{1,2}))?\z/', $price, $matches)) {
                throw new InvalidArgumentException('Expected a non-negative decimal price string.');
            }
            $cents = (int) $matches[1] * 100 + (int) str_pad($matches[2] ?? '', 2, '0');
            if ($total > PHP_INT_MAX - $cents) {
                throw new InvalidArgumentException('Total exceeds integer range.');
            }
            $total += $cents;
        }
        return $total;
    }

    /** Assumes a trusted, server-side authenticated session; no admin override. */
    public static function canAccess(array $session, int $ownerId): bool
    {
        return $ownerId > 0 && isset($session['user_id']) && is_int($session['user_id'])
            && $session['user_id'] === $ownerId;
    }

    /** @throws JsonException|InvalidArgumentException */
    public static function decodeObject(string $body): array
    {
        $decoded = json_decode($body, false, 512, JSON_THROW_ON_ERROR);
        if (!$decoded instanceof \stdClass) {
            throw new InvalidArgumentException('Expected a JSON object.');
        }
        return get_object_vars($decoded);
    }

    public static function pageOffset(int $page, int $size): int
    {
        if ($page < 1 || $size < 1 || $size > 100 || $page - 1 > intdiv(PHP_INT_MAX, $size)) {
            throw new InvalidArgumentException('Invalid pagination parameters.');
        }
        return ($page - 1) * $size;
    }

    public static function searchQuery(string $email): array
    {
        return ['SELECT id, email FROM users WHERE email = :email', ['email' => $email]];
    }

    public static function findByEmail(PDO $pdo, string $email): array
    {
        [$sql, $parameters] = self::searchQuery($email);
        $statement = $pdo->prepare($sql);
        if ($statement === false || !$statement->execute($parameters)) {
            throw new \RuntimeException('Database query failed.');
        }
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}
